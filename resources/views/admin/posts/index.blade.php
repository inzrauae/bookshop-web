@extends('admin.layout')

@section('title', 'Blog Posts')
@section('actions')
  <a href="{{ route('admin.posts.create') }}" class="btn btn--primary"><i class="fa-solid fa-plus"></i> New Post</a>
@endsection

@section('content')
  <div class="panel">
    @if ($posts->isEmpty())
      <div class="empty"><i class="fa-solid fa-newspaper"></i><p>No posts yet.</p></div>
    @else
      <div class="table-wrap">
        <table class="table">
          <thead><tr><th>Title</th><th>Published</th><th>Status</th><th></th></tr></thead>
          <tbody>
            @foreach ($posts as $p)
              <tr>
                <td><a href="{{ route('admin.posts.edit', $p->id) }}"><strong>{{ $p->title }}</strong></a></td>
                <td>{{ $p->published_at?->format('d M Y') ?? '—' }}</td>
                <td>@if ($p->is_published)<span class="badge badge--green">Published</span>@else<span class="badge">Draft</span>@endif</td>
                <td class="actions">
                  @if ($p->is_published)<a href="{{ route('blog.show', $p) }}" target="_blank" class="icon" title="View"><i class="fa-solid fa-eye"></i></a>@endif
                  <a href="{{ route('admin.posts.edit', $p->id) }}" class="icon" title="Edit"><i class="fa-solid fa-pen"></i></a>
                  <form method="POST" action="{{ route('admin.posts.destroy', $p->id) }}" data-confirm="Delete this post?">
                    @csrf @method('DELETE')
                    <button type="submit" class="icon icon--danger" title="Delete"><i class="fa-solid fa-trash"></i></button>
                  </form>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      {{ $posts->links() }}
    @endif
  </div>
@endsection
