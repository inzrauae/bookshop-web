@extends('layouts.app')

@section('title', 'Checkout')
@section('inline_errors', '1')

@section('content')
  @include('partials.page-hero', ['title' => 'Checkout', 'crumbs' => ['Cart' => route('cart.index'), 'Checkout' => null]])

  <section class="container">
    @if ($errors->any())
      <div class="alert alert--error" role="alert"><i class="fa-solid fa-circle-exclamation"></i><span>Please correct the highlighted fields below.</span></div>
    @endif
    <form method="POST" action="{{ route('checkout.store') }}" class="checkout" id="checkoutForm">
      @csrf
      <div class="checkout__main">
        <div class="card">
          <h3><span class="step-dot">1</span> Your Details</h3>
          @guest
            <p class="muted small">Have an account? <a href="{{ route('login') }}" class="text-link">Log in</a> for faster checkout — or continue as a guest.</p>
          @endguest
          <div class="form-grid">
            <div class="field field--full">
              <label for="customer_name">Full name *</label>
              <input id="customer_name" name="customer_name" type="text" required maxlength="120" autocomplete="name" value="{{ old('customer_name', $user?->name) }}" class="@error('customer_name') is-invalid @enderror">
              @error('customer_name')<span class="field__error">{{ $message }}</span>@enderror
            </div>
            <div class="field">
              <label for="phone">Mobile number *</label>
              <input id="phone" name="phone" type="tel" required maxlength="30" autocomplete="tel" placeholder="07X XXX XXXX" value="{{ old('phone', $user?->phone) }}" class="@error('phone') is-invalid @enderror">
              @error('phone')<span class="field__error">{{ $message }}</span>@enderror
            </div>
            <div class="field">
              <label for="email">Email *</label>
              <input id="email" name="email" type="email" required maxlength="150" autocomplete="email" value="{{ old('email', $user?->email) }}" class="@error('email') is-invalid @enderror">
              @error('email')<span class="field__error">{{ $message }}</span>@enderror
            </div>
          </div>
        </div>

        <div class="card">
          <h3><span class="step-dot">2</span> Delivery Address</h3>
          <div class="form-grid">
            <div class="field field--full">
              <label for="address">Street address *</label>
              <input id="address" name="address" type="text" required maxlength="255" autocomplete="street-address" placeholder="House no, street, area" value="{{ old('address', $user?->address) }}" class="@error('address') is-invalid @enderror">
              @error('address')<span class="field__error">{{ $message }}</span>@enderror
            </div>
            <div class="field">
              <label for="city">City / Town *</label>
              <input id="city" name="city" type="text" required maxlength="100" autocomplete="address-level2" value="{{ old('city', $user?->city) }}" class="@error('city') is-invalid @enderror">
              @error('city')<span class="field__error">{{ $message }}</span>@enderror
            </div>
            <div class="field">
              <label for="district">District *</label>
              <select id="district" name="district" required class="@error('district') is-invalid @enderror">
                <option value="">Select district</option>
                @foreach ($districts as $d)
                  <option value="{{ $d }}" {{ old('district', $user?->district) === $d ? 'selected' : '' }}>{{ $d }}</option>
                @endforeach
              </select>
              @error('district')<span class="field__error">{{ $message }}</span>@enderror
            </div>
            <div class="field">
              <label for="postal_code">Postal code</label>
              <input id="postal_code" name="postal_code" type="text" maxlength="20" autocomplete="postal-code" value="{{ old('postal_code') }}">
            </div>
            <div class="field field--full">
              <label for="notes">Order notes (optional)</label>
              <textarea id="notes" name="notes" rows="3" maxlength="1000" placeholder="Landmark, delivery time preference, gift message…">{{ old('notes') }}</textarea>
            </div>
            @auth
              <label class="check field--full"><input type="checkbox" name="save_details" value="1" {{ old('save_details', ! $user->address) ? 'checked' : '' }}> Save these details to my account</label>
            @endauth
          </div>
        </div>

        <div class="card">
          <h3><span class="step-dot">3</span> Payment Method</h3>
          @php $pm = old('payment_method', 'cod'); @endphp
          <div class="pay-options">
            <label class="pay-option">
              <input type="radio" name="payment_method" value="cod" {{ $pm === 'cod' ? 'checked' : '' }}>
              <span class="pay-option__box">
                <i class="fa-solid fa-money-bill-wave"></i>
                <strong>Cash on Delivery</strong>
                <small>Pay the courier when your books arrive.</small>
              </span>
            </label>
            <label class="pay-option">
              <input type="radio" name="payment_method" value="bank" {{ $pm === 'bank' ? 'checked' : '' }}>
              <span class="pay-option__box">
                <i class="fa-solid fa-building-columns"></i>
                <strong>Bank Transfer</strong>
                <small>Transfer to our account and send us the slip on WhatsApp.</small>
              </span>
            </label>
          </div>
          @error('payment_method')<span class="field__error">{{ $message }}</span>@enderror
          <div class="bank-box" data-bank-box {{ $pm === 'bank' ? '' : 'hidden' }}>
            <strong><i class="fa-solid fa-building-columns"></i> Our bank details</strong>
            <pre>{{ setting('bank_details') }}</pre>
            <small>Please use your order number as the payment reference. Your order will be dispatched once the payment is confirmed.</small>
          </div>
        </div>
      </div>

      <aside class="summary checkout__summary">
        <h3>Your Order</h3>
        <ul class="mini-lines">
          @foreach ($lines as $line)
            <li>
              @include('partials.cover', ['book' => $line->book, 'class' => 'cover--xs'])
              <div><strong>{{ $line->book->title }}</strong><small>{{ $line->book->conditionLabel() }} · Qty {{ $line->qty }}</small></div>
              <span>{{ lkr($line->total) }}</span>
            </li>
          @endforeach
        </ul>
        @include('checkout._totals', ['totals' => $totals])
        <label class="check small">
          <input type="checkbox" required id="agree"> <span>I agree to the <a href="{{ route('pages.terms') }}" target="_blank" class="text-link">terms</a> and <a href="{{ route('pages.shipping') }}" target="_blank" class="text-link">delivery policy</a>.</span>
        </label>
        <button type="submit" class="btn btn--gold btn--block" id="placeOrder"><i class="fa-solid fa-lock"></i> Place Order — {{ lkr($totals['total']) }}</button>
        <a href="{{ route('cart.index') }}" class="btn btn--text btn--block"><i class="fa-solid fa-arrow-left"></i> Back to cart</a>
      </aside>
    </form>
  </section>
@endsection
