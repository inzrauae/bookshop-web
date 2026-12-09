@extends('emails._layout')

@section('body')
  <h2 style="margin:0 0 10px;color:#114750;">New website message</h2>
  <p><strong>From:</strong> {{ $msg->name }} &lt;{{ $msg->email }}&gt;@if ($msg->phone) · {{ $msg->phone }}@endif</p>
  @if ($msg->subject)<p><strong>Subject:</strong> {{ $msg->subject }}</p>@endif
  <div style="background:#fbf6ec;padding:14px;border-radius:6px;white-space:pre-line;">{{ $msg->message }}</div>
@endsection
