<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\Post;

class SitemapController extends Controller
{
    public function index()
    {
        $urls = [];
        foreach (['home', 'shop.index', 'pages.about', 'pages.contact', 'pages.faq', 'blog.index', 'pages.shipping'] as $r) {
            $urls[] = ['loc' => route($r), 'lastmod' => null];
        }
        foreach (Category::active()->get() as $c) {
            $urls[] = ['loc' => route('shop.category', $c), 'lastmod' => $c->updated_at];
        }
        foreach (Book::active()->latest('updated_at')->take(5000)->get(['slug', 'updated_at']) as $b) {
            $urls[] = ['loc' => route('shop.show', $b), 'lastmod' => $b->updated_at];
        }
        foreach (Post::published()->get(['slug', 'updated_at']) as $p) {
            $urls[] = ['loc' => route('blog.show', $p), 'lastmod' => $p->updated_at];
        }

        return response()->view('sitemap', compact('urls'))->header('Content-Type', 'application/xml');
    }

    public function robots()
    {
        $lines = [
            'User-agent: *',
            'Disallow: /admin',
            'Disallow: /account',
            'Disallow: /cart',
            'Disallow: /checkout',
            'Disallow: /install',
            'Disallow: /search/suggest',
            '',
            'Sitemap: ' . route('sitemap'),
        ];

        return response(implode(PHP_EOL, $lines) . PHP_EOL)->header('Content-Type', 'text/plain');
    }
}
