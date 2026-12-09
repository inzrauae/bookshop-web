<aside class="account-nav card">
  <div class="account-nav__user">
    <span class="avatar">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
    <div><strong>{{ auth()->user()->name }}</strong><small>{{ auth()->user()->email }}</small></div>
  </div>
  <a href="{{ route('account.index') }}" class="{{ request()->routeIs('account.index', 'account.order') ? 'active' : '' }}"><i class="fa-solid fa-box"></i> My Orders</a>
  <a href="{{ route('account.wishlist') }}" class="{{ request()->routeIs('account.wishlist') ? 'active' : '' }}"><i class="fa-solid fa-heart"></i> Wishlist</a>
  <a href="{{ route('account.profile') }}" class="{{ request()->routeIs('account.profile') ? 'active' : '' }}"><i class="fa-solid fa-user-pen"></i> Profile &amp; Password</a>
  @if (auth()->user()->is_admin)
    <a href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-gauge"></i> Admin Panel</a>
  @endif
  <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit"><i class="fa-solid fa-right-from-bracket"></i> Logout</button></form>
</aside>
