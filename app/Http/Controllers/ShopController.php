<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public const SORTS = [
        'newest' => 'Newest first',
        'price_asc' => 'Price: low to high',
        'price_desc' => 'Price: high to low',
        'title' => 'Title: A – Z',
        'popular' => 'Most popular',
    ];

    public function index(Request $request, ?Category $category = null)
    {
        if ($category && ! $category->is_active) {
            abort(404);
        }

        $q = trim((string) $request->query('q', ''));
        $condition = $request->query('condition');
        $condition = is_string($condition) && array_key_exists($condition, Book::CONDITIONS) ? $condition : null;
        $sort = $request->query('sort');
        $sort = is_string($sort) && array_key_exists($sort, self::SORTS) ? $sort : 'newest';
        $min = is_numeric($request->query('min')) ? max(0, (int) $request->query('min')) : null;
        $max = is_numeric($request->query('max')) ? max(0, (int) $request->query('max')) : null;
        $inStock = $request->boolean('in_stock');
        $catSlug = $category?->slug ?? (is_string($request->query('category')) ? $request->query('category') : null);
        $tag = is_string($request->query('tag')) && $request->query('tag') !== '' ? Tag::where('slug', $request->query('tag'))->first() : null;
        if ($request->filled('tag') && ! $tag) {
            abort(404);
        }
        [$priceSql, $priceBindings] = Book::currentPriceSql();

        $query = Book::active()->with('category')->search($q);

        if ($category) {
            $query->where('category_id', $category->id);
        } elseif ($catSlug) {
            $query->whereHas('category', fn ($c) => $c->where('slug', $catSlug));
        }
        if ($tag) {
            $query->whereHas('tags', fn ($t) => $t->whereKey($tag->id));
        }
        if ($condition) {
            $query->where('condition', $condition);
        }
        if ($min !== null) {
            $query->whereRaw("$priceSql >= ?", [...$priceBindings, $min]);
        }
        if ($max !== null && $max > 0) {
            $query->whereRaw("$priceSql <= ?", [...$priceBindings, $max]);
        }
        if ($inStock) {
            $query->where('stock', '>', 0);
        }
        if ($request->boolean('featured')) {
            $query->where('is_featured', true);
        }
        if ($request->boolean('bestseller')) {
            $query->where('is_bestseller', true);
        }

        match ($sort) {
            'price_asc' => $query->orderByRaw("$priceSql asc", $priceBindings)->orderBy('id'),
            'price_desc' => $query->orderByRaw("$priceSql desc", $priceBindings)->orderBy('id'),
            'title' => $query->orderBy('title'),
            'popular' => $query->orderByDesc('views')->orderByDesc('id'),
            default => $query->orderByDesc('created_at')->orderByDesc('id'),
        };

        $books = $query->paginate(16)->withQueryString();

        $title = $category?->name
            ?? ($tag ? 'Tagged “' . $tag->name . '”'
            : ($q !== '' ? 'Search results for “' . $q . '”' : ($condition ? Book::CONDITIONS[$condition] . ' Books' : 'All Books')));

        return view('shop.index', [
            'books' => $books,
            'categories' => Category::active()->withCount(['books' => fn ($b) => $b->where('is_active', true)])->get(),
            'currentCategory' => $category,
            'catSlug' => $catSlug,
            'filters' => compact('q', 'condition', 'sort', 'min', 'max', 'inStock') + ['tag' => $tag?->slug],
            'sorts' => self::SORTS,
            'pageTitle' => $title,
        ]);
    }

    public function category(Request $request, Category $category)
    {
        return $this->index($request, $category);
    }

    public function show(Book $book)
    {
        if (! $book->is_active) {
            abort(404);
        }

        $sessionKey = 'viewed_' . $book->id;
        if (! session()->has($sessionKey)) {
            Book::whereKey($book->id)->increment('views');
            session([$sessionKey => true]);
        }

        $related = Book::active()->with('category')
            ->where('id', '!=', $book->id)
            ->when($book->category_id, fn ($q) => $q->where('category_id', $book->category_id))
            ->inRandomOrder()->take(8)->get();

        $book->load('category', 'tags');

        return view('shop.show', [
            'book' => $book,
            'related' => $related,
            'inWishlist' => auth()->check() && auth()->user()->wishlist()->where('books.id', $book->id)->exists(),
        ]);
    }

    public function suggest(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        if (mb_strlen($q) < 2) {
            return response()->json([]);
        }

        $books = Book::active()->search($q)->orderByDesc('views')->take(6)
            ->get(['id', 'title', 'slug', 'author', 'price', 'sale_price', 'sale_starts_at', 'sale_ends_at', 'image', 'condition']);

        return response()->json($books->map(fn (Book $b) => [
            'title' => $b->title,
            'author' => $b->author,
            'price' => lkr($b->currentPrice()),
            'condition' => $b->conditionLabel(),
            'image' => $b->imageUrl(),
            'url' => route('shop.show', $b),
        ]));
    }
}
