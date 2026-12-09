<?php

namespace App\Http\Controllers;

use App\Models\Post;

class BlogController extends Controller
{
    public function index()
    {
        return view('blog.index', ['posts' => Post::published()->paginate(9)]);
    }

    public function show(Post $post)
    {
        abort_unless($post->is_published && (! $post->published_at || $post->published_at->isPast()), 404);

        return view('blog.show', [
            'post' => $post,
            'recent' => Post::published()->where('id', '!=', $post->id)->take(4)->get(),
        ]);
    }
}
