@extends('layouts.app')

@section('title', 'Your Cart')

@section('content')
  @include('partials.page-hero', ['title' => 'Shopping Cart', 'crumbs' => ['Cart' => null]])

  <section class="container cart-page">
    @if ($lines->isEmpty())
      <div class="empty">
        <i class="fa-solid fa-bag-shopping"></i>
        <h3>Your cart is empty</h3>
        <p>Looks like you haven't added any books yet. Let's find your next great read!</p>
        <div class="empty__actions"><a href="{{ route('shop.index') }}" class="btn btn--teal">Start Shopping <i class="fa-solid fa-arrow-right"></i></a></div>
      </div>
    @else
      <div class="cart-layout">
        <div class="cart-items">
          @foreach ($lines as $line)
            <article class="cart-item">
              <a href="{{ route('shop.show', $line->book) }}" class="cart-item__cover">@include('partials.cover', ['book' => $line->book, 'class' => 'cover--sm'])</a>
              <div class="cart-item__info">
                <h3><a href="{{ route('shop.show', $line->book) }}">{{ $line->book->title }}</a></h3>
                @if ($line->book->author)<p class="muted">{{ $line->book->author }}</p>@endif
                <span class="cond cond--{{ $line->book->condition }} cond--inline">{{ $line->book->conditionLabel() }}</span>
                <p class="cart-item__unit">{{ lkr($line->book->currentPrice()) }} each @if ($line->book->isOnSale())<span class="sale-tag">Sale</span>@endif</p>
              </div>
              <form method="POST" action="{{ route('cart.update', $line->book->id) }}" class="cart-item__qty">
                @csrf @method('PATCH')
                <div class="qty qty--sm" data-qty data-autosubmit>
                  <button type="button" data-step="-1" aria-label="Decrease quantity">−</button>
                  <input type="number" name="qty" value="{{ $line->qty }}" min="1" max="{{ min($line->book->stock, \App\Services\Cart::MAX_QTY) }}" aria-label="Quantity">
                  <button type="button" data-step="1" aria-label="Increase quantity">+</button>
                </div>
                <noscript><button type="submit" class="btn btn--outline btn--sm">Update</button></noscript>
              </form>
              <strong class="cart-item__total">{{ lkr($line->total) }}</strong>
              <form method="POST" action="{{ route('cart.remove', $line->book->id) }}" class="cart-item__remove">
                @csrf @method('DELETE')
                <button type="submit" aria-label="Remove {{ $line->book->title }}"><i class="fa-solid fa-trash-can"></i></button>
              </form>
            </article>
          @endforeach

          <div class="cart-actions">
            <a href="{{ route('shop.index') }}" class="btn btn--outline"><i class="fa-solid fa-arrow-left"></i> Continue Shopping</a>
            <form method="POST" action="{{ route('cart.clear') }}" data-confirm="Remove all books from your cart?">
              @csrf @method('DELETE')
              <button type="submit" class="btn btn--text"><i class="fa-solid fa-trash"></i> Clear Cart</button>
            </form>
          </div>
        </div>

        <aside class="summary">
          <h3>Order Summary</h3>
          @include('checkout._totals', ['totals' => $totals])
          @php $threshold = (int) setting('free_shipping_threshold'); @endphp
          @if ($threshold > 0 && $totals['shipping'] > 0)
            @php $remaining = $threshold - $totals['subtotal']; @endphp
            <div class="free-ship">
              <p><i class="fa-solid fa-truck-fast"></i> Add <strong>{{ lkr($remaining) }}</strong> more for <strong>FREE delivery</strong></p>
              <div class="free-ship__bar"><span style="width: {{ min(100, round($totals['subtotal'] / $threshold * 100)) }}%"></span></div>
            </div>
          @elseif ($threshold > 0)
            <div class="free-ship free-ship--ok"><p><i class="fa-solid fa-circle-check"></i> You qualify for <strong>FREE delivery</strong></p></div>
          @endif
          <a href="{{ route('checkout.index') }}" class="btn btn--gold btn--block">Proceed to Checkout <i class="fa-solid fa-arrow-right"></i></a>
          @php
            $waText = "Hello, I would like to order:\n" . $lines->map(fn ($l) => '- ' . $l->book->title . ' x' . $l->qty . ' (' . lkr($l->total) . ')')->implode("\n") . "\nTotal: " . lkr($totals['total']);
          @endphp
          <a href="{{ whatsapp_link($waText) }}" target="_blank" rel="noopener" class="btn btn--whatsapp btn--block"><i class="fa-brands fa-whatsapp"></i> Order via WhatsApp</a>
          <p class="summary__note"><i class="fa-solid fa-lock"></i> Cash on delivery &amp; bank transfer accepted</p>
        </aside>
      </div>
    @endif
  </section>
@endsection
