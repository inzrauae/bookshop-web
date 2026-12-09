@extends('admin.layout')

@section('title', 'Orders')

@section('content')
  <div class="tabs">
    <a href="{{ route('admin.orders.index') }}" class="{{ ! request('status') ? 'active' : '' }}">All <b>{{ $counts->sum() }}</b></a>
    @foreach (\App\Models\Order::STATUSES as $k => $l)
      <a href="{{ route('admin.orders.index', ['status' => $k]) }}" class="{{ request('status') === $k ? 'active' : '' }}">{{ $l }} <b>{{ $counts[$k] ?? 0 }}</b></a>
    @endforeach
  </div>

  <form method="GET" class="filters panel">
    @if (request('status'))<input type="hidden" name="status" value="{{ request('status') }}">@endif
    <input type="search" name="q" value="{{ request('q') }}" placeholder="Order number, name, phone or email…">
    <button class="btn btn--primary" type="submit"><i class="fa-solid fa-magnifying-glass"></i> Search</button>
  </form>

  <div class="panel">
    @if ($orders->isEmpty())
      <div class="empty"><i class="fa-solid fa-receipt"></i><p>No orders found.</p></div>
    @else
      <div class="table-wrap">
        <table class="table">
          <thead><tr><th>Order</th><th>Date</th><th>Customer</th><th>Items</th><th>Total</th><th>Payment</th><th>Status</th><th></th></tr></thead>
          <tbody>
            @foreach ($orders as $o)
              <tr>
                <td><a href="{{ route('admin.orders.show', $o->id) }}"><strong>#{{ $o->order_number }}</strong></a></td>
                <td>{{ $o->created_at->format('d M Y') }}<br><small class="muted">{{ $o->created_at->format('h:i A') }}</small></td>
                <td>{{ $o->customer_name }}<br><small class="muted">{{ $o->phone }} · {{ $o->district }}</small></td>
                <td>{{ $o->items_count }}</td>
                <td><strong>{{ lkr($o->total) }}</strong></td>
                <td>{{ $o->payment_method === 'cod' ? 'COD' : 'Bank' }}<br><span class="badge {{ $o->payment_status === 'paid' ? 'badge--green' : '' }}">{{ $o->paymentStatusLabel() }}</span></td>
                <td><span class="status status--{{ $o->status }}">{{ $o->statusLabel() }}</span></td>
                <td class="actions"><a href="{{ route('admin.orders.show', $o->id) }}" class="btn btn--ghost btn--sm">Open</a></td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      {{ $orders->links() }}
    @endif
  </div>
@endsection
