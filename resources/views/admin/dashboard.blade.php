@extends('admin.layout')

@section('title', 'Dashboard')
@section('actions')
  <a href="{{ route('admin.books.create') }}" class="btn btn--primary"><i class="fa-solid fa-plus"></i> Add Book</a>
@endsection

@section('content')
  <div class="stats">
    <div class="stat"><i class="fa-solid fa-sack-dollar"></i><div><span>Revenue (this month)</span><strong>{{ lkr($stats['revenue_month']) }}</strong><small>All time: {{ lkr($stats['revenue']) }}</small></div></div>
    <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}" class="stat stat--gold"><i class="fa-solid fa-hourglass-half"></i><div><span>Pending orders</span><strong>{{ $stats['pending'] }}</strong><small>{{ $stats['orders'] }} {{ \Illuminate\Support\Str::plural('order', $stats['orders']) }} in total</small></div></a>
    <a href="{{ route('admin.books.index') }}" class="stat"><i class="fa-solid fa-book"></i><div><span>Books</span><strong>{{ $stats['books'] }}</strong><small>{{ $stats['out_of_stock'] }} out of stock</small></div></a>
    <a href="{{ route('admin.customers.index') }}" class="stat"><i class="fa-solid fa-users"></i><div><span>Customers</span><strong>{{ $stats['customers'] }}</strong><small>{{ $stats['messages'] }} unread {{ \Illuminate\Support\Str::plural('message', $stats['messages']) }}</small></div></a>
  </div>

  <div class="grid-2">
    <div class="panel">
      <div class="panel__head"><h2>Recent orders</h2><a href="{{ route('admin.orders.index') }}">View all</a></div>
      @if ($recentOrders->isEmpty())
        <p class="muted">No orders yet.</p>
      @else
        <div class="table-wrap">
          <table class="table">
            <thead><tr><th>Order</th><th>Customer</th><th>Total</th><th>Status</th></tr></thead>
            <tbody>
              @foreach ($recentOrders as $o)
                <tr>
                  <td><a href="{{ route('admin.orders.show', $o->id) }}"><strong>#{{ $o->order_number }}</strong></a><br><small class="muted">{{ $o->created_at->diffForHumans() }}</small></td>
                  <td>{{ $o->customer_name }}<br><small class="muted">{{ $o->phone }}</small></td>
                  <td>{{ lkr($o->total) }}</td>
                  <td><span class="status status--{{ $o->status }}">{{ $o->statusLabel() }}</span></td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      @endif
    </div>
    <div class="panel">
      <div class="panel__head"><h2>Low stock</h2><a href="{{ route('admin.books.index', ['stock' => 'low']) }}">View all</a></div>
      @if ($lowStock->isEmpty())
        <p class="muted">All good — no books are running low.</p>
      @else
        <ul class="list">
          @foreach ($lowStock as $b)
            <li><a href="{{ route('admin.books.edit', $b->id) }}">{{ $b->title }}</a><span class="badge {{ $b->stock <= 0 ? 'badge--red' : 'badge--gold' }}">{{ $b->stock <= 0 ? 'Sold out' : $b->stock . ' left' }}</span></li>
          @endforeach
        </ul>
      @endif
    </div>
  </div>
@endsection
