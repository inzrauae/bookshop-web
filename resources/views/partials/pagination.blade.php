@if ($paginator->hasPages())
  <nav class="pager" role="navigation" aria-label="Pagination">
    @if ($paginator->onFirstPage())
      <span class="pager__btn is-disabled" aria-disabled="true"><i class="fa-solid fa-chevron-left"></i></span>
    @else
      <a class="pager__btn" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Previous page"><i class="fa-solid fa-chevron-left"></i></a>
    @endif

    @foreach ($elements as $element)
      @if (is_string($element))
        <span class="pager__btn is-dots">{{ $element }}</span>
      @endif
      @if (is_array($element))
        @foreach ($element as $page => $url)
          @if ($page == $paginator->currentPage())
            <span class="pager__btn is-active" aria-current="page">{{ $page }}</span>
          @else
            <a class="pager__btn" href="{{ $url }}">{{ $page }}</a>
          @endif
        @endforeach
      @endif
    @endforeach

    @if ($paginator->hasMorePages())
      <a class="pager__btn" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Next page"><i class="fa-solid fa-chevron-right"></i></a>
    @else
      <span class="pager__btn is-disabled" aria-disabled="true"><i class="fa-solid fa-chevron-right"></i></span>
    @endif
  </nav>
@endif
