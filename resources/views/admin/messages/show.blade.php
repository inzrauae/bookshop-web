@extends('admin.layout')

@section('title', 'Message')

@section('content')
  <div class="panel narrow">
    <p><strong>{{ $message->name }}</strong> &lt;<a href="mailto:{{ $message->email }}">{{ $message->email }}</a>&gt;@if ($message->phone) · <a href="tel:{{ $message->phone }}">{{ $message->phone }}</a>@endif</p>
    <p class="muted small">{{ $message->created_at->format('d M Y, h:i A') }}</p>
    @if ($message->subject)<h2>{{ $message->subject }}</h2>@endif
    <div class="message-body">{!! nl2br(e($message->message)) !!}</div>
    <div class="form-actions">
      <a href="{{ route('admin.messages.index') }}" class="btn btn--ghost"><i class="fa-solid fa-arrow-left"></i> Back</a>
      <a href="mailto:{{ $message->email }}?subject={{ rawurlencode('Re: ' . ($message->subject ?: 'Your message')) }}" class="btn btn--primary"><i class="fa-solid fa-reply"></i> Reply by email</a>
      <form method="POST" action="{{ route('admin.messages.destroy', $message) }}" data-confirm="Delete this message?">
        @csrf @method('DELETE')
        <button type="submit" class="btn btn--danger"><i class="fa-solid fa-trash"></i> Delete</button>
      </form>
    </div>
  </div>
@endsection
