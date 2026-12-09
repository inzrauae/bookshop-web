<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use App\Support\Slug;
use App\Support\Uploads;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $books = Book::with('category')
            ->search($request->query('q'))
            ->when($request->query('category'), fn ($q, $c) => $q->where('category_id', $c))
            ->when($request->query('condition'), fn ($q, $c) => $q->where('condition', $c))
            ->when($request->query('stock') === 'out', fn ($q) => $q->where('stock', '<=', 0))
            ->when($request->query('stock') === 'low', fn ($q) => $q->whereBetween('stock', [1, 2]))
            ->latest()->paginate(20)->withQueryString();

        return view('admin.books.index', [
            'books' => $books,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.books.form', [
            'book' => new Book(['condition' => 'new', 'stock' => 1, 'is_active' => true, 'language' => 'English']),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['slug'] = Slug::unique(Book::class, ($data['slug'] ?? null) ?: $data['title'], null, 'book');
        if ($request->hasFile('image')) {
            $data['image'] = Uploads::store($request->file('image'), 'books');
        }
        $book = Book::create($data);

        return redirect()->route('admin.books.edit', $book)->with('success', 'Book added.');
    }

    public function edit(Book $book)
    {
        return view('admin.books.form', [
            'book' => $book,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Book $book)
    {
        $data = $this->validated($request, $book);
        $data['slug'] = Slug::unique(Book::class, ($data['slug'] ?? null) ?: $data['title'], $book->id, 'book');

        if ($request->hasFile('image')) {
            Uploads::delete('books', $book->image);
            $data['image'] = Uploads::store($request->file('image'), 'books');
        } elseif ($request->boolean('remove_image')) {
            Uploads::delete('books', $book->image);
            $data['image'] = null;
        }
        $book->update($data);

        return redirect()->route('admin.books.edit', $book)->with('success', 'Book updated.');
    }

    public function destroy(Book $book)
    {
        Uploads::delete('books', $book->image);
        $book->delete();

        return redirect()->route('admin.books.index')->with('success', 'Book deleted.');
    }

    private function validated(Request $request, ?Book $book = null): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'slug' => ['nullable', 'string', 'max:200', 'alpha_dash'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'author' => ['nullable', 'string', 'max:150'],
            'isbn' => ['nullable', 'string', 'max:30'],
            'publisher' => ['nullable', 'string', 'max:150'],
            'language' => ['nullable', 'string', 'max:50'],
            'format' => ['nullable', 'string', 'max:50'],
            'pages' => ['nullable', 'integer', 'min:1', 'max:100000'],
            'description' => ['nullable', 'string', 'max:20000'],
            'condition' => ['required', Rule::in(array_keys(Book::CONDITIONS))],
            'condition_note' => ['nullable', 'string', 'max:200'],
            'price' => ['required', 'integer', 'min:0', 'max:10000000'],
            'compare_price' => ['nullable', 'integer', 'min:0', 'max:10000000'],
            'stock' => ['required', 'integer', 'min:0', 'max:100000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'is_featured' => ['nullable', 'boolean'],
            'is_bestseller' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        unset($data['image']);
        $data['language'] = $data['language'] ?? 'English';
        foreach (['is_featured', 'is_bestseller', 'is_active'] as $flag) {
            $data[$flag] = $request->boolean($flag);
        }
        if (! empty($data['compare_price']) && $data['compare_price'] <= $data['price']) {
            $data['compare_price'] = null;
        }

        return $data;
    }
}
