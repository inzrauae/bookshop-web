@extends('layouts.app')

@section('title', 'Blog')

@section('content')
  @include('partials.page-hero', ['title' => 'Reading Notes', 'subtitle' => 'Book recommendations, reading tips and news from our shelves.', 'crumbs' => ['Blog' => null]])
  <section class="container blog">
    @if ($posts->count())
      <div class="post-grid">
        @foreach ($posts as $post)
          @include('blog._card', ['post' => $post])
        @endforeach
      </div>
      {{ $posts->links() }}
    @else
      <div class="empty"><i class="fa-solid fa-newspaper"></i><h3>No articles yet</h3><p>Check back soon for reading notes and recommendations.</p></div>
    @endif
  </section>
@endsection
