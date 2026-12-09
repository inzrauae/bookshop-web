@extends('auth._shell')

@section('title', 'Reset Password')
@section('heading', 'Choose a new password')
@section('subheading', 'Make it at least 8 characters.')

@section('form')
  <form method="POST" action="{{ route('password.update') }}">
    @csrf
    <input type="hidden" name="token" value="{{ $token }}">
    <div class="field">
      <label for="email">Email</label>
      <input id="email" name="email" type="email" required value="{{ old('email', $email) }}" class="@error('email') is-invalid @enderror">
      @error('email')<span class="field__error">{{ $message }}</span>@enderror
    </div>
    <div class="field">
      <label for="password">New password</label>
      <input id="password" name="password" type="password" required minlength="8" autocomplete="new-password" class="@error('password') is-invalid @enderror">
      @error('password')<span class="field__error">{{ $message }}</span>@enderror
    </div>
    <div class="field">
      <label for="password_confirmation">Confirm password</label>
      <input id="password_confirmation" name="password_confirmation" type="password" required minlength="8" autocomplete="new-password">
    </div>
    <button type="submit" class="btn btn--teal btn--block">Reset Password</button>
  </form>
@endsection
