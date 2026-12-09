<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Install — Deen The Bookman</title>
  <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
  <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="error-page">
  <main class="card install">
    <div class="auth__head">
      <img src="{{ asset('images/logo-emblem.png') }}" alt="" width="64" height="64">
      <h1>Shop Installer</h1>
      <p>Creates the database tables and your admin account. Runs only once.</p>
    </div>

    @if (session('error'))
      <div class="alert alert--error"><i class="fa-solid fa-circle-exclamation"></i><span>{{ session('error') }}</span></div>
    @endif

    <ul class="checks">
      @foreach ($checks as $label => $ok)
        <li class="{{ $ok ? 'ok' : 'bad' }}"><i class="fa-solid {{ $ok ? 'fa-circle-check' : 'fa-circle-xmark' }}"></i> {{ $label }}</li>
      @endforeach
    </ul>

    <form method="POST" action="{{ route('install.run') }}">
      @csrf
      <div class="field">
        <label for="install_key">Install key (INSTALL_KEY from .env)</label>
        <input id="install_key" name="install_key" type="password" required autocomplete="off">
      </div>
      <div class="field">
        <label for="name">Admin name</label>
        <input id="name" name="name" required value="{{ old('name', 'Admin') }}">
        @error('name')<span class="field__error">{{ $message }}</span>@enderror
      </div>
      <div class="field">
        <label for="email">Admin email</label>
        <input id="email" name="email" type="email" required value="{{ old('email') }}">
        @error('email')<span class="field__error">{{ $message }}</span>@enderror
      </div>
      <div class="field">
        <label for="password">Admin password (min 8)</label>
        <input id="password" name="password" type="password" required minlength="8" autocomplete="new-password">
        @error('password')<span class="field__error">{{ $message }}</span>@enderror
      </div>
      <div class="field">
        <label for="password_confirmation">Confirm password</label>
        <input id="password_confirmation" name="password_confirmation" type="password" required minlength="8" autocomplete="new-password">
      </div>
      <label class="check"><input type="checkbox" name="demo" value="1" {{ old('demo', '1') ? 'checked' : '' }}> Add sample books, blog posts &amp; reviews (you can delete them later)</label>
      <button type="submit" class="btn btn--teal btn--block mt-sm">Install Now</button>
    </form>
  </main>
</body>
</html>
