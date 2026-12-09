@extends('admin.layout')

@section('title', 'Customers')

@section('content')
  <form method="GET" class="filters panel">
    <input type="search" name="q" value="{{ request('q') }}" placeholder="Name, email or phone…">
    <button class="btn btn--primary" type="submit"><i class="fa-solid fa-magnifying-glass"></i> Search</button>
  </form>
  <div class="panel">
    @if ($customers->isEmpty())
      <div class="empty"><i class="fa-solid fa-users"></i><p>No customers yet.</p></div>
    @else
      <div class="table-wrap">
        <table class="table">
          <thead><tr><th>Name</th><th>Contact</th><th>Orders</th><th>Spent</th><th>Joined</th><th></th></tr></thead>
          <tbody>
            @foreach ($customers as $c)
              <tr>
                <td><a href="{{ route('admin.customers.show', $c) }}"><strong>{{ $c->name }}</strong></a> @if ($c->is_admin)<span class="badge badge--teal">Admin</span>@endif</td>
                <td>{{ $c->email }}<br><small class="muted">{{ $c->phone }}</small></td>
                <td>{{ $c->orders_count }}</td>
                <td>{{ lkr($c->spent ?? 0) }}</td>
                <td>{{ $c->created_at->format('d M Y') }}</td>
                <td class="actions"><a href="{{ route('admin.customers.show', $c) }}" class="btn btn--ghost btn--sm">View</a></td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      {{ $customers->links() }}
    @endif
  </div>
@endsection
