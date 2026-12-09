@extends('admin.layout')

@section('title', 'Order #' . $order->order_number)
@section('actions')
  <a href="{{ route('admin.orders.invoice', $order->id) }}" target="_blank" class="btn btn--ghost"><i class="fa-solid fa-print"></i> Print Invoice</a>
  @php $wa = preg_replace('/\D+/', '', $order->phone); if (str_starts_with($wa, '0')) { $wa = '94' . substr($wa, 1); } @endphp
  <a href="https://wa.me/{{ $wa }}?text={{ rawurlencode('Hello ' . $order->customer_name . ', this is ' . setting('site_name') . ' about your order #' . $order->order_number . '.') }}" target="_blank" rel="noopener" class="btn btn--wa"><i class="fa-brands fa-whatsapp"></i> WhatsApp Customer</a>
@endsection

@section('content')
  <div class="form-layout">
    <div>
      <div class="panel">
        <div class="panel__head"><h2>Items</h2><span class="status status--{{ $order->status }}">{{ $order->statusLabel() }}</span></div>
        <div class="table-wrap">
          <table class="table">
            <thead><tr><th>Book</th><th class="num">Price</th><th class="num">Qty</th><th class="num">Total</th></tr></thead>
            <tbody>
              @foreach ($order->items as $item)
                <tr>
                  <td>
                    @if ($item->book)<a href="{{ route('admin.books.edit', $item->book_id) }}">{{ $item->title }}</a>@else{{ $item->title }} <small class="muted">(deleted)</small>@endif
                    <br><small class="muted">{{ \App\Models\Book::CONDITIONS[$item->condition] ?? $item->condition }}</small>
                  </td>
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
      </div>

      <div class="grid-2">
        <div class="panel">
          <h2>Customer</h2>
          <p><strong>{{ $order->customer_name }}</strong><br>
            <a href="tel:{{ $order->phone }}">{{ $order->phone }}</a><br>
            <a href="mailto:{{ $order->email }}">{{ $order->email }}</a></p>
          @if ($order->user)
            <p><a href="{{ route('admin.customers.show', $order->user) }}">Registered customer &rarr;</a></p>
          @else
            <p class="muted">Guest checkout</p>
          @endif
        </div>
        <div class="panel">
          <h2>Delivery address</h2>
          <p>{{ $order->address }}<br>{{ $order->city }}<br>{{ $order->district }} {{ $order->postal_code }}</p>
          @if ($order->notes)<p><strong>Customer note:</strong><br>{!! nl2br(e($order->notes)) !!}</p>@endif
        </div>
      </div>
    </div>

    <div class="form-side">
      <form method="POST" action="{{ route('admin.orders.update', $order->id) }}" class="panel">
        @csrf @method('PUT')
        <h2>Update order</h2>
        <p class="muted small">Placed {{ $order->created_at->format('d M Y, h:i A') }} · {{ $order->paymentMethodLabel() }}</p>
        <div class="field">
          <label for="status">Order status</label>
          <select id="status" name="status" {{ $order->status === 'cancelled' ? 'disabled' : '' }}>
            @foreach (\App\Models\Order::STATUSES as $k => $l)
              <option value="{{ $k }}" {{ $order->status === $k ? 'selected' : '' }}>{{ $l }}</option>
            @endforeach
          </select>
          @if ($order->status === 'cancelled')
            <input type="hidden" name="status" value="cancelled">
            <small class="muted">Cancelled orders cannot be reopened.</small>
          @else
            <small class="muted">Cancelling returns the items to stock.</small>
          @endif
        </div>
        <div class="field">
          <label for="payment_status">Payment status</label>
          <select id="payment_status" name="payment_status">
            @foreach (\App\Models\Order::PAYMENT_STATUSES as $k => $l)
              <option value="{{ $k }}" {{ $order->payment_status === $k ? 'selected' : '' }}>{{ $l }}</option>
            @endforeach
          </select>
        </div>
        <div class="field">
          <label for="tracking_number">Courier tracking number</label>
          <input id="tracking_number" name="tracking_number" maxlength="100" value="{{ old('tracking_number', $order->tracking_number) }}">
        </div>
        <div class="field">
          <label for="admin_note">Private note</label>
          <textarea id="admin_note" name="admin_note" rows="3" maxlength="2000">{{ old('admin_note', $order->admin_note) }}</textarea>
        </div>
        <label class="check"><input type="checkbox" name="notify" value="1" checked> Email the customer if the status changes</label>
        <button type="submit" class="btn btn--primary btn--block"><i class="fa-solid fa-floppy-disk"></i> Save</button>
      </form>
    </div>
  </div>
@endsection
