@extends('layouts.app')

@section('inline_errors', '1')

@section('content')
  <section class="container auth">
    <div class="auth__card card">
      <div class="auth__head">
        <img src="{{ asset('images/logo-emblem.png') }}" alt="" width="64" height="64">
        <h1>@yield('heading')</h1>
        <p>@yield('subheading')</p>
      </div>
      @yield('form')
    </div>
  </section>
@endsection
