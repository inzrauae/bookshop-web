@extends('emails._layout')

@section('body')
  <h2 style="margin:0 0 10px;color:#114750;">Your order is {{ strtolower($order->statusLabel()) }}</h2>
  <p>Hi {{ $order->customer_name }}, the status of your order <strong>#{{ $order->order_number }}</strong> is now <strong>{{ $order->statusLabel() }}</strong>.</p>
  @if ($order->tracking_number)
    <p>Courier tracking number: <strong>{{ $order->tracking_number }}</strong></p>
  @endif
  <p style="margin:20px 0 0;"><a href="{{ route('track', ['order_number' => $order->order_number, 'contact' => $order->email]) }}" style="background:#c3932d;color:#0c363d;padding:10px 18px;border-radius:6px;text-decoration:none;font-weight:bold;">View your order</a></p>
  <p style="margin-top:20px;">Questions? Reply to this email or message us on WhatsApp at {{ setting('phone') }}.</p>
@endsection
