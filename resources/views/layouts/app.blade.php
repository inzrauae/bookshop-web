<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="theme-color" content="#114750">
  <script>document.documentElement.className += " js";</script>
  @php
    $siteName = setting('site_name');
    $pageTitle = trim($__env->yieldContent('title'));
    $fullTitle = $pageTitle ? $pageTitle . ' | ' . $siteName : $siteName . ' — ' . setting('tagline');
    $metaDesc = trim($__env->yieldContent('meta_description')) ?: setting('meta_description');
    $ogImage = trim($__env->yieldContent('og_image')) ?: asset('images/hero-colombo-bookshop.jpg');
  @endphp
  <title>{{ $fullTitle }}</title>
  <meta name="description" content="{{ \Illuminate\Support\Str::limit(strip_tags($metaDesc), 300) }}">
  <link rel="canonical" href="{{ url()->current() }}">
  <meta property="og:type" content="website">
  <meta property="og:site_name" content="{{ $siteName }}">
  <meta property="og:title" content="{{ $fullTitle }}">
  <meta property="og:description" content="{{ \Illuminate\Support\Str::limit(strip_tags($metaDesc), 300) }}">
  <meta property="og:url" content="{{ url()->current() }}">
  <meta property="og:image" content="{{ $ogImage }}">
  <meta name="twitter:card" content="summary_large_image">
  @stack('meta')
  <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
  <link rel="apple-touch-icon" href="{{ asset('images/icon-192.png') }}">
  <link rel="manifest" href="{{ asset('manifest.json') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600;700&family=Playfair+Display:ital,wght@0,600;0,700;0,800;1,700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" referrerpolicy="no-referrer">
  <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ @filemtime(public_path('css/app.css')) }}">
