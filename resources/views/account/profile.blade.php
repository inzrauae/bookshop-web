@extends('layouts.app')

@section('title', 'Profile')
@section('inline_errors', '1')

@section('content')
  @include('partials.page-hero', ['title' => 'Profile & Password', 'crumbs' => ['Account' => route('account.index'), 'Profile' => null]])
  <section class="container account">
    @include('account._nav')
    <div class="account__main">
      <form method="POST" action="{{ route('account.profile.update') }}" class="card">
        @csrf @method('PUT')
        <h2>Personal details</h2>
        <div class="form-grid">
          <div class="field">
            <label for="name">Full name *</label>
            <input id="name" name="name" required maxlength="120" value="{{ old('name', $user->name) }}" class="@error('name') is-invalid @enderror">
            @error('name')<span class="field__error">{{ $message }}</span>@enderror
          </div>
          <div class="field">
            <label for="email">Email *</label>
            <input id="email" name="email" type="email" required maxlength="150" value="{{ old('email', $user->email) }}" class="@error('email') is-invalid @enderror">
            @error('email')<span class="field__error">{{ $message }}</span>@enderror
          </div>
          <div class="field">
            <label for="phone">Phone</label>
            <input id="phone" name="phone" type="tel" maxlength="30" value="{{ old('phone', $user->phone) }}">
          </div>
          <div class="field">
            <label for="city">City / Town</label>
            <input id="city" name="city" maxlength="100" value="{{ old('city', $user->city) }}">
          </div>
          <div class="field field--full">
            <label for="address">Address</label>
            <input id="address" name="address" maxlength="255" value="{{ old('address', $user->address) }}">
          </div>
          <div class="field">
            <label for="district">District</label>
            <select id="district" name="district">
              <option value="">Select district</option>
              @foreach ($districts as $d)
                <option value="{{ $d }}" {{ old('district', $user->district) === $d ? 'selected' : '' }}>{{ $d }}</option>
              @endforeach
            </select>
            @error('district')<span class="field__error">{{ $message }}</span>@enderror
          </div>
        </div>
        <button type="submit" class="btn btn--teal">Save Details</button>
      </form>

      <form method="POST" action="{{ route('account.password') }}" class="card">
        @csrf @method('PUT')
        <h2>Change password</h2>
        <div class="form-grid">
          <div class="field field--full">
            <label for="current_password">Current password</label>
            <input id="current_password" name="current_password" type="password" required autocomplete="current-password" class="@error('current_password') is-invalid @enderror">
            @error('current_password')<span class="field__error">{{ $message }}</span>@enderror
          </div>
          <div class="field">
            <label for="password">New password</label>
            <input id="password" name="password" type="password" required minlength="8" autocomplete="new-password" class="@error('password') is-invalid @enderror">
            @error('password')<span class="field__error">{{ $message }}</span>@enderror
          </div>
          <div class="field">
            <label for="password_confirmation">Confirm new password</label>
            <input id="password_confirmation" name="password_confirmation" type="password" required minlength="8" autocomplete="new-password">
          </div>
        </div>
        <button type="submit" class="btn btn--teal">Update Password</button>
      </form>
    </div>
  </section>
@endsection
