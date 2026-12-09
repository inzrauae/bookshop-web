@extends('auth._shell')

@section('title', 'Create Account')
@section('heading', 'Create your account')
@section('subheading', 'Track orders, save a wishlist and check out faster.')

@section('form')
  <form method="POST" action="{{ route('register') }}">
    @csrf
    <div class="field">
      <label for="name">Full name</label>
      <input id="name" name="name" required maxlength="120" autocomplete="name" value="{{ old('name') }}" class="@error('name') is-invalid @enderror">
      @error('name')<span class="field__error">{{ $message }}</span>@enderror
    </div>
    <div class="field">
      <label for="email">Email</label>
      <input id="email" name="email" type="email" required maxlength="150" autocomplete="email" value="{{ old('email') }}" class="@error('email') is-invalid @enderror">
      @error('email')<span class="field__error">{{ $message }}</span>@enderror
    </div>
    <div class="field">
      <label for="phone">Mobile number <small class="muted">(optional)</small></label>
      <input id="phone" name="phone" type="tel" maxlength="30" autocomplete="tel" value="{{ old('phone') }}">
    </div>
    <div class="field">
      <label for="password">Password <small class="muted">(min 8 characters)</small></label>
      <div class="pw-wrap">
        <input id="password" name="password" type="password" required minlength="8" autocomplete="new-password" class="@error('password') is-invalid @enderror">
        <button type="button" class="pw-toggle" aria-label="Show password"><i class="fa-regular fa-eye"></i></button>
      </div>
      @error('password')<span class="field__error">{{ $message }}</span>@enderror
    </div>
    <div class="field">
      <label for="password_confirmation">Confirm password</label>
      <input id="password_confirmation" name="password_confirmation" type="password" required minlength="8" autocomplete="new-password">
    </div>
    <button type="submit" class="btn btn--teal btn--block">Create Account</button>
  </form>
  <p class="auth__alt">Already have an account? <a href="{{ route('login') }}" class="text-link">Log in</a></p>
@endsection
