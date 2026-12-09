@extends('layouts.app')

@section('title', $title)

@section('content')
  @include('partials.page-hero', ['title' => $title, 'crumbs' => [$title => null]])
  <section class="container policy">
    <div class="card prose">
      @yield('policy')
      <p class="muted small">Last updated: {{ $updated ?? '1 December 2026' }}. Questions? Contact us at {{ setting('email') }} or {{ setting('phone') }}.</p>
    </div>
  </section>
@endsection
