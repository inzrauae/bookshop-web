<?php

namespace Tests\Feature;

use App\Mail\OrderStatusUpdated;
use App\Models\Book;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\Order;
use App\Models\Post;
use App\Models\Setting;
use App\Models\Subscriber;
use App\Models\Testimonial;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\DemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        Setting::flush();
        $this->seed(DatabaseSeeder::class);
        $this->seed(DemoSeeder::class);
        $this->admin = User::factory()->create();
        $this->admin->is_admin = true;
        $this->admin->save();
    }

    private function makeOrder(int $qty = 1): Order
    {
        $book = Book::where('stock', '>=', 3)->first();
        $customer = User::factory()->create();
        $this->actingAs($customer)->post('/cart/add/' . $book->id, ['qty' => $qty]);
        $this->actingAs($customer)->post('/checkout', [
            'customer_name' => 'C', 'email' => 'c@example.com', 'phone' => '0771234567',
            'address' => 'A', 'city' => 'B', 'district' => 'Galle', 'payment_method' => 'bank',
        ]);

        return Order::latest('id')->first();
    }

    public function test_non_admin_gets_403(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->get('/admin')->assertForbidden();
        $this->actingAs($user)->get('/admin/books')->assertForbidden();
    }

    public function test_all_admin_pages_render(): void
    {
        $order = $this->makeOrder();
        ContactMessage::create(['name' => 'N', 'email' => 'n@example.com', 'message' => 'Hello there']);
        Subscriber::create(['email' => 's@example.com']);

        $book = Book::first();
        $urls = [
            '/admin', '/admin/books', '/admin/books?q=the&condition=used&stock=low', '/admin/books/create', '/admin/books/' . $book->id . '/edit',
            '/admin/categories', '/admin/categories/create', '/admin/categories/' . Category::first()->id . '/edit',
            '/admin/orders', '/admin/orders?status=pending&q=C', '/admin/orders/' . $order->id, '/admin/orders/' . $order->id . '/invoice',
            '/admin/customers', '/admin/customers/' . $order->user_id,
            '/admin/messages', '/admin/messages/' . ContactMessage::first()->id,
            '/admin/posts', '/admin/posts/create', '/admin/posts/' . Post::first()->id . '/edit',
            '/admin/testimonials', '/admin/testimonials/create', '/admin/testimonials/' . Testimonial::first()->id . '/edit',
            '/admin/subscribers', '/admin/subscribers/export', '/admin/settings',
        ];
        foreach ($urls as $url) {
            $this->actingAs($this->admin)->get($url)->assertOk();
        }
        $this->assertTrue(ContactMessage::first()->is_read);
    }

    public function test_book_crud_with_image(): void
    {
        $cat = Category::first();
        $this->actingAs($this->admin)->post('/admin/books', [
            'title' => 'Brand New Title', 'author' => 'Someone', 'category_id' => $cat->id,
            'condition' => 'bargain', 'price' => 900, 'compare_price' => 1500, 'stock' => 4,
            'is_active' => '1', 'is_featured' => '0', 'is_bestseller' => '1',
            'image' => UploadedFile::fake()->image('cover.jpg', 400, 600),
        ])->assertRedirect();

        $book = Book::where('title', 'Brand New Title')->firstOrFail();
        $this->assertSame('brand-new-title', $book->slug);
        $this->assertTrue($book->is_bestseller);
        $this->assertFalse($book->is_featured);
        $this->assertNotNull($book->image);
        $path = public_path('uploads/books/' . $book->image);
        $this->assertFileExists($path);

        // duplicate title gets a unique slug
        $this->actingAs($this->admin)->post('/admin/books', [
            'title' => 'Brand New Title', 'condition' => 'new', 'price' => 100, 'stock' => 1,
        ]);
        $this->assertTrue(Book::where('slug', 'brand-new-title-2')->exists());

        // compare price lower than price is dropped
        $this->actingAs($this->admin)->put('/admin/books/' . $book->id, [
            'title' => 'Renamed', 'slug' => $book->slug, 'condition' => 'used', 'price' => 2000, 'compare_price' => 1000, 'stock' => 2,
            'is_active' => '1', 'remove_image' => '1',
        ])->assertRedirect();
        $book->refresh();
        $this->assertSame('Renamed', $book->title);
        $this->assertNull($book->compare_price);
        $this->assertNull($book->image);
        $this->assertFileDoesNotExist($path);

        $this->actingAs($this->admin)->delete('/admin/books/' . $book->id)->assertRedirect('/admin/books');
        $this->assertModelMissing($book);
    }

    public function test_book_validation_and_bad_upload(): void
    {
        $this->actingAs($this->admin)->post('/admin/books', [
            'title' => '', 'condition' => 'stolen', 'price' => -5, 'stock' => 'x',
            'image' => UploadedFile::fake()->create('shell.php', 10, 'application/x-php'),
        ])->assertSessionHasErrors(['title', 'condition', 'price', 'stock', 'image']);
    }

    public function test_deleting_book_keeps_order_history(): void
    {
        $order = $this->makeOrder();
        $item = $order->items->first();
        Book::find($item->book_id)->delete();
        $this->assertNull($item->fresh()->book_id);
        $this->actingAs($this->admin)->get('/admin/orders/' . $order->id)->assertOk()->assertSee('deleted');
    }

    public function test_category_crud(): void
    {
        $this->actingAs($this->admin)->post('/admin/categories', ['name' => 'Poetry', 'icon' => 'fa-solid fa-pen-nib', 'is_active' => '1'])
            ->assertRedirect('/admin/categories');
        $cat = Category::where('name', 'Poetry')->firstOrFail();
        $this->get('/category/poetry')->assertOk();

        $this->actingAs($this->admin)->post('/admin/categories', ['name' => 'Bad', 'icon' => '"><script>'])->assertSessionHasErrors('icon');

        $book = Book::first();
        $book->update(['category_id' => $cat->id]);
        $this->actingAs($this->admin)->delete('/admin/categories/' . $cat->id)->assertRedirect();
        $this->assertNull($book->fresh()->category_id);
    }

    public function test_order_status_flow_and_cancellation_restores_stock(): void
    {
        Mail::fake();
        $order = $this->makeOrder(2);
        $bookId = $order->items->first()->book_id;
        $stockAfterOrder = Book::find($bookId)->stock;

        $this->actingAs($this->admin)->put('/admin/orders/' . $order->id, [
            'status' => 'shipped', 'payment_status' => 'paid', 'tracking_number' => 'TRK1', 'notify' => '1',
        ])->assertSessionHas('success');
        $this->assertSame('shipped', $order->fresh()->status);
        Mail::assertSent(OrderStatusUpdated::class);

        $this->actingAs($this->admin)->put('/admin/orders/' . $order->id, ['status' => 'cancelled', 'payment_status' => 'refunded']);
        $this->assertSame('cancelled', $order->fresh()->status);
        $this->assertSame('refunded', $order->fresh()->payment_status);
        $this->assertSame($stockAfterOrder + 2, Book::find($bookId)->stock);

        // cannot reopen, stock unchanged
        $this->actingAs($this->admin)->put('/admin/orders/' . $order->id, ['status' => 'pending', 'payment_status' => 'pending'])
            ->assertSessionHas('error');
        $this->assertSame('cancelled', $order->fresh()->status);
        $this->assertSame($stockAfterOrder + 2, Book::find($bookId)->stock);

        // saving again as cancelled does not double-restore
        $this->actingAs($this->admin)->put('/admin/orders/' . $order->id, ['status' => 'cancelled', 'payment_status' => 'refunded']);
        $this->assertSame($stockAfterOrder + 2, Book::find($bookId)->stock);
    }

    public function test_settings_update_changes_storefront(): void
    {
        $data = array_merge(Setting::allCached(), [
            'phone' => '+94 11 222 3333', 'whatsapp' => '94112223333', 'shipping_fee' => '350', 'free_shipping_threshold' => '0',
            'facebook' => '', 'instagram' => '', 'youtube' => '', 'tiktok' => '', 'map_embed' => '',
        ]);
        $this->actingAs($this->admin)->put('/admin/settings', $data)->assertSessionHas('success');
        $this->get('/')->assertSee('+94 11 222 3333');
        $this->assertSame(350, \App\Services\Cart::shippingFor(100000));

        $this->actingAs($this->admin)->put('/admin/settings', array_merge($data, ['whatsapp' => '+94 77', 'map_embed' => 'javascript:alert(1)']))
            ->assertSessionHasErrors(['whatsapp', 'map_embed']);
    }

    public function test_posts_and_testimonials_crud(): void
    {
        $this->actingAs($this->admin)->post('/admin/posts', ['title' => 'Hello Readers', 'body' => '<p>Para one.</p><p>Para <b>two</b>.<script>alert(1)</script></p>', 'is_published' => '1'])
            ->assertRedirect('/admin/posts');
        $this->get('/blog/hello-readers')->assertOk()->assertSee('Para one.')->assertSee('<b>two</b>', false)->assertDontSee('alert(1)', false);

        $post = Post::where('slug', 'hello-readers')->first();
        $this->actingAs($this->admin)->put('/admin/posts/' . $post->id, ['title' => 'Hello Readers', 'body' => 'x', 'is_published' => '0']);
        $this->get('/blog/hello-readers')->assertNotFound();

        $this->actingAs($this->admin)->post('/admin/testimonials', ['name' => 'Real Person', 'message' => 'Great shop', 'rating' => 5, 'is_active' => '1'])
            ->assertRedirect('/admin/testimonials');
        $this->get('/')->assertSee('Great shop');
    }

    public function test_toggle_admin(): void
    {
        $user = User::factory()->create();
        $this->actingAs($this->admin)->post('/admin/customers/' . $user->id . '/toggle-admin')->assertSessionHas('success');
        $this->assertTrue($user->fresh()->is_admin);
        $this->actingAs($this->admin)->post('/admin/customers/' . $this->admin->id . '/toggle-admin')->assertSessionHas('error');
        $this->assertTrue($this->admin->fresh()->is_admin);
    }
}
