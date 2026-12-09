@extends('layouts.app')

@section('title', 'My Account')

@section('content')
  @include('partials.page-hero', ['title' => 'My Account', 'crumbs' => ['Account' => null]])
  <section class="container account">
    @include('account._nav')
    <div class="account__main">
      <div class="card">
        <h2>My Orders</h2>
        @if ($orders->count())
          <div class="table-wrap">
            <table class="table">
              <thead><tr><th>Order</th><th>Date</th><th>Items</th><th>Total</th><th>Status</th><th></th></tr></thead>
              <tbody>
                @foreach ($orders as $order)
                  <tr>
                    <td data-label="Order"><strong>#{{ $order->order_number }}</strong></td>
                    <td data-label="Date">{{ $order->created_at->format('d M Y') }}</td>
                    <td data-label="Items">{{ $order->items_count }}</td>
                    <td data-label="Total">{{ lkr($order->total) }}</td>
                    <td data-label="Status"><span class="status status--{{ $order->status }}">{{ $order->statusLabel() }}</span></td>
                    <td><a href="{{ route('account.order', $order) }}" class="btn btn--outline btn--sm">View</a></td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
          {{ $orders->links() }}
        @else
          <div class="empty empty--sm">
            <i class="fa-solid fa-box-open"></i>
            <h3>No orders yet</h3>
            <p>When you place an order, it will appear here.</p>
            <div class="empty__actions"><a href="{{ route('shop.index') }}" class="btn btn--teal">Start Shopping</a></div>
          </div>
        @endif
      </div>
    </div>
  </section>
@endsection
