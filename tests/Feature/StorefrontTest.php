<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Category;
use App\Models\Post;
use App\Models\Setting;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\DemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StorefrontTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Setting::flush();
        $this->seed(DatabaseSeeder::class);
        $this->seed(DemoSeeder::class);
    }

    public function test_all_public_pages_render(): void
    {
        $book = Book::first();
        $category = Category::first();
        $post = Post::first();

        $urls = [
            '/', '/shop', '/shop?condition=used', '/shop?condition=bargain&sort=price_asc', '/shop?q=alchemist',
            '/shop?min=500&max=2000&in_stock=1&sort=price_desc', '/shop?bestseller=1', '/shop?featured=1&page=2',
            '/shop?condition=nonsense&sort=hack&min=abc', '/shop?q=%25_%5C',
            '/category/' . $category->slug, '/book/' . $book->slug,
            '/cart', '/about', '/contact', '/faq', '/shipping-returns', '/privacy-policy', '/terms',
            '/blog', '/blog/' . $post->slug, '/track-order', '/login', '/register', '/forgot-password',
            '/sitemap.xml', '/robots.txt', '/search/suggest?q=the',
        ];

        foreach ($urls as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_home_shows_brand_and_books(): void
    {
        $this->get('/')
            ->assertSee('Handpicked Books')
            ->assertSee('+94 77 283 1810')
            ->assertSee('The Alchemist');
    }

    public function test_missing_and_hidden_items_return_404(): void
    {
        $this->get('/book/does-not-exist')->assertNotFound();
        $this->get('/category/does-not-exist')->assertNotFound();
        $this->get('/blog/does-not-exist')->assertNotFound();

        $book = Book::first();
        $book->update(['is_active' => false]);
        $this->get('/book/' . $book->slug)->assertNotFound();

        $cat = Category::first();
        $cat->update(['is_active' => false]);
        $this->get('/category/' . $cat->slug)->assertNotFound();

        $post = Post::first();
        $post->update(['is_published' => false]);
        $this->get('/blog/' . $post->slug)->assertNotFound();
    }

    public function test_shop_filters_work(): void
    {
        $this->get('/shop?condition=used')
            ->assertSee('To Kill a Mockingbird')
            ->assertDontSee('Atomic Habits');

        $this->get('/shop?q=Orwell')->assertSee('1984')->assertDontSee('The Alchemist');

        $this->get('/shop?min=3000')->assertSee('Atomic Habits')->assertDontSee('The Old Man and the Sea');
    }

    public function test_search_suggest_returns_json(): void
    {
        $this->getJson('/search/suggest?q=alch')
            ->assertOk()
            ->assertJsonFragment(['title' => 'The Alchemist']);

        $this->getJson('/search/suggest?q=a')->assertOk()->assertExactJson([]);
    }

    public function test_contact_form_stores_message(): void
    {
        $this->post('/contact', [
            'name' => 'Test Reader',
            'email' => 'reader@example.com',
            'message' => 'Do you have The Hobbit?',
        ])->assertRedirect()->assertSessionHas('success');

        $this->assertDatabaseHas('contact_messages', ['email' => 'reader@example.com']);
    }

    public function test_contact_honeypot_blocks_spam(): void
    {
        $this->post('/contact', [
            'name' => 'Bot', 'email' => 'bot@example.com', 'message' => 'spam spam', 'website' => 'http://spam',
        ])->assertRedirect();

        $this->assertDatabaseMissing('contact_messages', ['email' => 'bot@example.com']);
    }

    public function test_newsletter_subscribe_is_idempotent(): void
    {
        $this->post('/subscribe', ['email' => 'Fan@Example.com'])->assertRedirect();
        $this->postJson('/subscribe', ['email' => 'fan@example.com'])->assertOk()->assertJson(['ok' => true]);
        $this->assertDatabaseCount('subscribers', 1);

        $this->postJson('/subscribe', ['email' => 'not-an-email'])->assertStatus(422);
    }

    public function test_contact_details_and_popup_sale_setting(): void
    {
        $this->get('/contact')->assertOk()
            ->assertSee('Brandiyawatte Road, Wellampitiya')
            ->assertSee('+94 77 283 1810')
            ->assertSee('+94 72 215 0250')
            ->assertSee('tel:+94722150250', false);

        $this->get('/')->assertOk()->assertSee('Pop-Up Sale');

        \App\Models\Setting::put(['popup_sale' => 'Sat 14 Dec · Test Hall', 'phone2' => '']);
        $this->get('/')->assertSee('Sat 14 Dec · Test Hall');
        $this->get('/contact')->assertDontSee('tel:+94722150250', false);
    }
}
