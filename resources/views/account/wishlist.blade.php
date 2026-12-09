@extends('layouts.app')

@section('title', 'My Wishlist')

@section('content')
  @include('partials.page-hero', ['title' => 'My Wishlist', 'crumbs' => ['Account' => route('account.index'), 'Wishlist' => null]])
  <section class="container account">
    @include('account._nav')
    <div class="account__main">
      @if ($books->isNotEmpty())
        <div class="book-grid book-grid--3">
          @foreach ($books as $book)
            <div class="wish-item">
              @include('partials.book-card', ['book' => $book])
              <form method="POST" action="{{ route('account.wishlist.toggle', $book->id) }}">
                @csrf
                <button type="submit" class="btn btn--text btn--sm"><i class="fa-solid fa-xmark"></i> Remove</button>
              </form>
            </div>
          @endforeach
        </div>
      @else
        <div class="card empty empty--sm">
          <i class="fa-regular fa-heart"></i>
          <h3>Your wishlist is empty</h3>
          <p>Tap “Save to Wishlist” on any book to keep it here for later.</p>
          <div class="empty__actions"><a href="{{ route('shop.index') }}" class="btn btn--teal">Browse Books</a></div>
        </div>
      @endif
    </div>
  </section>
@endsection
