@extends('admin.layout')

@section('title', $customer->name)

@section('content')
  <div class="grid-2">
    <div class="panel">
      <h2>Details</h2>
      <p><strong>{{ $customer->name }}</strong> @if ($customer->is_admin)<span class="badge badge--teal">Admin</span>@endif<br>
        <a href="mailto:{{ $customer->email }}">{{ $customer->email }}</a><br>
        {{ $customer->phone ?: 'No phone' }}</p>
      <p>{{ $customer->address }}@if ($customer->city)<br>{{ $customer->city }}@endif @if ($customer->district), {{ $customer->district }}@endif</p>
      <p class="muted small">Joined {{ $customer->created_at->format('d M Y') }}</p>
      @if ($customer->id !== auth()->id())
        <form method="POST" action="{{ route('admin.customers.toggle-admin', $customer) }}" data-confirm="{{ $customer->is_admin ? 'Remove admin access from this user?' : 'Give this user full admin access?' }}">
          @csrf
          <button type="submit" class="btn {{ $customer->is_admin ? 'btn--danger' : 'btn--ghost' }}"><i class="fa-solid fa-user-shield"></i> {{ $customer->is_admin ? 'Remove admin access' : 'Make admin' }}</button>
        </form>
      @endif
    </div>
    <div class="panel">
      <h2>Orders ({{ $customer->orders->count() }})</h2>
      @if ($customer->orders->isEmpty())
        <p class="muted">No orders yet.</p>
      @else
        <ul class="list">
          @foreach ($customer->orders as $o)
            <li><a href="{{ route('admin.orders.show', $o->id) }}">#{{ $o->order_number }}</a> <small class="muted">{{ $o->created_at->format('d M Y') }}</small> <span>{{ lkr($o->total) }}</span> <span class="status status--{{ $o->status }}">{{ $o->statusLabel() }}</span></li>
          @endforeach
        </ul>
      @endif
    </div>
  </div>
@endsection
