@extends('layouts.app')

@section('content')
  {{-- ===== HERO ===== --}}
  <section class="hero">
    <div class="hero__bg" style="--hero-img:url('{{ asset('images/hero-colombo-bookshop.jpg') }}')"></div>

    <button type="button" class="hero__arrow hero__arrow--prev" id="prevSlide" aria-label="Previous slide"><i class="fa-solid fa-chevron-left"></i></button>
    <button type="button" class="hero__arrow hero__arrow--next" id="nextSlide" aria-label="Next slide"><i class="fa-solid fa-chevron-right"></i></button>

    <div class="container hero__inner">
      <div class="hero__slides">
        <div class="slide active">
          <p class="eyebrow">WELCOME TO DEEN THE BOOKMAN · SINCE 1983</p>
          <h1>Handpicked Books<br>from <span>Around the World</span></h1>
          <p class="lead">{{ setting('tagline_sub') }} — from Colombo's bookseller of over four decades, delivered islandwide.</p>
          <div class="hero__ctas">
            <a href="{{ route('shop.index') }}" class="btn btn--gold">Shop Now <i class="fa-solid fa-arrow-right"></i></a>
            <a href="{{ whatsapp_link('Hello, I am looking for a book:') }}" class="btn btn--ghost" target="_blank" rel="noopener"><i class="fa-brands fa-whatsapp"></i> Ask for a Book</a>
          </div>
        </div>
        <div class="slide">
          <p class="eyebrow">PRE-LOVED · CHECKED PAGE BY PAGE</p>
          <h1>Quality Used Books<br>at <span>Honest Prices</span></h1>
          <p class="lead">Give great books a second home. Every used copy is graded and inspected before it is listed.</p>
          <div class="hero__ctas">
            <a href="{{ route('shop.index', ['condition' => 'used']) }}" class="btn btn--gold">Browse Used Books <i class="fa-solid fa-arrow-right"></i></a>
          </div>
        </div>
        <div class="slide">
          <p class="eyebrow">RARE · OUT-OF-PRINT · COLLECTABLE</p>
          <h1>Hard-to-Find Books,<br><span>Found for You</span></h1>
          <p class="lead">Four decades of collecting means we often have the book you've been searching for — and if not, we'll hunt it down.</p>
          <div class="hero__ctas">
            <a href="{{ route('shop.category', 'rare-out-of-print') }}" class="btn btn--gold">Rare &amp; Out-of-Print <i class="fa-solid fa-arrow-right"></i></a>
            <a href="{{ whatsapp_link('Hello, I am looking for a rare / out-of-print book:') }}" class="btn btn--ghost" target="_blank" rel="noopener"><i class="fa-brands fa-whatsapp"></i> Request a Title</a>
          </div>
        </div>
        <div class="slide">
          <p class="eyebrow">NEW FINDS EVERY WEEK</p>
          <h1>Bargain Books<br>for <span>Every Reader</span></h1>
          <p class="lead">Overstock, remainders and special finds — build your library for less.</p>
          <div class="hero__ctas">
            <a href="{{ route('shop.index', ['condition' => 'bargain']) }}" class="btn btn--gold">Grab Bargains <i class="fa-solid fa-arrow-right"></i></a>
          </div>
        </div>
      </div>
    </div>

    <div class="hero__dots" id="dots"></div>
    <svg class="hero__wave" viewBox="0 0 1440 120" preserveAspectRatio="none" aria-hidden="true"><path d="M0,60 C360,140 720,0 1440,70 L1440,120 L0,120 Z"/></svg>
  </section>

  {{-- ===== CATEGORIES ===== --}}
  @if ($categories->isNotEmpty())
  <section class="categories container" id="categories">
    @foreach ($categories as $c)
      <a href="{{ route('shop.category', $c) }}" class="cat">
        <i class="{{ $c->icon }}"></i>
        <span>{{ $c->name }}</span>
        <small>{{ $c->books_count }} {{ \Illuminate\Support\Str::plural('title', $c->books_count) }}</small>
        <i class="fa-solid fa-chevron-right arrow"></i>
      </a>
    @endforeach
  </section>
  @endif

  {{-- ===== FEATURES ===== --}}
  <section class="features">
    <div class="container features__inner">
      <div class="feature"><i class="fa-solid fa-gem"></i><div><strong>Rare &amp; Out-of-Print</strong><span>Hard-to-find titles</span></div></div>
      <div class="feature"><i class="fa-solid fa-tags"></i><div><strong>Affordable Reading</strong><span>Secondhand, new &amp; imported</span></div></div>
      <div class="feature"><i class="fa-solid fa-truck-fast"></i><div><strong>Islandwide Delivery</strong><span>Free over {{ lkr(setting('free_shipping_threshold')) }}</span></div></div>
      <div class="feature"><i class="fa-brands fa-whatsapp"></i><div><strong>Order on WhatsApp</strong><span>{{ setting('phone') }}</span></div></div>
    </div>
  </section>

  {{-- ===== BEST SELLERS ===== --}}
  @if ($bestsellers->isNotEmpty())
  <section class="bestsellers container" id="bestsellers">
    <div class="bestsellers__intro">
      <span class="bar"></span>
      <h2>Best Selling Books</h2>
      <p>Reader favourites, in one place.</p>
      <a href="{{ route('shop.index', ['bestseller' => 1]) }}" class="btn btn--teal">View All <i class="fa-solid fa-arrow-right"></i></a>
    </div>
    @include('partials.book-row', ['books' => $bestsellers])
  </section>
  @endif

  {{-- ===== SHOP BY CONDITION ===== --}}
  <section class="collections container">
    <div class="section-head reveal">
      <p class="kicker">SHOP YOUR WAY</p>
      <h2>New, Used &amp; Bargain</h2>
      <p>Three ways to find your next favourite read — every copy handpicked by us.</p>
    </div>
    <img src="{{ asset('images/book-collections.jpg') }}" alt="New, used and bargain books on a teak table" loading="lazy" width="1536" height="1024" style="width:100%;height:auto;max-height:380px;object-fit:cover;border-radius:16px;margin-bottom:24px">
