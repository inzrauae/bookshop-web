@extends('layouts.app')

@section('title', 'Thank you for your order')

@section('content')
  <section class="container success">
    <div class="success__card">
      <div class="success__icon"><i class="fa-solid fa-circle-check"></i></div>
      <h1>Thank you, {{ $order->customer_name }}!</h1>
      <p>Your order <strong>#{{ $order->order_number }}</strong> has been received. We'll call or message you on <strong>{{ $order->phone }}</strong> to confirm delivery.</p>
      @if ($order->payment_method === 'bank')
        <div class="bank-box">
          <strong><i class="fa-solid fa-building-columns"></i> Please complete your bank transfer of {{ lkr($order->total) }}</strong>
          <pre>{{ setting('bank_details') }}</pre>
          <small>Reference: <strong>{{ $order->order_number }}</strong>. Send the payment slip to us on WhatsApp.</small>
          <a href="{{ whatsapp_link('Hello, here is my payment slip for order #' . $order->order_number) }}" target="_blank" rel="noopener" class="btn btn--whatsapp"><i class="fa-brands fa-whatsapp"></i> Send Payment Slip</a>
        </div>
      @endif

      <div class="order-box">
        <h3>Order summary</h3>
        <table class="table">
          <thead><tr><th>Book</th><th class="num">Qty</th><th class="num">Total</th></tr></thead>
          <tbody>
            @foreach ($order->items as $item)
              <tr><td>{{ $item->title }} <small class="muted">({{ \App\Models\Book::CONDITIONS[$item->condition] ?? $item->condition }})</small></td><td class="num">{{ $item->quantity }}</td><td class="num">{{ lkr($item->line_total) }}</td></tr>
            @endforeach
          </tbody>
          <tfoot>
            <tr><td colspan="2">Subtotal</td><td class="num">{{ lkr($order->subtotal) }}</td></tr>
            <tr><td colspan="2">Delivery</td><td class="num">{{ $order->shipping ? lkr($order->shipping) : 'FREE' }}</td></tr>
            <tr class="grand"><td colspan="2">Total ({{ $order->paymentMethodLabel() }})</td><td class="num">{{ lkr($order->total) }}</td></tr>
          </tfoot>
        </table>
        <p class="muted small">Delivering to: {{ $order->address }}, {{ $order->city }}, {{ $order->district }}</p>
      </div>

      <div class="success__actions">
        <a href="{{ route('shop.index') }}" class="btn btn--teal">Continue Shopping</a>
        @auth
          <a href="{{ route('account.order', $order) }}" class="btn btn--outline">View Order</a>
        @else
          <a href="{{ route('track', ['order_number' => $order->order_number, 'contact' => $order->email]) }}" class="btn btn--outline">Track Order</a>
        @endauth
      </div>
    </div>
  </section>
@endsection
