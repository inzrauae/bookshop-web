@extends('layouts.app')

@section('title', $post->title)
@section('meta_description', $post->summary(160))
@if ($post->imageUrl())
  @section('og_image', $post->imageUrl())
@endif

@section('content')
  @include('partials.page-hero', ['title' => $post->title, 'subtitle' => ($post->published_at ?? $post->created_at)->format('d F Y'), 'crumbs' => ['Blog' => route('blog.index'), \Illuminate\Support\Str::limit($post->title, 40) => null]])
  <section class="container article-layout">
    <article class="card article">
      @if ($post->imageUrl())<img src="{{ $post->imageUrl() }}" alt="{{ $post->title }}" class="article__img">@endif
      <div class="prose">
        @foreach (preg_split("/\R{2,}/", trim($post->body)) as $para)
          <p>{!! nl2br(e($para)) !!}</p>
        @endforeach
      </div>
      <div class="share">
        <span>Share:</span>
        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(route('blog.show', $post)) }}" target="_blank" rel="noopener" aria-label="Share on Facebook"><i class="fa-brands fa-facebook-f"></i></a>
        <a href="https://wa.me/?text={{ rawurlencode($post->title . ' ' . route('blog.show', $post)) }}" target="_blank" rel="noopener" aria-label="Share on WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>
      </div>
    </article>
    <aside class="article-side">
      @if ($recent->isNotEmpty())
        <div class="card">
          <h3>More articles</h3>
          <ul class="side-list">
            @foreach ($recent as $r)
              <li><a href="{{ route('blog.show', $r) }}">{{ $r->title }}</a><small>{{ ($r->published_at ?? $r->created_at)->format('d M Y') }}</small></li>
            @endforeach
          </ul>
        </div>
      @endif
      <div class="card side-cta">
        <i class="fa-solid fa-book-open-reader"></i>
        <h3>Looking for a book?</h3>
        <p>Browse new, used and bargain titles.</p>
        <a href="{{ route('shop.index') }}" class="btn btn--teal btn--block">Shop Books</a>
      </div>
    </aside>
  </section>
@endsection
