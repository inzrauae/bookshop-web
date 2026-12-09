@extends('admin.layout')

@section('title', 'Customer Reviews')
@section('actions')
  <a href="{{ route('admin.testimonials.create') }}" class="btn btn--primary"><i class="fa-solid fa-plus"></i> Add Review</a>
@endsection

@section('content')
  <div class="alert alert--info"><i class="fa-solid fa-circle-info"></i> Only publish real reviews from real customers (with their permission). Delete any sample reviews before going live.</div>
  <div class="panel">
    @if ($testimonials->isEmpty())
      <div class="empty"><i class="fa-solid fa-star"></i><p>No reviews yet. The reviews section is hidden on the homepage until you add one.</p></div>
    @else
      <div class="table-wrap">
        <table class="table">
          <thead><tr><th>Customer</th><th>Review</th><th>Rating</th><th>Status</th><th></th></tr></thead>
          <tbody>
            @foreach ($testimonials as $t)
              <tr>
                <td><strong>{{ $t->name }}</strong><br><small class="muted">{{ $t->location }}</small></td>
                <td>{{ \Illuminate\Support\Str::limit($t->message, 90) }}</td>
                <td class="stars-cell">@for ($i = 1; $i <= 5; $i++)<i class="{{ $i <= $t->rating ? 'fa-solid' : 'fa-regular' }} fa-star"></i>@endfor</td>
                <td>@if ($t->is_active)<span class="badge badge--green">Shown</span>@else<span class="badge">Hidden</span>@endif</td>
                <td class="actions">
                  <a href="{{ route('admin.testimonials.edit', $t) }}" class="icon" title="Edit"><i class="fa-solid fa-pen"></i></a>
                  <form method="POST" action="{{ route('admin.testimonials.destroy', $t) }}" data-confirm="Delete this review?">
                    @csrf @method('DELETE')
                    <button type="submit" class="icon icon--danger" title="Delete"><i class="fa-solid fa-trash"></i></button>
                  </form>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @endif
  </div>
@endsection
