@extends('admin.layout')

@section('title', 'Messages')

@section('content')
  <div class="panel">
    @if ($messages->isEmpty())
      <div class="empty"><i class="fa-solid fa-envelope-open"></i><p>No messages yet.</p></div>
    @else
      <div class="table-wrap">
        <table class="table">
          <thead><tr><th>From</th><th>Subject</th><th>Received</th><th></th></tr></thead>
          <tbody>
            @foreach ($messages as $m)
              <tr class="{{ $m->is_read ? '' : 'unread' }}">
                <td><a href="{{ route('admin.messages.show', $m) }}"><strong>{{ $m->name }}</strong></a><br><small class="muted">{{ $m->email }}</small></td>
                <td>{{ $m->subject ?: \Illuminate\Support\Str::limit($m->message, 60) }}</td>
                <td>{{ $m->created_at->diffForHumans() }}</td>
                <td class="actions">
                  <a href="{{ route('admin.messages.show', $m) }}" class="icon" title="Open"><i class="fa-solid fa-envelope-open-text"></i></a>
                  <form method="POST" action="{{ route('admin.messages.destroy', $m) }}" data-confirm="Delete this message?">
                    @csrf @method('DELETE')
                    <button type="submit" class="icon icon--danger" title="Delete"><i class="fa-solid fa-trash"></i></button>
                  </form>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      {{ $messages->links() }}
    @endif
  </div>
@endsection
