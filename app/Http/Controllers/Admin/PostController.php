<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Support\Slug;
use App\Support\Uploads;
use App\Support\Html;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        return view('admin.posts.index', ['posts' => Post::latest()->paginate(20)]);
    }

    public function create()
    {
        return view('admin.posts.form', ['post' => new Post(['is_published' => true, 'published_at' => now()])]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['slug'] = Slug::unique(Post::class, ($data['slug'] ?? null) ?: $data['title'], null, 'post');
        if ($request->hasFile('image')) {
            $data['image'] = Uploads::store($request->file('image'), 'posts');
        }
        Post::create($data);

        return redirect()->route('admin.posts.index')->with('success', 'Post created.');
    }

    public function edit(Post $post)
    {
        return view('admin.posts.form', compact('post'));
    }

    public function update(Request $request, Post $post)
    {
        $data = $this->validated($request);
        $data['slug'] = Slug::unique(Post::class, ($data['slug'] ?? null) ?: $data['title'], $post->id, 'post');
        if ($request->hasFile('image')) {
            Uploads::delete('posts', $post->image);
            $data['image'] = Uploads::store($request->file('image'), 'posts');
        } elseif ($request->boolean('remove_image')) {
            Uploads::delete('posts', $post->image);
            $data['image'] = null;
        }
        $post->update($data);

        return redirect()->route('admin.posts.index')->with('success', 'Post updated.');
    }

    public function destroy(Post $post)
    {
        Uploads::delete('posts', $post->image);
        $post->delete();

        return redirect()->route('admin.posts.index')->with('success', 'Post deleted.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'slug' => ['nullable', 'string', 'max:200', 'alpha_dash'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'body' => ['required', 'string', 'max:100000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'published_at' => ['nullable', 'date'],
            'is_published' => ['nullable', 'boolean'],
        ]);
        unset($data['image']);
        $data['body'] = Html::clean($data['body']);
        if ($data['body'] === null) {
            throw \Illuminate\Validation\ValidationException::withMessages(['body' => 'Please write the article.']);
        }
        $data['is_published'] = $request->boolean('is_published');
        $data['published_at'] = $data['published_at'] ?? now();

        return $data;
    }
}
