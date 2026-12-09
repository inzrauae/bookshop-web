{{-- Book cover: uploaded photo, or a generated cloth-bound style cover --}}
@if ($book->imageUrl())
  <img class="cover cover--img {{ $class ?? '' }}" src="{{ $book->imageUrl() }}" alt="{{ $book->title }} cover" loading="lazy">
@else
  <div class="cover {{ $class ?? '' }}" style="{{ $book->coverStyle() }}" role="img" aria-label="{{ $book->title }}">
    <span class="cover__title">{{ \Illuminate\Support\Str::limit($book->title, 42) }}</span>
    @if ($book->author)<span class="cover__author">{{ \Illuminate\Support\Str::limit($book->author, 26) }}</span>@endif
  </div>
@endif
