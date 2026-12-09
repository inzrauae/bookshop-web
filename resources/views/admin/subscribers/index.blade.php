@extends('admin.layout')

@section('title', 'Newsletter Subscribers')
@section('actions')
  <a href="{{ route('admin.subscribers.export') }}" class="btn btn--ghost"><i class="fa-solid fa-file-csv"></i> Export CSV</a>
@endsection

@section('content')
  <div class="panel">
    @if ($subscribers->isEmpty())
      <div class="empty"><i class="fa-solid fa-paper-plane"></i><p>No subscribers yet.</p></div>
    @else
      <div class="table-wrap">
        <table class="table">
          <thead><tr><th>Email</th><th>Subscribed</th><th></th></tr></thead>
          <tbody>
            @foreach ($subscribers as $s)
              <tr>
                <td>{{ $s->email }}</td>
                <td>{{ $s->created_at->format('d M Y') }}</td>
                <td class="actions">
                  <form method="POST" action="{{ route('admin.subscribers.destroy', $s) }}" data-confirm="Remove this subscriber?">
                    @csrf @method('DELETE')
                    <button type="submit" class="icon icon--danger" title="Remove"><i class="fa-solid fa-trash"></i></button>
                  </form>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      {{ $subscribers->links() }}
    @endif
  </div>
@endsection
