@extends('admin.layout')

@section('title', 'Books')
@section('actions')
  <a href="{{ route('admin.books.create') }}" class="btn btn--primary"><i class="fa-solid fa-plus"></i> Add Book</a>
@endsection

@section('content')
  <form method="GET" class="filters panel">
    <input type="search" name="q" value="{{ request('q') }}" placeholder="Search title, author, ISBN…">
    <select name="category">
      <option value="">All categories</option>
      @foreach ($categories as $c)
        <option value="{{ $c->id }}" {{ (string) request('category') === (string) $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
      @endforeach
    </select>
    <select name="condition">
      <option value="">All conditions</option>
      @foreach (\App\Models\Book::CONDITIONS as $k => $l)
        <option value="{{ $k }}" {{ request('condition') === $k ? 'selected' : '' }}>{{ $l }}</option>
      @endforeach
    </select>
    <select name="stock">
      <option value="">Any stock</option>
      <option value="low" {{ request('stock') === 'low' ? 'selected' : '' }}>Low (1–2)</option>
      <option value="out" {{ request('stock') === 'out' ? 'selected' : '' }}>Sold out</option>
    </select>
    <button class="btn btn--primary" type="submit"><i class="fa-solid fa-filter"></i> Filter</button>
    @if (request()->hasAny(['q', 'category', 'condition', 'stock']))<a href="{{ route('admin.books.index') }}" class="btn btn--ghost">Reset</a>@endif
  </form>

  <div class="panel">
    @if ($books->isEmpty())
      <div class="empty"><i class="fa-solid fa-book"></i><p>No books found.</p><a href="{{ route('admin.books.create') }}" class="btn btn--primary">Add your first book</a></div>
    @else
      <div class="table-wrap">
        <table class="table">
          <thead><tr><th></th><th>Title</th><th>Category</th><th>Condition</th><th>Price</th><th>Stock</th><th>Status</th><th></th></tr></thead>
          <tbody>
            @foreach ($books as $b)
              <tr>
                <td class="thumb-cell">
                  @if ($b->imageUrl())<img src="{{ $b->imageUrl() }}" alt="" class="thumb">@else<span class="thumb thumb--gen" style="{{ $b->coverStyle() }}"><i class="fa-solid fa-book"></i></span>@endif
                </td>
                <td><a href="{{ route('admin.books.edit', $b->id) }}"><strong>{{ $b->title }}</strong></a><br><small class="muted">{{ $b->author }}</small></td>
                <td>{{ $b->category?->name ?? '—' }}</td>
                <td><span class="badge badge--{{ $b->condition }}">{{ $b->conditionLabel() }}</span></td>
                <td>{{ lkr($b->currentPrice()) }}@if ($b->wasPrice())<br><del class="muted small">{{ lkr($b->wasPrice()) }}</del>@endif
                  @if ($b->isOnSale())<br><span class="badge-sale">Sale{{ $b->sale_ends_at ? ' · ends ' . $b->sale_ends_at->format('j M') : '' }}</span>@elseif ($b->saleIsScheduled())<br><span class="muted small">Sale from {{ $b->sale_starts_at->format('j M') }}</span>@endif</td>
                <td><span class="badge {{ $b->stock <= 0 ? 'badge--red' : ($b->stock <= 2 ? 'badge--gold' : 'badge--green') }}">{{ $b->stock }}</span></td>
                <td>
                  @if ($b->is_active)<span class="badge badge--green">Visible</span>@else<span class="badge">Hidden</span>@endif
                  @if ($b->is_featured)<span class="badge badge--gold" title="Featured"><i class="fa-solid fa-star"></i></span>@endif
                  @if ($b->is_bestseller)<span class="badge badge--teal" title="Best seller"><i class="fa-solid fa-fire"></i></span>@endif
                </td>
                <td class="actions">
                  <a href="{{ route('shop.show', $b) }}" target="_blank" class="icon" title="View in shop"><i class="fa-solid fa-eye"></i></a>
                  <a href="{{ route('admin.books.edit', $b->id) }}" class="icon" title="Edit"><i class="fa-solid fa-pen"></i></a>
                  <form method="POST" action="{{ route('admin.books.destroy', $b->id) }}" data-confirm="Delete “{{ $b->title }}”? This cannot be undone.">
                    @csrf @method('DELETE')
                    <button type="submit" class="icon icon--danger" title="Delete"><i class="fa-solid fa-trash"></i></button>
                  </form>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      {{ $books->links() }}
    @endif
  </div>
@endsection
