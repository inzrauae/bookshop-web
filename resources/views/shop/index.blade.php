@extends('layouts.app')

@section('title', $pageTitle)
@section('meta_description', $currentCategory?->description ?: 'Browse ' . strtolower($pageTitle) . ' at ' . setting('site_name') . ' — new, used and bargain books delivered islandwide in Sri Lanka.')

@section('content')
  @php
    $crumbs = ['Shop' => $currentCategory || $filters['q'] !== '' || $filters['condition'] ? route('shop.index') : null];
    if ($currentCategory) { $crumbs[$currentCategory->name] = null; }
    elseif ($filters['condition']) { $crumbs[\App\Models\Book::CONDITIONS[$filters['condition']]] = null; }
    elseif ($filters['q'] !== '') { $crumbs['Search'] = null; }
    $baseUrl = $currentCategory ? route('shop.category', $currentCategory) : route('shop.index');
  @endphp
  @include('partials.page-hero', [
    'title' => $pageTitle,
    'subtitle' => $currentCategory?->description ?: setting('tagline') . ' — ' . strtolower(setting('tagline_sub')) . '.',
    'crumbs' => $crumbs,
  ])

  <div class="container shop">
    <aside class="shop__filters" id="filters">
      <div class="filters__head">
        <h3><i class="fa-solid fa-sliders"></i> Filters</h3>
        <button type="button" class="filters__close" data-close-filters aria-label="Close filters"><i class="fa-solid fa-xmark"></i></button>
      </div>
      <form method="GET" action="{{ $baseUrl }}" class="filters">
        @if ($filters['q'] !== '')<input type="hidden" name="q" value="{{ $filters['q'] }}">@endif
        @if ($filters['tag'])<input type="hidden" name="tag" value="{{ $filters['tag'] }}">@endif
        <input type="hidden" name="sort" value="{{ $filters['sort'] }}">

        <div class="filter-group">
          <h4>Condition</h4>
          <label class="radio"><input type="radio" name="condition" value="" {{ ! $filters['condition'] ? 'checked' : '' }}> All conditions</label>
          @foreach (\App\Models\Book::CONDITIONS as $key => $label)
            <label class="radio"><input type="radio" name="condition" value="{{ $key }}" {{ $filters['condition'] === $key ? 'checked' : '' }}> {{ $label }}</label>
          @endforeach
        </div>

        <div class="filter-group">
          <h4>Price (LKR)</h4>
          <div class="price-range">
            <input type="number" name="min" min="0" step="50" placeholder="Min" value="{{ $filters['min'] }}" aria-label="Minimum price">
            <span>–</span>
            <input type="number" name="max" min="0" step="50" placeholder="Max" value="{{ $filters['max'] }}" aria-label="Maximum price">
          </div>
        </div>

        <div class="filter-group">
          <label class="check"><input type="checkbox" name="in_stock" value="1" {{ $filters['inStock'] ? 'checked' : '' }}> In stock only</label>
        </div>

        <button type="submit" class="btn btn--teal w-100">Apply Filters</button>
        <a href="{{ $baseUrl }}" class="btn btn--outline w-100 mt-sm">Clear</a>
      </form>

      <div class="filter-group filter-cats">
        <h4>Categories</h4>
        <a href="{{ route('shop.index', array_filter(['condition' => $filters['condition'], 'q' => $filters['q'] ?: null])) }}" class="{{ ! $currentCategory ? 'active' : '' }}">
          <span><i class="fa-solid fa-book"></i> All Books</span>
        </a>
        @foreach ($categories as $c)
          <a href="{{ route('shop.category', array_merge(['category' => $c->slug], array_filter(['condition' => $filters['condition']]))) }}" class="{{ $currentCategory && $currentCategory->id === $c->id ? 'active' : '' }}">
            <span><i class="{{ $c->icon }}"></i> {{ $c->name }}</span><small>{{ $c->books_count }}</small>
          </a>
        @endforeach
      </div>
    </aside>
    <div class="filters-overlay" data-close-filters></div>

    <section class="shop__main">
      <div class="shop__bar">
        <p class="shop__count">
          @if ($books->total())
            Showing <strong>{{ $books->firstItem() }}–{{ $books->lastItem() }}</strong> of <strong>{{ $books->total() }}</strong> books
          @else
            No books found
          @endif
        </p>
        <div class="shop__tools">
          <button type="button" class="btn btn--outline btn--sm filters-toggle" data-open-filters><i class="fa-solid fa-sliders"></i> Filters</button>
          <form method="GET" action="{{ $baseUrl }}" class="sort-form">
            @foreach (request()->except(['sort', 'page']) as $k => $v)
              @if (is_string($v))<input type="hidden" name="{{ $k }}" value="{{ $v }}">@endif
            @endforeach
            <label for="sort" class="sr-only">Sort by</label>
            <select name="sort" id="sort" class="js-autosubmit">
              @foreach ($sorts as $key => $label)
                <option value="{{ $key }}" {{ $filters['sort'] === $key ? 'selected' : '' }}>{{ $label }}</option>
              @endforeach
            </select>
          </form>
        </div>
      </div>

      @if ($filters['condition'] || $filters['min'] !== null || $filters['max'] !== null || $filters['inStock'] || $filters['q'] !== '')
        <div class="chips">
          @if ($filters['q'] !== '')<a class="chip" href="{{ request()->fullUrlWithQuery(['q' => null, 'page' => null]) }}">“{{ $filters['q'] }}” <i class="fa-solid fa-xmark"></i></a>@endif
          @if ($filters['condition'])<a class="chip" href="{{ request()->fullUrlWithQuery(['condition' => null, 'page' => null]) }}">{{ \App\Models\Book::CONDITIONS[$filters['condition']] }} <i class="fa-solid fa-xmark"></i></a>@endif
          @if ($filters['min'] !== null)<a class="chip" href="{{ request()->fullUrlWithQuery(['min' => null, 'page' => null]) }}">Min {{ lkr($filters['min']) }} <i class="fa-solid fa-xmark"></i></a>@endif
          @if ($filters['max'] !== null)<a class="chip" href="{{ request()->fullUrlWithQuery(['max' => null, 'page' => null]) }}">Max {{ lkr($filters['max']) }} <i class="fa-solid fa-xmark"></i></a>@endif
          @if ($filters['inStock'])<a class="chip" href="{{ request()->fullUrlWithQuery(['in_stock' => null, 'page' => null]) }}">In stock <i class="fa-solid fa-xmark"></i></a>@endif
        </div>
      @endif

      @if ($books->count())
        <div class="book-grid">
          @foreach ($books as $book)
            @include('partials.book-card', ['book' => $book])
          @endforeach
        </div>
        {{ $books->links() }}
      @else
        <div class="empty">
          <i class="fa-solid fa-book-open-reader"></i>
          <h3>We couldn't find that book… yet!</h3>
          <p>Try a different search or filter — or ask us on WhatsApp and we'll try to source it for you.</p>
          <div class="empty__actions">
            <a href="{{ route('shop.index') }}" class="btn btn--teal">Browse All Books</a>
            <a href="{{ whatsapp_link('Hello, I am looking for: ' . $filters['q']) }}" target="_blank" rel="noopener" class="btn btn--gold"><i class="fa-brands fa-whatsapp"></i> Request This Book</a>
          </div>
        </div>
      @endif
    </section>
  </div>
@endsection
