@extends('layouts.app')

@section('title', 'About Us')

@section('content')
  @include('partials.page-hero', ['title' => 'About Deen The Bookman', 'subtitle' => 'Colombo\'s bookseller & collector for over four decades', 'crumbs' => ['About Us' => null]])

  <section class="legacy container">
    <div class="legacy__media reveal">
      <div class="legacy__frame">
        <img src="{{ asset('images/bookshop-story.jpg') }}" alt="Vintage books in a Sri Lankan inspired reading room">
      </div>
      <div class="legacy__badge"><strong>40+</strong><span>Years of books<br>in Colombo</span></div>
    </div>
    <div class="legacy__content reveal">
      <span class="bar"></span>
      <p class="kicker">OUR STORY</p>
      <h2>A Legacy of Books, <span>Built on Trust</span></h2>
      @foreach (preg_split("/\R{2,}/", trim(setting('about_text'))) as $para)
        <p>{!! nl2br(e($para)) !!}</p>
      @endforeach
      <p>Today you can shop our collection online, order on WhatsApp, catch us at a pop-up sale, or ask us to find a title you've been searching for for years.</p>
    </div>
  </section>

  <section class="stats">
    <div class="container stats__inner">
      <div class="stat"><i class="fa-solid fa-landmark"></i><strong><span class="count" data-to="{{ max(1, now()->year - 1983) }}">0</span>+</strong><span>Years of Trust</span></div>
      <div class="stat"><i class="fa-solid fa-book"></i><strong><span class="count" data-to="{{ $bookCount }}">0</span></strong><span>Titles Online</span></div>
      <div class="stat"><i class="fa-solid fa-gem"></i><strong>Rare</strong><span>&amp; Out-of-Print Finds</span></div>
      <div class="stat"><i class="fa-solid fa-map-location-dot"></i><strong><span class="count" data-to="25">0</span></strong><span>Districts Delivered</span></div>
    </div>
  </section>

  <section class="container values">
    <div class="section-head reveal">
      <p class="kicker">WHAT WE STAND FOR</p>
      <h2>Why Readers Choose Us</h2>
    </div>
    <div class="values__grid">
      <div class="value-card reveal"><i class="fa-solid fa-gem"></i><h3>Hard-to-Find Titles</h3><p>Rare, out-of-print and imported books from a collection built over four decades.</p></div>
      <div class="value-card reveal"><i class="fa-solid fa-scale-balanced"></i><h3>Honest Grading</h3><p>Every used book gets a clear condition note, so you know exactly what you're buying.</p></div>
      <div class="value-card reveal"><i class="fa-solid fa-tags"></i><h3>Fair Prices</h3><p>Secondhand and bargain books at honest prices — reading should be affordable for everyone.</p></div>
      <div class="value-card reveal"><i class="fa-solid fa-children"></i><h3>Young Readers</h3><p>A big, affordable children's collection — from picture books to first chapter books.</p></div>
    </div>
  </section>

  <section class="container">
    <div class="cta">
      <div class="cta__book" aria-hidden="true"><div class="open-book"><span></span><span></span></div><div class="sparkles"></div></div>
      <div class="cta__text"><h2>Visit or Message Us</h2><p>{{ setting('phone') }}@if (setting('phone2')) · {{ setting('phone2') }}@endif · {{ setting('email') }}<br>{{ setting('address') }}</p></div>
      <ul class="cta__list">
        <li><i class="fa-solid fa-circle-check"></i> Secondhand, rare &amp; imported</li>
        <li><i class="fa-solid fa-circle-check"></i> Book requests welcome</li>
        <li><i class="fa-solid fa-circle-check"></i> Islandwide delivery</li>
      </ul>
      <a href="{{ route('shop.index') }}" class="btn btn--gold btn--lg">Start Shopping <i class="fa-solid fa-arrow-right"></i></a>
    </div>
  </section>
@endsection
