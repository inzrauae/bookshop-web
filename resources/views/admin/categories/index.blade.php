@extends('admin.layout')

@section('title', 'Categories')
@section('actions')
  <a href="{{ route('admin.categories.create') }}" class="btn btn--primary"><i class="fa-solid fa-plus"></i> Add Category</a>
@endsection

@section('content')
  <div class="panel">
    @if ($categories->isEmpty())
      <div class="empty"><i class="fa-solid fa-layer-group"></i><p>No categories yet.</p></div>
    @else
      <div class="table-wrap">
        <table class="table">
          <thead><tr><th>Icon</th><th>Name</th><th>Books</th><th>Order</th><th>Status</th><th></th></tr></thead>
          <tbody>
            @foreach ($categories as $c)
              <tr>
                <td><i class="{{ $c->icon }} cat-icon"></i></td>
                <td><strong>{{ $c->name }}</strong><br><small class="muted">/category/{{ $c->slug }}</small></td>
                <td>{{ $c->books_count }}</td>
                <td>{{ $c->sort_order }}</td>
                <td>@if ($c->is_active)<span class="badge badge--green">Visible</span>@else<span class="badge">Hidden</span>@endif</td>
                <td class="actions">
                  <a href="{{ route('admin.categories.edit', $c->id) }}" class="icon" title="Edit"><i class="fa-solid fa-pen"></i></a>
                  <form method="POST" action="{{ route('admin.categories.destroy', $c->id) }}" data-confirm="Delete “{{ $c->name }}”? Its {{ $c->books_count }} books will become uncategorised.">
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
