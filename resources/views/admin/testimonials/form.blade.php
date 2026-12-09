@extends('admin.layout')

@section('title', $testimonial->exists ? 'Edit Review' : 'Add Review')

@section('content')
  <form method="POST" action="{{ $testimonial->exists ? route('admin.testimonials.update', $testimonial) : route('admin.testimonials.store') }}" class="panel narrow">
    @csrf
    @if ($testimonial->exists) @method('PUT') @endif
    <div class="form-grid">
      <div class="field">
        <label for="name">Customer name *</label>
        <input id="name" name="name" required maxlength="100" value="{{ old('name', $testimonial->name) }}">
      </div>
      <div class="field">
        <label for="location">Location</label>
        <input id="location" name="location" maxlength="100" value="{{ old('location', $testimonial->location) }}" placeholder="e.g. Colombo">
      </div>
    </div>
    <div class="field">
      <label for="message">Review *</label>
      <textarea id="message" name="message" rows="4" required maxlength="1000">{{ old('message', $testimonial->message) }}</textarea>
    </div>
    <div class="form-grid">
      <div class="field">
        <label for="rating">Rating</label>
        <select id="rating" name="rating">
          @for ($i = 5; $i >= 1; $i--)
            <option value="{{ $i }}" {{ (int) old('rating', $testimonial->rating) === $i ? 'selected' : '' }}>{{ $i }} star{{ $i > 1 ? 's' : '' }}</option>
          @endfor
        </select>
      </div>
      <div class="field">
        <label for="sort_order">Sort order</label>
        <input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $testimonial->sort_order ?? 0) }}">
      </div>
    </div>
    <input type="hidden" name="is_active" value="0">
    <label class="check"><input type="checkbox" name="is_active" value="1" {{ old('is_active', $testimonial->is_active) ? 'checked' : '' }}> Show on homepage</label>
    <div class="form-actions">
      <a href="{{ route('admin.testimonials.index') }}" class="btn btn--ghost">Cancel</a>
      <button type="submit" class="btn btn--primary">Save</button>
    </div>
  </form>
@endsection
