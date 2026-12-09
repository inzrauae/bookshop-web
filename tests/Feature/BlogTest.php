<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\Setting;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\DemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BlogTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Setting::flush();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_demo_articles_are_complete_and_render_with_formatting(): void
    {
        $this->seed(DemoSeeder::class);
        $this->assertSame(4, Post::count());

        $this->get('/blog')->assertOk()
            ->assertSee('A reader’s guide to rare and out-of-print books')
            ->assertSee('How we grade our used books');

        $this->get('/blog/a-readers-guide-to-rare-and-out-of-print-books')->assertOk()
            ->assertSee('<h2>How to recognise a first edition</h2>', false)
            ->assertSee('<a href="/category/rare-out-of-print">', false);

        $this->get('/blog/10-books-every-young-reader-should-own')->assertOk()
            ->assertSee('<em>Charlotte’s Web</em>', false);

        // Every article is a full piece, not a stub
        Post::all()->each(fn (Post $p) => $this->assertGreaterThan(1800, mb_strlen(strip_tags($p->body)), $p->title));
    }

    public function test_admin_saves_sanitised_rich_text_and_old_plain_posts_still_render(): void
    {
        $admin = User::factory()->create();
        $admin->is_admin = true;
        $admin->save();

        $this->actingAs($admin)->post('/admin/posts', [
            'title' => 'Pop-up sale this weekend',
            'body' => '<h2>Where</h2><p>Bring a bag!</p><script>alert(1)</script>',
            'is_published' => 1,
        ])->assertRedirect();
        $post = Post::firstWhere('title', 'Pop-up sale this weekend');
        $this->assertSame('<h2>Where</h2><p>Bring a bag!</p>', $post->body);
        $this->get('/blog/' . $post->slug)->assertSee('<h2>Where</h2>', false)->assertDontSee('alert(1)', false);
        $this->assertSame('Where Bring a bag!', $post->summary());

        $this->actingAs($admin)->post('/admin/posts', ['title' => 'Empty', 'body' => '<p><br></p>', 'is_published' => 1])
            ->assertSessionHasErrors('body');

        $old = Post::create(['title' => 'Old', 'slug' => 'old', 'body' => "Line one\n\nLine <two>", 'is_published' => true, 'published_at' => now()]);
        $this->get('/blog/old')->assertSee('<p>Line one</p><p>Line &lt;two&gt;</p>', false);
        $this->actingAs($admin)->get('/admin/posts/' . $old->id . '/edit')->assertOk()->assertSee('data-rich="full"', false);
    }
}
