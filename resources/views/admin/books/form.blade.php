@extends('admin.layout')

@section('title', $book->exists ? 'Edit Book' : 'Add Book')
@section('actions')
  @if ($book->exists)
    <a href="{{ route('shop.show', $book) }}" target="_blank" class="btn btn--ghost"><i class="fa-solid fa-eye"></i> View</a>
    <a href="{{ route('admin.books.create') }}" class="btn btn--primary"><i class="fa-solid fa-plus"></i> Add Another</a>
  @endif
@endsection

@section('content')
  <form method="POST" action="{{ $book->exists ? route('admin.books.update', $book->id) : route('admin.books.store') }}" enctype="multipart/form-data" class="form-layout">
    @csrf
    @if ($book->exists) @method('PUT') @endif

    <div class="panel">
      <h2>Book details</h2>
      <div class="form-grid">
        <div class="field field--full">
          <label for="title">Title *</label>
          <input id="title" name="title" required maxlength="200" value="{{ old('title', $book->title) }}">
        </div>
        <div class="field">
          <label for="author">Author</label>
          <input id="author" name="author" maxlength="150" value="{{ old('author', $book->author) }}">
        </div>
        <div class="field">
          <label for="category_id">Category</label>
          <select id="category_id" name="category_id">
            <option value="">— None —</option>
            @foreach ($categories as $c)
              <option value="{{ $c->id }}" {{ (string) old('category_id', $book->category_id) === (string) $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
            @endforeach
          </select>
        </div>
        <div class="field">
          <label for="publisher">Publisher</label>
          <input id="publisher" name="publisher" maxlength="150" value="{{ old('publisher', $book->publisher) }}">
        </div>
        <div class="field">
          <label for="isbn">ISBN</label>
          <input id="isbn" name="isbn" maxlength="30" value="{{ old('isbn', $book->isbn) }}">
        </div>
        <div class="field">
          <label for="language">Language</label>
          <input id="language" name="language" maxlength="50" value="{{ old('language', $book->language) }}" list="langs">
          <datalist id="langs"><option>English</option><option>Sinhala</option><option>Tamil</option><option>Arabic</option><option>Urdu</option></datalist>
        </div>
        <div class="field">
          <label for="format">Format</label>
          <input id="format" name="format" maxlength="50" value="{{ old('format', $book->format) }}" list="formats" placeholder="Paperback">
          <datalist id="formats"><option>Paperback</option><option>Hardcover</option><option>Board book</option><option>Box set</option></datalist>
        </div>
        <div class="field">
          <label for="pages">Pages</label>
          <input id="pages" name="pages" type="number" min="1" value="{{ old('pages', $book->pages) }}">
        </div>
        <div class="field field--full">
          <label for="description">Description</label>
          <textarea id="description" name="description" rows="8" maxlength="20000">{{ old('description', $book->description) }}</textarea>
          <small class="muted">Leave a blank line between paragraphs.</small>
        </div>
      </div>
    </div>

    <div class="form-side">
      <div class="panel">
        <h2>Price &amp; stock</h2>
        <div class="field">
          <label for="condition">Condition *</label>
          <select id="condition" name="condition" required>
            @foreach (\App\Models\Book::CONDITIONS as $k => $l)
              <option value="{{ $k }}" {{ old('condition', $book->condition) === $k ? 'selected' : '' }}>{{ $l }}</option>
            @endforeach
          </select>
        </div>
        <div class="field">
          <label for="condition_note">Condition note</label>
          <input id="condition_note" name="condition_note" maxlength="200" value="{{ old('condition_note', $book->condition_note) }}" placeholder="e.g. Very good — light shelf wear">
        </div>
        <div class="field">
          <label for="price">Selling price (LKR) *</label>
          <input id="price" name="price" type="number" min="0" step="1" required value="{{ old('price', $book->price) }}">
        </div>
        <div class="field">
          <label for="compare_price">Original price (LKR)</label>
          <input id="compare_price" name="compare_price" type="number" min="0" step="1" value="{{ old('compare_price', $book->compare_price) }}">
          <small class="muted">Shown crossed out when higher than the selling price.</small>
        </div>
        <div class="field">
          <label for="stock">Copies in stock *</label>
          <input id="stock" name="stock" type="number" min="0" step="1" required value="{{ old('stock', $book->stock) }}">
        </div>
      </div>

      <div class="panel">
        <h2>Cover photo</h2>
        <div class="img-preview" data-preview>
          @if ($book->imageUrl())<img src="{{ $book->imageUrl() }}" alt="">@else<span><i class="fa-regular fa-image"></i> No photo — a styled cover will be generated</span>@endif
        </div>
        <input type="file" name="image" accept="image/jpeg,image/png,image/webp" data-preview-input>
        <small class="muted">JPG, PNG or WebP, max 4 MB. Portrait photos look best.</small>
        @if ($book->image)
          <label class="check"><input type="checkbox" name="remove_image" value="1"> Remove current photo</label>
        @endif
      </div>

      <div class="panel">
        <h2>Visibility</h2>
        <input type="hidden" name="is_active" value="0">
        <label class="check"><input type="checkbox" name="is_active" value="1" {{ old('is_active', $book->is_active) ? 'checked' : '' }}> Visible in shop</label>
        <input type="hidden" name="is_featured" value="0">
        <label class="check"><input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $book->is_featured) ? 'checked' : '' }}> Featured</label>
        <input type="hidden" name="is_bestseller" value="0">
        <label class="check"><input type="checkbox" name="is_bestseller" value="1" {{ old('is_bestseller', $book->is_bestseller) ? 'checked' : '' }}> Best seller (shown on homepage)</label>
        <div class="field">
          <label for="slug">URL slug</label>
          <input id="slug" name="slug" maxlength="200" value="{{ old('slug', $book->slug) }}" placeholder="auto-generated from title">
        </div>
      </div>

      <button type="submit" class="btn btn--primary btn--block"><i class="fa-solid fa-floppy-disk"></i> {{ $book->exists ? 'Save Changes' : 'Add Book' }}</button>
    </div>
  </form>
@endsection
