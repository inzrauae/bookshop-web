@extends('admin.layout')

@section('title', $category->exists ? 'Edit Category' : 'Add Category')

@section('content')
  <form method="POST" action="{{ $category->exists ? route('admin.categories.update', $category->id) : route('admin.categories.store') }}" class="panel narrow">
    @csrf
    @if ($category->exists) @method('PUT') @endif
    <div class="field">
      <label for="name">Name *</label>
      <input id="name" name="name" required maxlength="100" value="{{ old('name', $category->name) }}">
    </div>
    <div class="field">
      <label for="icon">Icon <small class="muted">(Font Awesome class)</small></label>
      <div class="icon-input"><i class="{{ old('icon', $category->icon) }}" data-icon-preview></i><input id="icon" name="icon" maxlength="60" value="{{ old('icon', $category->icon) }}" data-icon-input></div>
      <small class="muted">Examples: fa-solid fa-book, fa-solid fa-mosque, fa-solid fa-children, fa-solid fa-flask. Browse icons at fontawesome.com/icons.</small>
    </div>
    <div class="field">
      <label for="description">Description</label>
      <textarea id="description" name="description" rows="3" maxlength="1000">{{ old('description', $category->description) }}</textarea>
    </div>
    <div class="form-grid">
      <div class="field">
        <label for="sort_order">Sort order</label>
        <input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $category->sort_order ?? 0) }}">
      </div>
      <div class="field">
        <label for="slug">URL slug</label>
        <input id="slug" name="slug" maxlength="120" value="{{ old('slug', $category->slug) }}" placeholder="auto">
      </div>
    </div>
    <input type="hidden" name="is_active" value="0">
    <label class="check"><input type="checkbox" name="is_active" value="1" {{ old('is_active', $category->is_active) ? 'checked' : '' }}> Visible in shop</label>
    <div class="form-actions">
      <a href="{{ route('admin.categories.index') }}" class="btn btn--ghost">Cancel</a>
      <button type="submit" class="btn btn--primary">Save</button>
    </div>
  </form>
@endsection