<div class="collections__grid">
      <a href="{{ route('shop.index', ['condition' => 'new']) }}" class="collection collection--teal reveal">
        <span class="collection__tag">Fresh Stock</span>
        <i class="fa-solid fa-book"></i>
        <h3>Brand New Books</h3>
        <p>Latest releases and timeless titles, straight from publishers and trusted distributors.</p>
        <span class="collection__link">Shop New <i class="fa-solid fa-arrow-right"></i></span>
      </a>
      <a href="{{ route('shop.index', ['condition' => 'used']) }}" class="collection collection--gold reveal">
        <span class="collection__tag">Checked &amp; Graded</span>
        <i class="fa-solid fa-book-bookmark"></i>
        <h3>Quality Used Books</h3>
        <p>Pre-loved copies inspected page by page, with an honest condition note on every listing.</p>
        <span class="collection__link">Shop Used <i class="fa-solid fa-arrow-right"></i></span>
      </a>
      <a href="{{ route('shop.index', ['condition' => 'bargain']) }}" class="collection collection--cream reveal">
        <span class="collection__tag">Best Value</span>
        <i class="fa-solid fa-tags"></i>
        <h3>Bargain Corner</h3>
        <p>Overstock and special finds at prices that let you take home one more book.</p>
        <span class="collection__link">Shop Bargains <i class="fa-solid fa-arrow-right"></i></span>
      </a>
    </div>
  </section>

  {{-- ===== STATS ===== --}}
  <section class="stats">
    <div class="container stats__inner">
      <div class="stat reveal"><i class="fa-solid fa-landmark"></i><strong><span class="count" data-to="{{ max(1, now()->year - 1983) }}">0</span>+</strong><span>Years of Trust</span></div>
      <div class="stat reveal"><i class="fa-solid fa-book"></i><strong><span class="count" data-to="{{ $bookCount }}">0</span></strong><span>Titles Online</span></div>
      <div class="stat reveal"><i class="fa-solid fa-gem"></i><strong>Rare</strong><span>&amp; Out-of-Print Finds</span></div>
      <div class="stat reveal"><i class="fa-solid fa-map-location-dot"></i><strong><span class="count" data-to="25">0</span></strong><span>Districts Delivered</span></div>
    </div>
  </section>

  {{-- ===== NEW ARRIVALS ===== --}}
  @if ($newArrivals->isNotEmpty())
  <section class="shelf container">
    <div class="shelf__head">
      <div><p class="kicker">JUST IN</p><h2>New Arrivals</h2></div>
      <a href="{{ route('shop.index') }}" class="link-arrow">View all <i class="fa-solid fa-arrow-right"></i></a>
    </div>
    @include('partials.book-row', ['books' => $newArrivals])
  </section>
  @endif

  @if ($usedBooks->isNotEmpty())
  <section class="shelf container">
    <div class="shelf__head">
      <div><p class="kicker">PRE-LOVED</p><h2>Used Book Finds</h2></div>
      <a href="{{ route('shop.index', ['condition' => 'used']) }}" class="link-arrow">View all <i class="fa-solid fa-arrow-right"></i></a>
    </div>
    @include('partials.book-row', ['books' => $usedBooks])
  </section>
  @endif

  @if ($bargains->isNotEmpty())
  <section class="shelf container">
    <div class="shelf__head">
      <div><p class="kicker">SAVE MORE</p><h2>Bargain Corner</h2></div>
      <a href="{{ route('shop.index', ['condition' => 'bargain']) }}" class="link-arrow">View all <i class="fa-solid fa-arrow-right"></i></a>
    </div>
    @include('partials.book-row', ['books' => $bargains])
  </section>
  @endif

  {{-- ===== OUR LEGACY ===== --}}
  <section class="legacy container" id="about">
    <div class="legacy__media reveal">
      <div class="legacy__frame">
        <img src="{{ asset('images/bookshop-story.jpg') }}" alt="Vintage books in a Sri Lankan inspired reading room" loading="lazy">
      </div>
      <div class="legacy__badge">
        <strong>40+</strong>
        <span>Years of books<br>in Colombo</span>
      </div>
    </div>
    <div class="legacy__content reveal">
      <span class="bar"></span>
      <p class="kicker">OUR STORY</p>
      <h2>A Legacy of Books, <span>Built on Trust</span></h2>
      <p>{{ setting('about_text') }}</p>
      <ul class="legacy__points">
        <li><i class="fa-solid fa-gem"></i><div><strong>Rare &amp; Out-of-Print Specialists</strong><span>A lifetime of collecting hard-to-find titles</span></div></li>
        <li><i class="fa-solid fa-magnifying-glass-plus"></i><div><strong>Honest Condition Grading</strong><span>Know exactly what you are getting with secondhand books</span></div></li>
        <li><i class="fa-solid fa-children"></i><div><strong>Children's Books Galore</strong><span>Affordable reading for young readers</span></div></li>
      </ul>
      <a href="{{ route('pages.about') }}" class="btn btn--teal">Read Our Story <i class="fa-solid fa-arrow-right"></i></a>
    </div>
  </section>

  {{-- ===== POP-UP SALES ===== --}}
  <section class="container">
    <div class="popup-sale reveal">
      <i class="fa-solid fa-store popup-sale__icon"></i>
      <div class="popup-sale__text">
        <p class="kicker">POP-UP BOOK SALES</p>
        <h2>Meet Us at Our Next Pop-Up Sale</h2>
        @if (setting('popup_sale'))
          <p class="popup-sale__when"><i class="fa-regular fa-calendar"></i> {{ setting('popup_sale') }}</p>
        @else
          <p>Our pop-up book sales around Colombo are packed with bargains, children's books and rare finds. Message us on WhatsApp to hear about the next one.</p>
        @endif
      </div>
      <a href="{{ whatsapp_link('Hello, please let me know about your next pop-up book sale.') }}" target="_blank" rel="noopener" class="btn btn--gold"><i class="fa-brands fa-whatsapp"></i> Keep Me Posted</a>
    </div>
  </section>

  {{-- ===== HOW IT WORKS ===== --}}
  <section class="steps">
    <div class="container">
      <div class="section-head section-head--light reveal">
        <p class="kicker">SIMPLE &amp; SAFE</p>
        <h2>How Ordering Works</h2>
        <p>From our shelves to your doorstep in four easy steps.</p>
      </div>
      <div class="steps__grid">
        <div class="step reveal"><span class="step__num">01</span><i class="fa-solid fa-magnifying-glass"></i><h4>Browse &amp; Choose</h4><p>Search by title, author, category or condition.</p></div>
        <div class="step reveal"><span class="step__num">02</span><i class="fa-solid fa-cart-plus"></i><h4>Place Your Order</h4><p>Checkout in minutes, or simply order through WhatsApp.</p></div>
        <div class="step reveal"><span class="step__num">03</span><i class="fa-solid fa-box-open"></i><h4>Carefully Packed</h4><p>Every book is checked and packed securely.</p></div>
        <div class="step reveal"><span class="step__num">04</span><i class="fa-solid fa-house-circle-check"></i><h4>Delivered to You</h4><p>Islandwide delivery — cash on delivery or bank transfer.</p></div>
      </div>
    </div>
  </section>

  {{-- ===== TESTIMONIALS ===== --}}
  @if ($testimonials->isNotEmpty())
  <section class="testimonials container">
    <div class="section-head reveal">
      <p class="kicker">WHAT READERS SAY</p>
      <h2>Loved by Readers Across Sri Lanka</h2>
    </div>
    <div class="testi" data-carousel>
      <div class="testi__track carousel__track">
        @foreach ($testimonials as $t)
          <figure class="testi__card">
            <i class="fa-solid fa-quote-left testi__quote"></i>
            <div class="stars" aria-label="{{ $t->rating }} out of 5 stars">
              @for ($i = 1; $i <= 5; $i++)<i class="{{ $i <= $t->rating ? 'fa-solid' : 'fa-regular' }} fa-star"></i>@endfor
            </div>
            <blockquote>{{ $t->message }}</blockquote>
            <figcaption><span class="avatar">{{ mb_strtoupper(mb_substr($t->name, 0, 1)) }}</span><div><strong>{{ $t->name }}</strong>@if ($t->location)<span>{{ $t->location }}</span>@endif</div></figcaption>
          </figure>
        @endforeach
      </div>
      <div class="carousel__nav carousel__nav--center">
        <button type="button" data-dir="-1" aria-label="Previous reviews"><i class="fa-solid fa-chevron-left"></i></button>
        <button type="button" data-dir="1" aria-label="Next reviews"><i class="fa-solid fa-chevron-right"></i></button>
      </div>
    </div>
  </section>
  @endif

  {{-- ===== BLOG ===== --}}
  @if ($posts->isNotEmpty())
  <section class="container home-blog">
    <div class="shelf__head">
      <div><p class="kicker">FROM THE BLOG</p><h2>Reading Notes</h2></div>
      <a href="{{ route('blog.index') }}" class="link-arrow">All articles <i class="fa-solid fa-arrow-right"></i></a>
    </div>
    <div class="post-grid post-grid--4">
      @foreach ($posts as $post)
        @include('blog._card', ['post' => $post])
      @endforeach
    </div>
  </section>
  @endif

  {{-- ===== CTA ===== --}}
  <section class="container">
    <div class="cta reveal">
      <div class="cta__book" aria-hidden="true">
        <div class="open-book"><span></span><span></span></div>
        <div class="sparkles"></div>
      </div>
      <div class="cta__text">
        <h2>Can't Find a Book?</h2>
        <p>Out of print or hard to find? Tell us the title — after four decades in the trade, we know where to look.</p>
      </div>
      <ul class="cta__list">
        <li><i class="fa-solid fa-circle-check"></i> Rare &amp; out-of-print searches</li>
        <li><i class="fa-solid fa-circle-check"></i> Secondhand, new &amp; imported</li>
        <li><i class="fa-solid fa-circle-check"></i> Islandwide delivery</li>
      </ul>
      <a href="{{ whatsapp_link('Hello, can you find this book for me? Title: ') }}" target="_blank" rel="noopener" class="btn btn--gold btn--lg"><i class="fa-brands fa-whatsapp"></i> Request a Book</a>
    </div>
  </section>

  {{-- ===== FAQ ===== --}}
  <section class="faq container" id="faq">
    <div class="faq__intro reveal">
      <p class="kicker">GOT QUESTIONS?</p>
      <h2>Frequently Asked Questions</h2>
      <p>Can't find your answer? Our team is happy to help — just call or message us on WhatsApp.</p>
      <div class="faq__contact">
        <a href="{{ tel_link() }}"><i class="fa-solid fa-phone"></i> {{ setting('phone') }}</a>
        <a href="{{ whatsapp_link() }}" target="_blank" rel="noopener"><i class="fa-brands fa-whatsapp"></i> Chat on WhatsApp</a>
      </div>
    </div>
    <div class="faq__list reveal">
      @include('pages._faq-items', ['limit' => 5])
      <a href="{{ route('pages.faq') }}" class="link-arrow">See all questions <i class="fa-solid fa-arrow-right"></i></a>
    </div>
  </section>
@endsection
