<article class="post-card">
  <a href="{{ route('blog.show', $post) }}" class="post-card__media">
    @if ($post->imageUrl())
      <img src="{{ $post->imageUrl() }}" alt="{{ $post->title }}" loading="lazy">
    @else
      <div class="post-card__placeholder"><i class="fa-solid fa-feather-pointed"></i></div>
    @endif
  </a>
  <div class="post-card__body">
    <time datetime="{{ ($post->published_at ?? $post->created_at)->toDateString() }}">{{ ($post->published_at ?? $post->created_at)->format('d M Y') }}</time>
    <h3><a href="{{ route('blog.show', $post) }}">{{ $post->title }}</a></h3>
    <p>{{ $post->summary(140) }}</p>
    <a href="{{ route('blog.show', $post) }}" class="link-arrow">Read more <i class="fa-solid fa-arrow-right"></i></a>
  </div>
</article>
