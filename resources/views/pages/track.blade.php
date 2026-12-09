@extends('layouts.app')

@section('title', 'Track Your Order')
@section('inline_errors', '1')

@section('content')
  @include('partials.page-hero', ['title' => 'Track Your Order', 'subtitle' => 'Enter your order number and the email or phone number used at checkout.', 'crumbs' => ['Track Order' => null]])

  <section class="container track">
    <form method="GET" action="{{ route('track') }}" class="card track__form">
      <div class="form-grid">
        <div class="field">
          <label for="order_number">Order number</label>
          <input id="order_number" name="order_number" type="text" required maxlength="30" placeholder="e.g. DB261207A1B2C" value="{{ request('order_number') }}" class="@error('order_number') is-invalid @enderror">
          @error('order_number')<span class="field__error">{{ $message }}</span>@enderror
        </div>
        <div class="field">
          <label for="contact">Email or phone</label>
          <input id="contact" name="contact" type="text" required maxlength="150" value="{{ request('contact') }}" class="@error('contact') is-invalid @enderror">
          @error('contact')<span class="field__error">{{ $message }}</span>@enderror
        </div>
      </div>
      <button type="submit" class="btn btn--teal"><i class="fa-solid fa-magnifying-glass"></i> Track Order</button>
    </form>

    @if ($searched && ! $order)
      <div class="alert alert--error"><i class="fa-solid fa-circle-exclamation"></i><span>We couldn't find an order with those details. Please check and try again, or contact us on WhatsApp.</span></div>
    @endif

    @if ($order)
      @include('account._order-detail', ['order' => $order])
    @endif
  </section>
@endsection
