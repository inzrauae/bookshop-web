<?php

namespace Tests\Feature;

use App\Mail\OrderPlaced;
use App\Models\Book;
use App\Models\Category;
use App\Models\Order;
use App\Models\Setting;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class CartCheckoutTest extends TestCase
{
    use RefreshDatabase;

    private Book $book;

    protected function setUp(): void
    {
        parent::setUp();
        Setting::flush();
        $this->seed(DatabaseSeeder::class);
        Setting::put(['shipping_fee' => '400', 'free_shipping_threshold' => '5000']);

        $this->book = Book::create([
            'category_id' => Category::first()->id,
            'title' => 'Test Book',
            'slug' => 'test-book',
            'author' => 'Jane Doe',
            'condition' => 'used',
            'price' => 1200,
            'stock' => 3,
            'is_active' => true,
        ]);
    }

    private function checkoutData(array $overrides = []): array
    {
        return array_merge([
            'customer_name' => 'Amal Perera',
            'email' => 'amal@example.com',
            'phone' => '077 283 1810',
            'address' => '12 Main Street',
            'city' => 'Colombo',
            'district' => 'Colombo',
            'payment_method' => 'cod',
        ], $overrides);
    }

    public function test_add_to_cart_via_ajax_and_form(): void
    {
        $this->postJson('/cart/add/' . $this->book->id, ['qty' => 1])
            ->assertOk()->assertJson(['ok' => true, 'count' => 1]);

        $this->post('/cart/add/' . $this->book->id)->assertRedirect()->assertSessionHas('success');

        $this->get('/cart')->assertOk()->assertSee('Test Book')->assertSee('LKR 2,400');
    }

    public function test_cannot_add_more_than_stock(): void
    {
        $this->postJson('/cart/add/' . $this->book->id, ['qty' => 10])->assertOk()->assertJson(['count' => 3]);
        $this->postJson('/cart/add/' . $this->book->id, ['qty' => 1])->assertStatus(422)->assertJson(['count' => 3]);
    }

    public function test_cannot_add_sold_out_or_hidden_book(): void
    {
        $this->book->update(['stock' => 0]);
        $this->postJson('/cart/add/' . $this->book->id)->assertStatus(422)->assertJson(['count' => 0]);

        $this->book->update(['stock' => 2, 'is_active' => false]);
        $this->postJson('/cart/add/' . $this->book->id)->assertStatus(422);

        $this->post('/cart/add/999999')->assertNotFound();
    }

    public function test_update_and_remove_cart_items(): void
    {
        $this->post('/cart/add/' . $this->book->id);
        $this->patch('/cart/' . $this->book->id, ['qty' => 2])->assertRedirect('/cart');
        $this->assertSame([$this->book->id => 2], session('cart'));

        $this->patch('/cart/' . $this->book->id, ['qty' => 9])->assertSessionHas('error');
        $this->assertSame([$this->book->id => 3], session('cart'));

        $this->patch('/cart/' . $this->book->id, ['qty' => 'abc'])->assertSessionHasErrors('qty');

        $this->delete('/cart/' . $this->book->id)->assertRedirect('/cart');
        $this->assertSame([], session('cart'));
    }

    public function test_empty_cart_redirects_from_checkout(): void
    {
        $this->get('/checkout')->assertRedirect('/cart');
        $this->post('/checkout', $this->checkoutData())->assertRedirect('/cart');
        $this->assertDatabaseCount('orders', 0);
    }

    public function test_guest_checkout_creates_order_decrements_stock_and_sends_mail(): void
    {
        Mail::fake();
        $this->post('/cart/add/' . $this->book->id, ['qty' => 2]);
        $this->get('/checkout')->assertOk()->assertSee('Test Book');

        $response = $this->post('/checkout', $this->checkoutData());
        $order = Order::first();
        $this->assertNotNull($order);
        $response->assertRedirect(route('checkout.success', $order));

        $this->assertSame(2400, $order->subtotal);
        $this->assertSame(400, $order->shipping);
        $this->assertSame(2800, $order->total);
        $this->assertSame('pending', $order->status);
        $this->assertCount(1, $order->items);
        $this->assertSame(1, $this->book->fresh()->stock);
        $this->assertNull(session('cart'));

        Mail::assertSent(OrderPlaced::class, 2);

        $this->get(route('checkout.success', $order))->assertOk()->assertSee($order->order_number);
    }

    public function test_free_shipping_over_threshold(): void
    {
        $this->book->update(['price' => 2500]);
        $this->post('/cart/add/' . $this->book->id, ['qty' => 2]);
        $this->post('/checkout', $this->checkoutData());
        $order = Order::first();
        $this->assertSame(0, $order->shipping);
        $this->assertSame(5000, $order->total);
    }

    public function test_checkout_validation(): void
    {
        $this->post('/cart/add/' . $this->book->id);
        $this->from('/checkout')->post('/checkout', $this->checkoutData([
            'email' => 'bad', 'district' => 'Atlantis', 'payment_method' => 'bitcoin', 'phone' => 'abc',
        ]))->assertRedirect('/checkout')->assertSessionHasErrors(['email', 'district', 'payment_method', 'phone']);
        $this->assertDatabaseCount('orders', 0);
    }

    public function test_stock_sold_out_between_cart_and_checkout(): void
    {
        $this->post('/cart/add/' . $this->book->id, ['qty' => 2]);
        $this->book->update(['stock' => 1]);

        $this->post('/checkout', $this->checkoutData())->assertRedirect('/cart')->assertSessionHas('error');
        $this->assertDatabaseCount('orders', 0);
        $this->assertSame(1, $this->book->fresh()->stock);
    }

    public function test_price_is_taken_from_database_not_request(): void
    {
        $this->post('/cart/add/' . $this->book->id);
        $this->post('/checkout', $this->checkoutData(['price' => 1, 'total' => 1, 'subtotal' => 1]));
        $this->assertSame(1600, Order::first()->total);
    }

    public function test_success_page_is_private(): void
    {
        $this->post('/cart/add/' . $this->book->id);
        $this->post('/checkout', $this->checkoutData());
        $order = Order::first();

        // a different visitor (fresh session) cannot see it
        $this->flushSession();
        $this->get(route('checkout.success', $order))->assertNotFound();
    }

    public function test_order_tracking(): void
    {
        $this->post('/cart/add/' . $this->book->id);
        $this->post('/checkout', $this->checkoutData());
        $order = Order::first();

        $this->get('/track-order?order_number=' . $order->order_number . '&contact=amal@example.com')
            ->assertOk()->assertSee('Test Book');
        $this->get('/track-order?order_number=' . strtolower($order->order_number) . '&contact=0772831810')
            ->assertOk()->assertSee('Test Book');
        $this->get('/track-order?order_number=' . $order->order_number . '&contact=wrong@example.com')
            ->assertOk()->assertDontSee('Test Book')->assertSee('couldn');
    }

    public function test_logged_in_checkout_links_order_and_saves_details(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->post('/cart/add/' . $this->book->id);
        $this->actingAs($user)->post('/checkout', $this->checkoutData(['save_details' => '1']));

        $order = Order::first();
        $this->assertSame($user->id, $order->user_id);
        $this->assertSame('12 Main Street', $user->fresh()->address);

        $this->actingAs($user)->get('/account')->assertOk()->assertSee($order->order_number);
        $this->actingAs($user)->get('/account/orders/' . $order->order_number)->assertOk();
    }

    public function test_customer_can_cancel_pending_order_and_stock_returns(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->post('/cart/add/' . $this->book->id, ['qty' => 2]);
        $this->actingAs($user)->post('/checkout', $this->checkoutData());
        $order = Order::first();
        $this->assertSame(1, $this->book->fresh()->stock);

        $this->actingAs($user)->post('/account/orders/' . $order->order_number . '/cancel')->assertSessionHas('success');
        $this->assertSame('cancelled', $order->fresh()->status);
        $this->assertSame(3, $this->book->fresh()->stock);

        // cancelling twice does not add stock again
        $this->actingAs($user)->post('/account/orders/' . $order->order_number . '/cancel')->assertSessionHas('error');
        $this->assertSame(3, $this->book->fresh()->stock);
    }

    public function test_customer_cannot_see_others_orders(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $this->actingAs($owner)->post('/cart/add/' . $this->book->id);
        $this->actingAs($owner)->post('/checkout', $this->checkoutData());
        $order = Order::first();

        $this->actingAs($other)->get('/account/orders/' . $order->order_number)->assertNotFound();
        $this->actingAs($other)->post('/account/orders/' . $order->order_number . '/cancel')->assertNotFound();
    }

    public function test_wishlist_toggle(): void
    {
        $user = User::factory()->create();
        $this->postJson('/account/wishlist/' . $this->book->id)->assertUnauthorized();

        $this->actingAs($user)->postJson('/account/wishlist/' . $this->book->id)->assertJson(['saved' => true]);
        $this->actingAs($user)->get('/account/wishlist')->assertSee('Test Book');
        $this->actingAs($user)->postJson('/account/wishlist/' . $this->book->id)->assertJson(['saved' => false]);
    }
}
