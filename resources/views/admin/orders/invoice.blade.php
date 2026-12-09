<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Invoice #{{ $order->order_number }}</title>
  <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
  <style>
    body { font-family: Arial, Helvetica, sans-serif; color: #1d2a2c; margin: 0; padding: 30px; font-size: 14px; }
    .inv { max-width: 760px; margin: 0 auto; }
    header { display: flex; justify-content: space-between; align-items: center; border-bottom: 3px solid #c3932d; padding-bottom: 16px; }
    header img { width: 70px; height: 70px; border-radius: 50%; }
    .brand { display: flex; gap: 14px; align-items: center; }
    .brand strong { font-family: Georgia, serif; font-size: 22px; color: #114750; display: block; letter-spacing: 1px; }
    h1 { margin: 0; color: #114750; font-size: 26px; text-align: right; }
    .meta { display: flex; justify-content: space-between; margin: 24px 0; gap: 20px; }
    table { width: 100%; border-collapse: collapse; }
    th, td { padding: 10px; border-bottom: 1px solid #e5e5e5; text-align: left; }
    th { background: #fbf6ec; }
    .num { text-align: right; }
    tfoot td { border: none; }
    .grand td { font-weight: bold; font-size: 16px; border-top: 2px solid #114750; }
    footer { margin-top: 40px; text-align: center; color: #5f6b6d; font-size: 12px; }
    .print { margin: 0 auto 20px; display: block; padding: 10px 20px; background: #114750; color: #fff; border: 0; border-radius: 6px; cursor: pointer; }
    @media print { .print { display: none; } body { padding: 0; } }
  </style>
</head>
<body>
  <button class="print" onclick="window.print()">Print</button>
  <div class="inv">
    <header>
      <div class="brand">
        <img src="{{ asset('images/logo-emblem.png') }}" alt="">
        <div><strong>{{ strtoupper(setting('site_name')) }}</strong>{{ setting('phone') }}@if (setting('phone2')) / {{ setting('phone2') }}@endif · {{ setting('email') }}<br>{{ setting('address') }}</div>
      </div>
      <div><h1>INVOICE</h1><div>#{{ $order->order_number }}<br>{{ $order->created_at->format('d M Y') }}</div></div>
    </header>
    <div class="meta">
      <div><strong>Bill / Ship to</strong><br>{{ $order->customer_name }}<br>{{ $order->address }}<br>{{ $order->city }}, {{ $order->district }} {{ $order->postal_code }}<br>{{ $order->phone }}</div>
      <div style="text-align:right"><strong>Payment</strong><br>{{ $order->paymentMethodLabel() }}<br>{{ $order->paymentStatusLabel() }}</div>
    </div>
    <table>
      <thead><tr><th>Book</th><th>Condition</th><th class="num">Price</th><th class="num">Qty</th><th class="num">Total</th></tr></thead>
      <tbody>
        @foreach ($order->items as $item)
          <tr><td>{{ $item->title }}</td><td>{{ \App\Models\Book::CONDITIONS[$item->condition] ?? $item->condition }}</td><td class="num">{{ lkr($item->price) }}</td><td class="num">{{ $item->quantity }}</td><td class="num">{{ lkr($item->line_total) }}</td></tr>
        @endforeach
      </tbody>
      <tfoot>
        <tr><td colspan="4" class="num">Subtotal</td><td class="num">{{ lkr($order->subtotal) }}</td></tr>
        <tr><td colspan="4" class="num">Delivery</td><td class="num">{{ $order->shipping ? lkr($order->shipping) : 'FREE' }}</td></tr>
        <tr class="grand"><td colspan="4" class="num">Total</td><td class="num">{{ lkr($order->total) }}</td></tr>
      </tfoot>
    </table>
    <footer>Thank you for shopping with {{ setting('site_name') }} — {{ setting('tagline') }}.</footer>
  </div>
</body>
</html>
