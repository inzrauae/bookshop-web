<article class="book-card">
  <a href="{{ route('shop.show', $book) }}" class="book-card__media" aria-label="{{ $book->title }}">
    @include('partials.cover', ['book' => $book])
    <span class="cond cond--{{ $book->condition }}">{{ $book->conditionLabel() }}</span>
    @if ($book->discountPercent())
      <span class="off">-{{ $book->discountPercent() }}%</span>
    @endif
  </a>
  <h4><a href="{{ route('shop.show', $book) }}">{{ $book->title }}</a></h4>
  @if ($book->author)<p class="book-card__author">{{ $book->author }}</p>@endif
  <div class="price">
    {{ lkr($book->price) }}
    @if ($book->compare_price && $book->compare_price > $book->price)
      <del>{{ lkr($book->compare_price) }}</del>
    @endif
  </div>
  @if ($book->stock > 0)
    <form method="POST" action="{{ route('cart.add', $book->id) }}" class="js-add-to-cart">
      @csrf
      <button type="submit" class="add-btn"><i class="fa-solid fa-cart-shopping"></i> Add to Cart</button>
    </form>
  @else
    <button type="button" class="add-btn add-btn--disabled" disabled><i class="fa-solid fa-ban"></i> Sold Out</button>
  @endif
</article>
