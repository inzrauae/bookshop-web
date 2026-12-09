@php
  $steps = ['pending' => 'Order placed', 'processing' => 'Processing', 'shipped' => 'Shipped', 'delivered' => 'Delivered'];
  $keys = array_keys($steps);
  $currentIndex = array_search($order->status, $keys, true);
@endphp
<div class="card order-detail">
  <div class="order-detail__head">
    <div>
      <h2>Order #{{ $order->order_number }}</h2>
      <p class="muted">Placed on {{ $order->created_at->format('d M Y, h:i A') }}</p>
    </div>
    <span class="status status--{{ $order->status }}">{{ $order->statusLabel() }}</span>
  </div>

  @if ($order->status === 'cancelled')
    <div class="alert alert--error"><i class="fa-solid fa-ban"></i><span>This order was cancelled.</span></div>
  @else
    <ol class="timeline">
      @foreach ($steps as $key => $label)
        <li class="{{ $currentIndex !== false && $loop->index <= $currentIndex ? 'done' : '' }}"><span></span>{{ $label }}</li>
      @endforeach
    </ol>
  @endif

  @if ($order->tracking_number)
    <p class="tracking"><i class="fa-solid fa-truck"></i> Courier tracking number: <strong>{{ $order->tracking_number }}</strong></p>
  @endif

  <div class="table-wrap">
    <table class="table">
      <thead><tr><th>Book</th><th class="num">Price</th><th class="num">Qty</th><th class="num">Total</th></tr></thead>
      <tbody>
        @foreach ($order->items as $item)
          <tr>
            <td>{{ $item->title }} <small class="muted">({{ \App\Models\Book::CONDITIONS[$item->condition] ?? $item->condition }})</small></td>
            <td class="num">{{ lkr($item->price) }}</td>
            <td class="num">{{ $item->quantity }}</td>
            <td class="num">{{ lkr($item->line_total) }}</td>
          </tr>
        @endforeach
      </tbody>
      <tfoot>
        <tr><td colspan="3">Subtotal</td><td class="num">{{ lkr($order->subtotal) }}</td></tr>
        <tr><td colspan="3">Delivery</td><td class="num">{{ $order->shipping ? lkr($order->shipping) : 'FREE' }}</td></tr>
        <tr class="grand"><td colspan="3">Total</td><td class="num">{{ lkr($order->total) }}</td></tr>
      </tfoot>
    </table>
  </div>

  <div class="order-detail__meta">
    <div>
      <h4>Delivery address</h4>
      <p>{{ $order->customer_name }}<br>{{ $order->address }}<br>{{ $order->city }}, {{ $order->district }} {{ $order->postal_code }}<br>{{ $order->phone }}</p>
    </div>
    <div>
      <h4>Payment</h4>
      <p>{{ $order->paymentMethodLabel() }}<br>Status: <strong>{{ $order->paymentStatusLabel() }}</strong></p>
      @if ($order->payment_method === 'bank' && $order->payment_status === 'pending' && $order->status !== 'cancelled')
        <pre class="bank-pre">{{ setting('bank_details') }}</pre>
      @endif
    </div>
  </div>
</div>
