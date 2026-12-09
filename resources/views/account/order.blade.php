@extends('layouts.app')

@section('title', 'Order #' . $order->order_number)

@section('content')
  @include('partials.page-hero', ['title' => 'Order Details', 'crumbs' => ['Account' => route('account.index'), '#' . $order->order_number => null]])
  <section class="container account">
    @include('account._nav')
    <div class="account__main">
      @include('account._order-detail', ['order' => $order])
      <div class="order-actions">
        <a href="{{ route('account.index') }}" class="btn btn--outline"><i class="fa-solid fa-arrow-left"></i> Back to orders</a>
        <a href="{{ whatsapp_link('Hello, I have a question about order #' . $order->order_number) }}" target="_blank" rel="noopener" class="btn btn--whatsapp"><i class="fa-brands fa-whatsapp"></i> Ask about this order</a>
        @if ($order->status === 'pending')
          <form method="POST" action="{{ route('account.order.cancel', $order) }}" data-confirm="Cancel this order? This cannot be undone.">
            @csrf
            <button type="submit" class="btn btn--danger"><i class="fa-solid fa-ban"></i> Cancel Order</button>
          </form>
        @endif
      </div>
    </div>
  </section>
@endsection
