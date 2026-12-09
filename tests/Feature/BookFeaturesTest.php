<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Category;
use App\Models\Order;
use App\Models\Setting;
use App\Models\Tag;
use App\Models\User;
use App\Support\Html;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

/** Discounted price + schedule, tags, short description and rich-text descriptions. */
class BookFeaturesTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        Setting::flush();
        $this->seed(DatabaseSeeder::class);
        $this->admin = User::factory()->create();
        $this->admin->is_admin = true;
        $this->admin->save();
        Mail::fake();
    }

    private function book(array $attrs = []): Book
    {
        return Book::create(array_merge([
            'category_id' => Category::first()->id,
            'title' => 'Play Dead',
            'slug' => 'play-dead',
            'author' => 'Harlan Coben',
            'condition' => 'used',
            'price' => 1000,
            'stock' => 5,
            'is_active' => true,
        ], $attrs));
    }

    private function formData(array $overrides = []): array
    {
        return array_merge([
            'title' => 'Play Dead by Harlan Coben',
            'author' => 'Harlan Coben',
            'condition' => 'used',
            'price' => 750,
            'stock' => 1,
            'is_active' => 1,
        ], $overrides);
    }

    public function test_html_cleaner_keeps_formatting_and_removes_dangerous_markup(): void
    {
        $dirty = '<p class="ql-align-center evil" onclick="alert(1)"><strong>Format</strong> : Paperback</p>'
            . '<script>alert(1)</script><p><a href="javascript:alert(1)">bad</a> <a href="https://example.com">good</a></p>'
            . '<ul><li><em>one</em></li></ul><blockquote>quote</blockquote><iframe src="x"></iframe><span style="color:red">kept text</span>'
            . '<img src=x onerror=alert(1)><!-- comment -->';

        $clean = Html::clean($dirty);

        $this->assertStringContainsString('<p class="ql-align-center"><strong>Format</strong> : Paperback</p>', $clean);
        $this->assertStringContainsString('<a>bad</a>', $clean);
        $this->assertStringContainsString('<a href="https://example.com" target="_blank" rel="noopener nofollow">good</a>', $clean);
        $this->assertStringContainsString('<ul><li><em>one</em></li></ul>', $clean);
        $this->assertStringContainsString('<blockquote>quote</blockquote>', $clean);
        $this->assertStringContainsString('kept text', $clean);
        foreach (['script', 'onclick', 'javascript', 'iframe', 'style=', '<span', '<img', 'onerror', 'evil', 'comment'] as $bad) {
            $this->assertStringNotContainsStringIgnoringCase($bad, $clean);
        }

        $this->assertNull(Html::clean('<p><br></p>'));
        $this->assertNull(Html::clean('   '));
        $this->assertSame('<p>Sinhala: පොත</p>', Html::clean('<p>Sinhala: පොත</p>'));
    }

    public function test_plain_text_descriptions_still_render_as_paragraphs(): void
    {
        $book = $this->book(['description' => "First para & more.\nline two\n\nSecond 5 < 6 para"]);

        $this->assertSame("<p>First para &amp; more.<br>\nline two</p><p>Second 5 &lt; 6 para</p>", $book->descriptionHtml());
        $this->assertSame('First para & more. line two Second 5 < 6 para', $book->plainDescription());
    }

    public function test_admin_saves_rich_descriptions_tags_and_product_page_shows_them(): void
    {
        $this->actingAs($this->admin)->post('/admin/books', $this->formData([
            'short_description' => '<p><strong>Format</strong> : Paperback</p><p><strong>Condition</strong> : Used Good</p><script>x()</script>',
            'description' => '<p><strong>The mysterious drowning death</strong> of her husband…</p>',
            'tags' => 'Crime, Thriller, crime ,  Harlan   Coben',
        ]))->assertRedirect();

        $book = Book::where('title', 'Play Dead by Harlan Coben')->firstOrFail();
        $this->assertSame('<p><strong>Format</strong> : Paperback</p><p><strong>Condition</strong> : Used Good</p>', $book->short_description);
        $this->assertEqualsCanonicalizing(['Crime', 'Harlan Coben', 'Thriller'], $book->tags->pluck('name')->all());
        $this->assertSame(3, Tag::count());

        $this->get('/book/' . $book->slug)->assertOk()
            ->assertSee('<strong>Format</strong> : Paperback', false)
            ->assertSee('<strong>The mysterious drowning death</strong>', false)
            ->assertSee('/shop?tag=crime', false)
            ->assertDontSee('x()', false);

        // Tag page and tag search
        $this->get('/shop?tag=crime')->assertOk()->assertSee('Tagged “Crime”', false)->assertSee('Play Dead by Harlan Coben');
        $this->get('/shop?tag=no-such-tag')->assertNotFound();
        $this->get('/shop?q=thriller')->assertOk()->assertSee('Play Dead by Harlan Coben');

        // Edit form shows the tags; removing them deletes unused tags
        $this->actingAs($this->admin)->get('/admin/books/' . $book->id . '/edit')->assertOk()
            ->assertSee('Crime, Harlan Coben, Thriller')->assertSee('Online');
        $this->actingAs($this->admin)->put('/admin/books/' . $book->id, $this->formData(['tags' => 'Mystery']))->assertRedirect();
        $this->assertSame(['Mystery'], $book->fresh()->tags->pluck('name')->all());
        $this->assertSame(1, Tag::count());

        // An empty editor saves as nothing
        $this->actingAs($this->admin)->put('/admin/books/' . $book->id, $this->formData(['description' => '<p><br></p>']));
        $this->assertNull($book->fresh()->description);
    }

    public function test_discounted_price_is_used_in_cart_and_checkout(): void
    {
        $book = $this->book(['sale_price' => 700, 'compare_price' => 2500]);

        $this->assertTrue($book->isOnSale());
        $this->assertSame(700, $book->currentPrice());
        $this->assertSame(2500, $book->wasPrice());
        $this->assertSame(72, $book->discountPercent());

        $this->get('/book/play-dead')->assertSee('LKR 700')->assertSee('LKR 2,500');

        $this->post('/cart/add/' . $book->id, ['qty' => 2]);
        $this->get('/cart')->assertSee('LKR 700 each', false);
        $this->post('/checkout', [
            'customer_name' => 'Amal Perera', 'email' => 'amal@example.com', 'phone' => '0772831810',
            'address' => '12 Main Street', 'city' => 'Colombo', 'district' => 'Colombo', 'payment_method' => 'cod',
        ])->assertRedirect();

        $order = Order::with('items')->firstOrFail();
        $this->assertSame(1400, $order->subtotal);
        $this->assertSame(700, $order->items->first()->price);
    }

    public function test_sale_schedule_controls_when_the_discount_applies(): void
    {
        $future = $this->book(['sale_price' => 700, 'sale_starts_at' => now()->addDay()->startOfDay()]);
        $this->assertFalse($future->isOnSale());
        $this->assertTrue($future->saleIsScheduled());
        $this->assertSame(1000, $future->currentPrice());
        $this->assertNull($future->discountPercent());

        $expired = $this->book(['slug' => 'expired', 'sale_price' => 700, 'sale_ends_at' => now()->subDay()->endOfDay()]);
        $this->assertSame(1000, $expired->currentPrice());

        $running = $this->book(['slug' => 'running', 'sale_price' => 600,
            'sale_starts_at' => now()->startOfDay(), 'sale_ends_at' => now()->endOfDay()]);
        $this->assertSame(600, $running->currentPrice());
        $this->assertSame(1000, $running->wasPrice());

        // Price filter and sort use the price customers actually pay
        $this->get('/shop?max=650')->assertSee('/book/running', false)->assertDontSee('/book/expired', false)->assertDontSee('/book/play-dead', false);
        $sorted = $this->get('/shop?sort=price_asc')->getContent();
        $this->assertLessThan(strpos($sorted, '/book/expired'), strpos($sorted, '/book/running'));
    }

    public function test_admin_sale_validation_and_schedule_dates(): void
    {
        $this->actingAs($this->admin)->post('/admin/books', $this->formData(['sale_price' => 800]))
            ->assertSessionHasErrors(['sale_price' => 'The discounted price must be lower than the price.']);

        $this->actingAs($this->admin)->post('/admin/books', $this->formData([
            'sale_price' => 500, 'sale_starts_at' => '2026-12-20', 'sale_ends_at' => '2026-12-10',
        ]))->assertSessionHasErrors('sale_ends_at');

        $this->actingAs($this->admin)->post('/admin/books', $this->formData([
            'sale_price' => 500, 'sale_starts_at' => '2026-12-10', 'sale_ends_at' => '2026-12-20',
        ]))->assertSessionHasNoErrors();
        $book = Book::firstWhere('title', 'Play Dead by Harlan Coben');
        $this->assertSame('2026-12-10 00:00:00', $book->sale_starts_at->format('Y-m-d H:i:s'));
        $this->assertSame('2026-12-20 23:59:59', $book->sale_ends_at->format('Y-m-d H:i:s'));

        // Clearing the discounted price also clears its schedule
        $this->actingAs($this->admin)->put('/admin/books/' . $book->id, $this->formData([
            'sale_price' => '', 'sale_starts_at' => '2026-12-10', 'sale_ends_at' => '2026-12-20',
        ]))->assertSessionHasNoErrors();
        $book->refresh();
        $this->assertNull($book->sale_price);
        $this->assertNull($book->sale_starts_at);
        $this->assertNull($book->sale_ends_at);
    }
}
