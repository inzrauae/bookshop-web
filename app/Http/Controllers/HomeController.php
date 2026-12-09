<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\Post;
use App\Models\Testimonial;

class HomeController extends Controller
{
    public function index()
    {
        $base = fn () => Book::active()->with('category');

        $bestsellers = $base()->where('is_bestseller', true)->latest()->take(12)->get();
        if ($bestsellers->isEmpty()) {
            $bestsellers = $base()->orderByDesc('views')->take(12)->get();
        }

        return view('home', [
            'categories' => Category::active()->withCount(['books' => fn ($q) => $q->where('is_active', true)])->get(),
            'bestsellers' => $bestsellers,
            'newArrivals' => $base()->latest()->take(12)->get(),
            'featured' => $base()->where('is_featured', true)->latest()->take(8)->get(),
            'usedBooks' => $base()->where('condition', 'used')->where('stock', '>', 0)->latest()->take(12)->get(),
            'bargains' => $base()->where('condition', 'bargain')->where('stock', '>', 0)->latest()->take(12)->get(),
            'testimonials' => Testimonial::where('is_active', true)->orderBy('sort_order')->latest()->take(9)->get(),
            'posts' => Post::published()->take(4)->get(),
            'bookCount' => Book::active()->count(),
        ]);
    }
}
