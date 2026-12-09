@extends('admin.layout')

@section('title', $book->exists ? 'Edit Book' : 'Add Book')
@if ($book->exists)
  @section('title_badge')
    <span class="status-pill {{ $book->is_active ? 'status-pill--online' : 'status-pill--hidden' }}">{{ $book->is_active ? 'Online' : 'Hidden' }}</span>
  @endsection
@endif
@section('actions')
  @if ($book->exists)
    <a href="{{ route('shop.show', $book) }}" target="_blank" rel="noopener" class="btn btn--view"><i class="fa-solid fa-eye"></i> View Product</a>
    <a href="{{ route('admin.books.create') }}" class="btn btn--ghost"><i class="fa-solid fa-plus"></i> Add Another</a>
  @endif
@endsection

@include('admin.partials.rich-editor-assets')

@section('content')
  @php
    $saleStart = old('sale_starts_at', $book->sale_starts_at?->format('Y-m-d'));
    $saleEnd = old('sale_ends_at', $book->sale_ends_at?->format('Y-m-d'));
    $tagValue = old('tags', $book->exists ? $book->tags->pluck('name')->implode(', ') : '');
  @endphp
  <form method="POST" action="{{ $book->exists ? route('admin.books.update', $book->id) : route('admin.books.store') }}" enctype="multipart/form-data" class="form-layout" id="bookForm">
    @csrf
    @if ($book->exists) @method('PUT') @endif

    <div class="form-main">
      <div class="panel">
        <h2>Book details</h2>
        <div class="form-grid">
          <div class="field field--full">
            <label for="title">Title *</label>
            <input id="title" name="title" required maxlength="200" value="{{ old('title', $book->title) }}" placeholder="e.g. Play Dead by Harlan Coben">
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
          <div class="field field--full">
            <label for="tags">Tags</label>
            <input id="tags" name="tags" maxlength="1000" value="{{ $tagValue }}" placeholder="Select or type product tags" list="tagList" data-tags autocomplete="off">
            <datalist id="tagList">
              @foreach ($allTags as $t)<option value="{{ $t }}">@endforeach
            </datalist>
            <small class="muted">Press Enter or comma after each tag, e.g. crime, thriller, Harlan Coben. Customers can click a tag to see similar books.</small>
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
        </div>
      </div>

      <div class="panel">
        <h2>Short description</h2>
        <div class="field">
          <label for="short_description" class="sr-only">Short description</label>
          <textarea id="short_description" name="short_description" rows="6" data-rich>{{ old('short_description', $book->shortDescriptionHtml()) }}</textarea>
          <small class="muted">Shown beside the price on the book page, e.g. edition, signed copy, condition details.</small>
        </div>
      </div>

      <div class="panel">
        <h2>Description</h2>
        <div class="field">
          <label for="description" class="sr-only">Description</label>
          <textarea id="description" name="description" rows="10" data-rich>{{ old('description', $book->descriptionHtml()) }}</textarea>
          <small class="muted">The full story of the book, shown under "About this book".</small>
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
          <input id="condition_note" name="condition_note" maxlength="200" value="{{ old('condition_note', $book->condition_note) }}" placeholder="e.g. Used — Good">
        </div>
        <div class="field">
          <label for="price">Price *</label>
          <div class="input-prefix"><span>LKR</span><input id="price" name="price" type="number" min="0" step="1" required value="{{ old('price', $book->price) }}"></div>
        </div>
        <div class="field">
          <div class="label-row">
            <label for="sale_price">Discounted price</label>
            <button type="button" class="link-btn" data-schedule-toggle aria-expanded="{{ $saleStart || $saleEnd ? 'true' : 'false' }}" aria-controls="saleSchedule">{{ $saleStart || $saleEnd ? 'Cancel schedule' : 'Schedule' }}</button>
          </div>
          <div class="input-prefix"><span>LKR</span><input id="sale_price" name="sale_price" type="number" min="0" step="1" value="{{ old('sale_price', $book->sale_price) }}" placeholder="0"></div>
          <div class="schedule" id="saleSchedule" {{ $saleStart || $saleEnd ? '' : 'hidden' }}>
            <div class="field">
              <label for="sale_starts_at">From</label>
              <input id="sale_starts_at" name="sale_starts_at" type="date" value="{{ $saleStart }}">
            </div>
            <div class="field">
              <label for="sale_ends_at">To</label>
              <input id="sale_ends_at" name="sale_ends_at" type="date" value="{{ $saleEnd }}">
            </div>
          </div>
          @if ($book->exists && $book->isOnSale())
            <small class="ok-note"><i class="fa-solid fa-circle-check"></i> On sale now{{ $book->sale_ends_at ? ' until ' . $book->sale_ends_at->format('j M Y') : '' }}</small>
          @elseif ($book->exists && $book->saleIsScheduled())
            <small class="muted"><i class="fa-regular fa-clock"></i> Sale starts {{ $book->sale_starts_at->format('j M Y') }}</small>
          @else
            <small class="muted">Leave empty for no discount. Without a schedule the discount stays on until you remove it.</small>
          @endif
        </div>
        <div class="field">
          <label for="compare_price">RRP / original new price</label>
          <div class="input-prefix"><span>LKR</span><input id="compare_price" name="compare_price" type="number" min="0" step="1" value="{{ old('compare_price', $book->compare_price) }}"></div>
          <small class="muted">Optional. Shown crossed out, e.g. the new-book price for a used copy.</small>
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
        <label class="check"><input type="checkbox" name="is_active" value="1" {{ old('is_active', $book->is_active) ? 'checked' : '' }}> Online (visible in shop)</label>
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
