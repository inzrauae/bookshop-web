<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="robots" content="noindex, nofollow">
  <title>@yield('title', 'Dashboard') — Admin · {{ setting('site_name') }}</title>
  <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" referrerpolicy="no-referrer">
  @stack('head')
  <link rel="stylesheet" href="{{ asset('css/admin.css') }}?v={{ @filemtime(public_path('css/admin.css')) }}">
</head>
<body>
  @php
    $unread = \App\Models\ContactMessage::where('is_read', false)->count();
    $pendingOrders = \App\Models\Order::where('status', 'pending')->count();
  @endphp
  <aside class="side" id="side">
    <a href="{{ route('admin.dashboard') }}" class="side__brand">
      <img src="{{ asset('images/logo-emblem.png') }}" alt="">
      <div><strong>DEEN</strong><span>THE BOOKMAN · ADMIN</span></div>
    </a>
    <nav>
      <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="fa-solid fa-gauge"></i> Dashboard</a>
      <a href="{{ route('admin.orders.index') }}" class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}"><i class="fa-solid fa-receipt"></i> Orders @if ($pendingOrders)<b class="pill">{{ $pendingOrders }}</b>@endif</a>
      <a href="{{ route('admin.books.index') }}" class="{{ request()->routeIs('admin.books.*') ? 'active' : '' }}"><i class="fa-solid fa-book"></i> Books</a>
      <a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}"><i class="fa-solid fa-layer-group"></i> Categories</a>
      <a href="{{ route('admin.customers.index') }}" class="{{ request()->routeIs('admin.customers.*') ? 'active' : '' }}"><i class="fa-solid fa-users"></i> Customers</a>
      <a href="{{ route('admin.messages.index') }}" class="{{ request()->routeIs('admin.messages.*') ? 'active' : '' }}"><i class="fa-solid fa-envelope"></i> Messages @if ($unread)<b class="pill">{{ $unread }}</b>@endif</a>
      <a href="{{ route('admin.posts.index') }}" class="{{ request()->routeIs('admin.posts.*') ? 'active' : '' }}"><i class="fa-solid fa-newspaper"></i> Blog</a>
      <a href="{{ route('admin.testimonials.index') }}" class="{{ request()->routeIs('admin.testimonials.*') ? 'active' : '' }}"><i class="fa-solid fa-star"></i> Reviews</a>
      <a href="{{ route('admin.subscribers.index') }}" class="{{ request()->routeIs('admin.subscribers.*') ? 'active' : '' }}"><i class="fa-solid fa-paper-plane"></i> Subscribers</a>
      <a href="{{ route('admin.settings.edit') }}" class="{{ request()->routeIs('admin.settings.*') ? 'active' : '' }}"><i class="fa-solid fa-gear"></i> Settings</a>
    </nav>
    <div class="side__foot">
      <a href="{{ route('home') }}" target="_blank"><i class="fa-solid fa-store"></i> View Shop</a>
      <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit"><i class="fa-solid fa-right-from-bracket"></i> Logout</button></form>
    </div>
  </aside>
  <div class="side-overlay" id="sideOverlay"></div>

  <div class="main">
    <header class="topbar">
      <button type="button" class="menu-btn" id="menuBtn" aria-label="Menu"><i class="fa-solid fa-bars"></i></button>
      <h1>@yield('title', 'Dashboard') @yield('title_badge')</h1>
      <div class="topbar__right">@yield('actions')</div>
    </header>

    <div class="content">
      @if (session('success'))
        <div class="alert alert--success"><i class="fa-solid fa-circle-check"></i> {{ session('success') }}</div>
      @endif
      @if (session('error'))
        <div class="alert alert--error"><i class="fa-solid fa-circle-exclamation"></i> {{ session('error') }}</div>
      @endif
      @if ($errors->any())
        <div class="alert alert--error">
          <i class="fa-solid fa-circle-exclamation"></i>
          <div><strong>Please fix the following:</strong><ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
        </div>
      @endif
      @yield('content')
    </div>
  </div>

  @stack('scripts')
  <script src="{{ asset('js/admin.js') }}?v={{ @filemtime(public_path('js/admin.js')) }}" defer></script>
</body>
</html>
