@extends('emails._layout')

@section('body')
  @if ($forAdmin)
    <h2 style="margin:0 0 10px;color:#114750;">New order received</h2>
    <p style="margin:0 0 16px;">Order <strong>#{{ $order->order_number }}</strong> from {{ $order->customer_name }} ({{ $order->phone }}).</p>
  @else
    <h2 style="margin:0 0 10px;color:#114750;">Thank you for your order!</h2>
    <p style="margin:0 0 16px;">Hi {{ $order->customer_name }}, we have received your order <strong>#{{ $order->order_number }}</strong>. We will contact you on {{ $order->phone }} to confirm delivery.</p>
  @endif

  <table role="presentation" width="100%" cellpadding="8" cellspacing="0" style="border-collapse:collapse;font-size:14px;">
    <tr style="background:#fbf6ec;"><th align="left">Book</th><th align="center">Qty</th><th align="right">Total</th></tr>
    @foreach ($order->items as $item)
      <tr style="border-bottom:1px solid #eee;">
        <td>{{ $item->title }} <span style="color:#5f6b6d;font-size:12px;">({{ \App\Models\Book::CONDITIONS[$item->condition] ?? $item->condition }})</span></td>
        <td align="center">{{ $item->quantity }}</td>
        <td align="right">{{ lkr($item->line_total) }}</td>
      </tr>
    @endforeach
    <tr><td colspan="2" align="right">Subtotal</td><td align="right">{{ lkr($order->subtotal) }}</td></tr>
    <tr><td colspan="2" align="right">Delivery</td><td align="right">{{ $order->shipping ? lkr($order->shipping) : 'FREE' }}</td></tr>
    <tr><td colspan="2" align="right"><strong>Total</strong></td><td align="right"><strong>{{ lkr($order->total) }}</strong></td></tr>
  </table>

  <p style="margin:18px 0 6px;"><strong>Payment:</strong> {{ $order->paymentMethodLabel() }}</p>
  @if ($order->payment_method === 'bank')
    <div style="background:#fbf6ec;border-left:4px solid #c3932d;padding:12px 14px;font-size:13px;white-space:pre-line;">{{ setting('bank_details') }}

Reference: {{ $order->order_number }}</div>
  @endif
  <p style="margin:14px 0 6px;"><strong>Deliver to:</strong><br>{{ $order->customer_name }}<br>{{ $order->address }}<br>{{ $order->city }}, {{ $order->district }} {{ $order->postal_code }}<br>{{ $order->phone }} · {{ $order->email }}</p>
  @if ($order->notes)<p style="margin:10px 0;"><strong>Notes:</strong> {{ $order->notes }}</p>@endif

  @if ($forAdmin)
    <p style="margin:20px 0 0;"><a href="{{ route('admin.orders.show', $order->id) }}" style="background:#114750;color:#fff;padding:10px 18px;border-radius:6px;text-decoration:none;">Open in admin</a></p>
  @else
    <p style="margin:20px 0 0;"><a href="{{ route('track', ['order_number' => $order->order_number, 'contact' => $order->email]) }}" style="background:#c3932d;color:#0c363d;padding:10px 18px;border-radius:6px;text-decoration:none;font-weight:bold;">Track your order</a></p>
  @endif
@endsection
