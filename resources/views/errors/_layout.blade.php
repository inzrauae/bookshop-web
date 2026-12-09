<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('code') — {{ config('app.name') }}</title>
  <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
  <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="error-page">
  <main class="error-box">
    <img src="{{ asset('images/logo-emblem.png') }}" alt="" width="110" height="110">
    <p class="error-box__code">@yield('code')</p>
    <h1>@yield('heading')</h1>
    <p>@yield('message')</p>
    <div class="empty__actions">
      <a href="{{ url('/') }}" class="btn btn--teal"><i class="fa-solid fa-house"></i> Back to Home</a>
      <a href="{{ url('/shop') }}" class="btn btn--outline">Browse Books</a>
    </div>
  </main>
</body>
</html>