</head>
<body class="@yield('body_class')">

  {{-- ===== TOP BAR ===== --}}
  <div class="topbar">
    <div class="container topbar__inner">
      <div class="topbar__info">
        @if (setting('announcement'))
          <span><i class="fa-solid fa-truck-fast"></i> {{ setting('announcement') }}</span>
          <span class="sep">|</span>
        @endif
        <a href="{{ tel_link() }}"><i class="fa-solid fa-phone"></i> {{ setting('phone') }}</a>
        <span class="sep">|</span>
        <a href="mailto:{{ setting('email') }}"><i class="fa-solid fa-envelope"></i> {{ setting('email') }}</a>
      </div>
      <div class="topbar__account">
        <a href="{{ route('track') }}"><i class="fa-solid fa-location-crosshairs"></i>Track Order</a><span class="sep">|</span>
        @auth
          @if (auth()->user()->is_admin)
            <a href="{{ route('admin.dashboard') }}">Admin</a><span class="sep">|</span>
          @endif
          <a href="{{ route('account.index') }}"><i class="fa-solid fa-user"></i>{{ \Illuminate\Support\Str::limit(auth()->user()->name, 18) }}</a>
          <span class="sep">|</span>
          <form method="POST" action="{{ route('logout') }}" class="inline-form">@csrf<button type="submit">Logout</button></form>
        @else
          <a href="{{ route('login') }}">Login</a><span class="sep">|</span><a href="{{ route('register') }}">Register</a>
        @endauth
        <a href="{{ route('cart.index') }}" class="cart" aria-label="Cart">
          <i class="fa-solid fa-cart-shopping"></i>
          <span class="cart__count" data-cart-count>{{ $cartCount }}</span>
        </a>
      </div>
    </div>
  </div>

  {{-- ===== HEADER ===== --}}
  <header class="header" id="header">
    <div class="container header__inner">
      <a href="{{ route('home') }}" class="logo" aria-label="{{ $siteName }} home">
        <img class="logo__emblem" src="{{ asset('images/logo-emblem.png') }}" alt="{{ $siteName }} emblem" width="84" height="84">
        <div class="logo__text">
          <span class="logo__deen">DEEN</span>
          <span class="logo__divider"><i></i></span>
          <span class="logo__name">THE BOOKMAN</span>
          <span class="logo__tag">A LEGACY OF BOOKS</span>
        </div>
      </a>

      <nav class="nav" id="nav" aria-label="Main navigation">
        <div class="drawer__head">
          <img src="{{ asset('images/logo-emblem.png') }}" alt="">
          <div><strong>{{ $siteName }}</strong><span>A Legacy of Books &middot; Since 1983</span></div>
          <button type="button" class="drawer__close" id="drawerClose" aria-label="Close menu"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <a href="{{ route('home') }}" class="nav__link {{ request()->routeIs('home') ? 'active' : '' }}"><i class="fa-solid fa-house nav__icon"></i>Home</a>
        <div class="nav__item">
          <a href="{{ route('shop.index') }}" class="nav__link {{ request()->routeIs('shop.index', 'shop.show') ? 'active' : '' }}"><i class="fa-solid fa-book nav__icon"></i>Books <i class="fa-solid fa-chevron-down"></i></a>
          <div class="dropdown">
            <a href="{{ route('shop.index') }}">All Books</a>
            <a href="{{ route('shop.index', ['condition' => 'new']) }}">Brand New</a>
            <a href="{{ route('shop.index', ['condition' => 'used']) }}">Used Books</a>
            <a href="{{ route('shop.index', ['condition' => 'bargain']) }}">Bargain Books</a>
            <a href="{{ route('shop.index', ['bestseller' => 1]) }}">Best Sellers</a>
            <a href="{{ route('shop.index', ['featured' => 1]) }}">Featured</a>
          </div>
        </div>
        @if ($navCategories->isNotEmpty())
        <div class="nav__item">
          <a href="{{ route('shop.index') }}" class="nav__link {{ request()->routeIs('shop.category') ? 'active' : '' }}"><i class="fa-solid fa-layer-group nav__icon"></i>Categories <i class="fa-solid fa-chevron-down"></i></a>
          <div class="dropdown">
            @foreach ($navCategories as $c)
              <a href="{{ route('shop.category', $c) }}">{{ $c->name }}</a>
            @endforeach
          </div>
        </div>
        @endif
        <a href="{{ route('pages.about') }}" class="nav__link {{ request()->routeIs('pages.about') ? 'active' : '' }}"><i class="fa-solid fa-circle-info nav__icon"></i>About Us</a>
        <a href="{{ route('blog.index') }}" class="nav__link {{ request()->routeIs('blog.*') ? 'active' : '' }}"><i class="fa-solid fa-newspaper nav__icon"></i>Blog</a>
        <a href="{{ route('pages.contact') }}" class="nav__link {{ request()->routeIs('pages.contact') ? 'active' : '' }}"><i class="fa-solid fa-headset nav__icon"></i>Contact Us</a>
        <a href="{{ route('track') }}" class="nav__link nav__mobile-only"><i class="fa-solid fa-location-crosshairs nav__icon"></i>Track Order</a>
        <div class="drawer__foot">
          @auth
            <div class="drawer__auth">
              <a href="{{ route('account.index') }}" class="btn btn--teal">My Account</a>
              <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="btn btn--outline w-100">Logout</button></form>
            </div>
          @else
            <div class="drawer__auth"><a href="{{ route('login') }}" class="btn btn--teal">Login</a><a href="{{ route('register') }}" class="btn btn--outline">Register</a></div>
          @endauth
          <a href="{{ tel_link() }}"><i class="fa-solid fa-phone"></i> {{ setting('phone') }}</a>
          @if (setting('phone2'))<a href="{{ tel_link(setting('phone2')) }}"><i class="fa-solid fa-phone"></i> {{ setting('phone2') }}</a>@endif
          <a href="{{ whatsapp_link() }}" target="_blank" rel="noopener"><i class="fa-brands fa-whatsapp"></i> Chat on WhatsApp</a>
          @if (setting('announcement'))<p><i class="fa-solid fa-truck-fast"></i> {{ setting('announcement') }}</p>@endif
        </div>
      </nav>

      <form class="search" id="searchForm" action="{{ route('shop.index') }}" method="GET" role="search" autocomplete="off">
        <input type="search" name="q" placeholder="Search title, author or ISBN..." id="searchInput" value="{{ request()->routeIs('shop.*') ? request('q') : '' }}" enterkeyhint="search" aria-label="Search books" maxlength="100">
        <button type="submit" aria-label="Search"><i class="fa-solid fa-magnifying-glass"></i></button>
        <div class="suggest" id="suggest" data-url="{{ route('shop.suggest') }}" hidden></div>
      </form>

      <div class="header__actions">
        <button type="button" class="icon-btn" id="searchToggle" aria-label="Search"><i class="fa-solid fa-magnifying-glass"></i></button>
        <a href="{{ route('cart.index') }}" class="icon-btn" aria-label="Cart"><i class="fa-solid fa-bag-shopping"></i><span class="badge {{ $cartCount ? 'has-items' : '' }}" data-cart-count>{{ $cartCount }}</span></a>
      </div>

      <button type="button" class="burger" id="burger" aria-label="Menu" aria-controls="nav"><span></span><span></span><span></span></button>
    </div>
    <div class="drawer-overlay" id="overlay"></div>
  </header>

  @if (session('success') || session('error') || $errors->any())
    <div class="container flash-wrap">
      @if (session('success'))
        <div class="alert alert--success" role="status"><i class="fa-solid fa-circle-check"></i><span>{{ session('success') }}</span><button type="button" class="alert__close" aria-label="Dismiss">&times;</button></div>
      @endif
      @if (session('error'))
        <div class="alert alert--error" role="alert"><i class="fa-solid fa-circle-exclamation"></i><span>{{ session('error') }}</span><button type="button" class="alert__close" aria-label="Dismiss">&times;</button></div>
      @endif
      @if ($errors->any() && ! $__env->hasSection('inline_errors'))
        <div class="alert alert--error" role="alert"><i class="fa-solid fa-circle-exclamation"></i><span>Please check the form: {{ $errors->first() }}</span><button type="button" class="alert__close" aria-label="Dismiss">&times;</button></div>
      @endif
    </div>
  @endif

  <main id="main">
    @yield('content')
  </main>

  {{-- ===== GUARANTEES ===== --}}
  <section class="assurance">
    <div class="container assurance__inner">
      <div class="assure"><i class="fa-solid fa-magnifying-glass-plus"></i><div><strong>Checked Copies</strong><span>Every used book inspected</span></div></div>
      <div class="assure"><i class="fa-solid fa-rotate-left"></i><div><strong>Easy Replacement</strong><span>7-day damage guarantee</span></div></div>
      <div class="assure"><i class="fa-solid fa-truck-fast"></i><div><strong>Islandwide Delivery</strong><span>All 25 districts</span></div></div>
      <div class="assure"><i class="fa-solid fa-hand-holding-dollar"></i><div><strong>Cash on Delivery</strong><span>Pay when you receive</span></div></div>
    </div>
  </section>

  {{-- ===== FOOTER ===== --}}
  <footer class="footer">
    <div class="container footer__inner">
      <div>
        <a href="{{ route('home') }}" class="logo logo--light">
          <img class="logo__emblem" src="{{ asset('images/logo-emblem.png') }}" alt="{{ $siteName }} emblem" loading="lazy" width="70" height="70">
          <div class="logo__text"><span class="logo__deen">DEEN</span><span class="logo__divider"><i></i></span><span class="logo__name">THE BOOKMAN</span><span class="logo__tag">A LEGACY OF BOOKS</span></div>
        </a>
        <p>Colombo's bookseller and collector since 1983 — secondhand, rare, out-of-print and imported books, delivered across Sri Lanka.</p>
        <div class="socials">
          @if (setting('facebook'))<a href="{{ setting('facebook') }}" target="_blank" rel="noopener" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>@endif
          @if (setting('instagram'))<a href="{{ setting('instagram') }}" target="_blank" rel="noopener" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>@endif
          @if (setting('tiktok'))<a href="{{ setting('tiktok') }}" target="_blank" rel="noopener" aria-label="TikTok"><i class="fa-brands fa-tiktok"></i></a>@endif
          @if (setting('youtube'))<a href="{{ setting('youtube') }}" target="_blank" rel="noopener" aria-label="YouTube"><i class="fa-brands fa-youtube"></i></a>@endif
          <a href="{{ whatsapp_link() }}" target="_blank" rel="noopener" aria-label="WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>
        </div>
      </div>
      <div>
        <h4>Quick Links</h4>
        <a href="{{ route('shop.index') }}">All Books</a>
        <a href="{{ route('pages.about') }}">About Us</a>
        <a href="{{ route('blog.index') }}">Blog</a>
        <a href="{{ route('pages.contact') }}">Contact Us</a>
        <a href="{{ route('pages.faq') }}">FAQ</a>
        <a href="{{ route('track') }}">Track Your Order</a>
        <a href="{{ route('pages.shipping') }}">Shipping &amp; Returns</a>
        <a href="{{ route('pages.privacy') }}">Privacy Policy</a>
        <a href="{{ route('pages.terms') }}">Terms &amp; Conditions</a>
      </div>
      <div>
        <h4>Shop</h4>
        <a href="{{ route('shop.index', ['condition' => 'new']) }}">Brand New Books</a>
        <a href="{{ route('shop.index', ['condition' => 'used']) }}">Used Books</a>
        <a href="{{ route('shop.index', ['condition' => 'bargain']) }}">Bargain Books</a>
        @foreach ($navCategories->take(6) as $c)
          <a href="{{ route('shop.category', $c) }}">{{ $c->name }}</a>
        @endforeach
      </div>
      <div>
        <h4>Visit Us</h4>
        <ul class="footer__contact">
          @if (setting('address'))<li><i class="fa-solid fa-location-dot"></i> {{ setting('address') }}</li>@endif
          @if (setting('opening_hours'))<li><i class="fa-solid fa-clock"></i> {{ setting('opening_hours') }}</li>@endif
          <li><i class="fa-solid fa-phone"></i> <span><a href="{{ tel_link() }}" class="inline-link">{{ setting('phone') }}</a>@if (setting('phone2'))<a href="{{ tel_link(setting('phone2')) }}" class="inline-link">{{ setting('phone2') }}</a>@endif</span></li>
          <li><i class="fa-solid fa-envelope"></i> <a href="mailto:{{ setting('email') }}" class="inline-link">{{ setting('email') }}</a></li>
        </ul>
        <h4 class="mt">Newsletter</h4>
        <p>Get new arrivals and bargain alerts in your inbox.</p>
        <form class="newsletter js-newsletter" method="POST" action="{{ route('subscribe') }}">
          @csrf
          <input type="email" name="email" placeholder="Your email" required aria-label="Email address" maxlength="150">
          <button type="submit" aria-label="Subscribe"><i class="fa-solid fa-paper-plane"></i></button>
        </form>
      </div>
    </div>
    <div class="container footer__pay">
      <span>We accept:</span>
      <span class="pay-chip"><i class="fa-solid fa-money-bill-wave"></i> Cash on Delivery</span>
      <span class="pay-chip"><i class="fa-solid fa-building-columns"></i> Bank Transfer</span>
      <span class="pay-secure"><i class="fa-solid fa-lock"></i> Secure checkout</span>
    </div>
    <div class="footer__bottom">&copy; {{ date('Y') }} {{ $siteName }}. All rights reserved.</div>
  </footer>

  {{-- ===== MOBILE APP BOTTOM NAV ===== --}}
  <nav class="tabbar" aria-label="App navigation">
    <a href="{{ route('home') }}" class="tab {{ request()->routeIs('home') ? 'active' : '' }}"><i class="fa-solid fa-house"></i><span>Home</span></a>
    <a href="{{ route('shop.index') }}" class="tab {{ request()->routeIs('shop.*') ? 'active' : '' }}"><i class="fa-solid fa-layer-group"></i><span>Shop</span></a>
    <button type="button" class="tab tab--search" id="tabSearch" aria-label="Search"><span class="tab__fab"><i class="fa-solid fa-magnifying-glass"></i></span></button>
    <a href="{{ route('cart.index') }}" class="tab {{ request()->routeIs('cart.*', 'checkout.*') ? 'active' : '' }}"><i class="fa-solid fa-bag-shopping"></i><span>Cart</span><b class="tab__badge {{ $cartCount ? 'has-items' : '' }}" data-cart-count>{{ $cartCount }}</b></a>
    <a href="{{ auth()->check() ? route('account.index') : route('login') }}" class="tab {{ request()->routeIs('account.*', 'login', 'register') ? 'active' : '' }}"><i class="fa-solid fa-user"></i><span>Account</span></a>
  </nav>

  <div class="toast" id="toast" role="status" aria-live="polite"></div>
  <a class="whatsapp" href="{{ whatsapp_link('Hello ' . $siteName . ', I would like to ask about a book.') }}" target="_blank" rel="noopener" aria-label="Chat on WhatsApp"><i class="fa-brands fa-whatsapp"></i><span>Need help? Chat with us</span></a>
  <button type="button" class="to-top" id="toTop" aria-label="Back to top"><i class="fa-solid fa-arrow-up"></i></button>

  <script src="{{ asset('js/app.js') }}?v={{ @filemtime(public_path('js/app.js')) }}" defer></script>
  @stack('scripts')
</body>
</html>
