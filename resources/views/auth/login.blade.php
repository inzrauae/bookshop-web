@extends('auth._shell')

@section('title', 'Login')
@section('heading', 'Welcome back')
@section('subheading', 'Log in to track orders and check out faster.')

@section('form')
  <form method="POST" action="{{ route('login') }}">
    @csrf
    <div class="field">
      <label for="email">Email</label>
      <input id="email" name="email" type="email" required autofocus autocomplete="email" value="{{ old('email') }}" class="@error('email') is-invalid @enderror">
      @error('email')<span class="field__error">{{ $message }}</span>@enderror
    </div>
    <div class="field">
      <label for="password">Password</label>
      <div class="pw-wrap">
        <input id="password" name="password" type="password" required autocomplete="current-password" class="@error('password') is-invalid @enderror">
        <button type="button" class="pw-toggle" aria-label="Show password"><i class="fa-regular fa-eye"></i></button>
      </div>
      @error('password')<span class="field__error">{{ $message }}</span>@enderror
    </div>
    <div class="auth__row">
      <label class="check"><input type="checkbox" name="remember" value="1"> Remember me</label>
      <a href="{{ route('password.request') }}" class="text-link">Forgot password?</a>
    </div>
    <button type="submit" class="btn btn--teal btn--block">Log In</button>
  </form>
  <p class="auth__alt">New here? <a href="{{ route('register') }}" class="text-link">Create an account</a></p>
@endsection
