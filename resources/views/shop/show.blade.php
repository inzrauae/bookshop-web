@extends('layouts.app')

@section('title', $book->title . ($book->author ? ' by ' . $book->author : ''))
@section('meta_description', \Illuminate\Support\Str::limit($book->plainDescription() ?: $book->title . ' — ' . $book->conditionLabel() . ' copy for ' . lkr($book->currentPrice()) . ' at ' . setting('site_name'), 160))
@if ($book->imageUrl())
  @section('og_image', $book->imageUrl())
@endif

@push('meta')
<script type="application/ld+json">
{!! json_encode([
  '@context' => 'https://schema.org',
  '@type' => 'Product',
  'name' => $book->title,
  'image' => $book->imageUrl() ?: asset('images/logo-emblem.png'),
  'description' => \Illuminate\Support\Str::limit($book->plainDescription(), 300),
  'sku' => $book->isbn ?: 'BOOK-' . $book->id,
  'brand' => ['@type' => 'Brand', 'name' => $book->publisher ?: setting('site_name')],
  'offers' => [
    '@type' => 'Offer',
    'priceCurrency' => 'LKR',
    'price' => $book->currentPrice(),
    'availability' => $book->stock > 0 ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
    'itemCondition' => $book->condition === 'new' ? 'https://schema.org/NewCondition' : 'https://schema.org/UsedCondition',
    'url' => route('shop.show', $book),
  ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}
</script>
@endpush

@section('content')
  @php
    $crumbs = ['Shop' => route('shop.index')];
    if ($book->category) { $crumbs[$book->category->name] = route('shop.category', $book->category); }
    $crumbs[\Illuminate\Support\Str::limit($book->title, 40)] = null;
  @endphp
  <div class="container">
    <nav class="crumbs crumbs--dark" aria-label="Breadcrumb">
      <a href="{{ route('home') }}"><i class="fa-solid fa-house"></i> Home</a>
      @foreach ($crumbs as $label => $url)
        <i class="fa-solid fa-chevron-right"></i>
        @if ($url)<a href="{{ $url }}">{{ $label }}</a>@else<span>{{ $label }}</span>@endif
      @endforeach
    </nav>
  </div>

  <section class="container product">
    <div class="product__media">
      <div class="product__cover">
        @include('partials.cover', ['book' => $book, 'class' => 'cover--lg'])
        <span class="cond cond--{{ $book->condition }}">{{ $book->conditionLabel() }}</span>
        @if ($book->discountPercent())<span class="off">-{{ $book->discountPercent() }}%</span>@endif
      </div>
    </div>

    <div class="product__info">
      @if ($book->category)
        <a href="{{ route('shop.category', $book->category) }}" class="product__cat"><i class="{{ $book->category->icon }}"></i> {{ $book->category->name }}</a>
      @endif
      <h1>{{ $book->title }}</h1>
      @if ($book->author)<p class="product__author">by <a href="{{ route('shop.index', ['q' => $book->author]) }}">{{ $book->author }}</a></p>@endif

      <div class="product__price">
        <strong>{{ lkr($book->currentPrice()) }}</strong>
        @if ($book->wasPrice())
          <del>{{ lkr($book->wasPrice()) }}</del>
          <span class="save">You save {{ lkr($book->wasPrice() - $book->currentPrice()) }}</span>
        @endif
      </div>
      @if ($book->isOnSale() && $book->sale_ends_at)
        <p class="sale-ends"><i class="fa-regular fa-clock"></i> Sale price ends {{ $book->sale_ends_at->format('j M Y') }}</p>
      @endif

      @if ($book->shortDescriptionHtml())
        <div class="prose product__short">{!! $book->shortDescriptionHtml() !!}</div>
      @endif

      <div class="product__condition cond-box cond-box--{{ $book->condition }}">
        <i class="fa-solid {{ $book->condition === 'new' ? 'fa-certificate' : ($book->condition === 'used' ? 'fa-book-bookmark' : 'fa-tags') }}"></i>
        <div>
          <strong>Condition: {{ $book->conditionLabel() }}</strong>
          <span>{{ $book->condition_note ?: ($book->condition === 'new' ? 'Brand new, unread copy.' : 'Checked page by page before listing.') }}</span>
        </div>
      </div>

      <p class="stock {{ $book->stock > 0 ? 'stock--in' : 'stock--out' }}">
        @if ($book->stock > 0)
          <i class="fa-solid fa-circle-check"></i> In stock
          @if ($book->stock <= 3) — only {{ $book->stock }} {{ $book->stock === 1 ? 'copy' : 'copies' }} left @endif
        @else
          <i class="fa-solid fa-circle-xmark"></i> Sold out — ask us to notify you when it is back
        @endif
      </p>

      @if ($book->stock > 0)
        <form method="POST" action="{{ route('cart.add', $book->id) }}" class="product__buy js-add-to-cart">
          @csrf
          <div class="qty" data-qty>
            <button type="button" data-step="-1" aria-label="Decrease quantity">−</button>
            <input type="number" name="qty" value="1" min="1" max="{{ min($book->stock, \App\Services\Cart::MAX_QTY) }}" aria-label="Quantity">
            <button type="button" data-step="1" aria-label="Increase quantity">+</button>
          </div>
          <button type="submit" class="btn btn--teal"><i class="fa-solid fa-cart-shopping"></i> Add to Cart</button>
          <button type="submit" name="buy_now" value="1" class="btn btn--gold js-no-ajax">Buy Now</button>
        </form>
      @endif

      <div class="product__actions">
        <a href="{{ whatsapp_link('Hello, I would like to order: ' . $book->title . ' (' . $book->conditionLabel() . ', ' . lkr($book->currentPrice()) . ') ' . route('shop.show', $book)) }}" target="_blank" rel="noopener" class="btn btn--whatsapp"><i class="fa-brands fa-whatsapp"></i> Order on WhatsApp</a>
        @auth
          <form method="POST" action="{{ route('account.wishlist.toggle', $book->id) }}" class="js-wishlist">
            @csrf
            <button type="submit" class="btn btn--outline {{ $inWishlist ? 'is-saved' : '' }}"><i class="{{ $inWishlist ? 'fa-solid' : 'fa-regular' }} fa-heart"></i> <span>{{ $inWishlist ? 'Saved' : 'Save to Wishlist' }}</span></button>
          </form>
        @else
          <a href="{{ route('login') }}" class="btn btn--outline"><i class="fa-regular fa-heart"></i> Save to Wishlist</a>
        @endauth
      </div>

      <ul class="product__perks">
        <li><i class="fa-solid fa-truck-fast"></i> Islandwide delivery — free over {{ lkr(setting('free_shipping_threshold')) }}</li>
        <li><i class="fa-solid fa-hand-holding-dollar"></i> Cash on delivery available</li>
        <li><i class="fa-solid fa-rotate-left"></i> 7-day damage replacement guarantee</li>
      </ul>
    </div>
  </section>

  <section class="container product-details">
    <div class="tabs-box">
      <h2>About this book</h2>
      @if ($book->descriptionHtml())
        <div class="prose">{!! $book->descriptionHtml() !!}</div>
      @else
        <p class="muted">No description yet. Message us on WhatsApp for more details about this copy.</p>
      @endif
    </div>
    <div class="tabs-box">
      <h2>Details</h2>
      <dl class="specs">
        @if ($book->author)<dt>Author</dt><dd>{{ $book->author }}</dd>@endif
        @if ($book->publisher)<dt>Publisher</dt><dd>{{ $book->publisher }}</dd>@endif
        @if ($book->isbn)<dt>ISBN</dt><dd>{{ $book->isbn }}</dd>@endif
        @if ($book->language)<dt>Language</dt><dd>{{ $book->language }}</dd>@endif
        @if ($book->format)<dt>Format</dt><dd>{{ $book->format }}</dd>@endif
        @if ($book->pages)<dt>Pages</dt><dd>{{ number_format($book->pages) }}</dd>@endif
        <dt>Condition</dt><dd>{{ $book->conditionLabel() }}</dd>
        @if ($book->category)<dt>Category</dt><dd><a href="{{ route('shop.category', $book->category) }}">{{ $book->category->name }}</a></dd>@endif
      </dl>
      @if ($book->tags->isNotEmpty())
        <div class="tag-list" aria-label="Tags">
          @foreach ($book->tags as $t)
            <a href="{{ route('shop.index', ['tag' => $t->slug]) }}" class="tag-chip"><i class="fa-solid fa-tag"></i> {{ $t->name }}</a>
          @endforeach
        </div>
      @endif
    </div>
  </section>

  @if ($related->isNotEmpty())
  <section class="shelf container">
    <div class="shelf__head">
      <div><p class="kicker">YOU MAY ALSO LIKE</p><h2>Related Books</h2></div>
    </div>
    @include('partials.book-row', ['books' => $related])
  </section>
  @endif
@endsection
