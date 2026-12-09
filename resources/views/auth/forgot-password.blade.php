@extends('auth._shell')

@section('title', 'Forgot Password')
@section('heading', 'Forgot your password?')
@section('subheading', 'Enter your email and we will send you a reset link.')

@section('form')
  <form method="POST" action="{{ route('password.email') }}">
    @csrf
    <div class="field">
      <label for="email">Email</label>
      <input id="email" name="email" type="email" required autofocus value="{{ old('email') }}" class="@error('email') is-invalid @enderror">
      @error('email')<span class="field__error">{{ $message }}</span>@enderror
    </div>
    <button type="submit" class="btn btn--teal btn--block">Send Reset Link</button>
  </form>
  <p class="auth__alt"><a href="{{ route('login') }}" class="text-link"><i class="fa-solid fa-arrow-left"></i> Back to login</a></p>
@endsection
