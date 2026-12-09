@extends('admin.layout')

@section('title', $post->exists ? 'Edit Post' : 'New Post')

@include('admin.partials.rich-editor-assets')

@section('content')
  <form method="POST" action="{{ $post->exists ? route('admin.posts.update', $post->id) : route('admin.posts.store') }}" enctype="multipart/form-data" class="form-layout">
    @csrf
    @if ($post->exists) @method('PUT') @endif
    <div class="panel">
      <div class="field">
        <label for="title">Title *</label>
        <input id="title" name="title" required maxlength="200" value="{{ old('title', $post->title) }}">
      </div>
      <div class="field">
        <label for="excerpt">Short summary</label>
        <textarea id="excerpt" name="excerpt" rows="2" maxlength="500">{{ old('excerpt', $post->excerpt) }}</textarea>
      </div>
      <div class="field">
        <label for="body">Article *</label>
        <textarea id="body" name="body" rows="16" data-rich="full">{{ old('body', $post->exists ? $post->bodyHtml() : '') }}</textarea>
        <small class="muted">Use the H2 / H3 menu for section headings, and lists and quotes to break up long text.</small>
      </div>
    </div>
    <div class="form-side">
      <div class="panel">
        <h2>Publish</h2>
        <input type="hidden" name="is_published" value="0">
        <label class="check"><input type="checkbox" name="is_published" value="1" {{ old('is_published', $post->is_published) ? 'checked' : '' }}> Published</label>
        <div class="field">
          <label for="published_at">Publish date</label>
          <input id="published_at" name="published_at" type="datetime-local" value="{{ old('published_at', $post->published_at?->format('Y-m-d\TH:i')) }}">
        </div>
        <div class="field">
          <label for="slug">URL slug</label>
          <input id="slug" name="slug" maxlength="200" value="{{ old('slug', $post->slug) }}" placeholder="auto">
        </div>
      </div>
      <div class="panel">
        <h2>Featured image</h2>
        <div class="img-preview img-preview--wide" data-preview>
          @if ($post->imageUrl())<img src="{{ $post->imageUrl() }}" alt="">@else<span><i class="fa-regular fa-image"></i> No image</span>@endif
        </div>
        <input type="file" name="image" accept="image/jpeg,image/png,image/webp" data-preview-input>
        @if ($post->image)<label class="check"><input type="checkbox" name="remove_image" value="1"> Remove image</label>@endif
      </div>
      <button type="submit" class="btn btn--primary btn--block"><i class="fa-solid fa-floppy-disk"></i> Save Post</button>
    </div>
  </form>
@endsection
