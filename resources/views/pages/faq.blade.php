@extends('layouts.app')

@section('title', 'Frequently Asked Questions')

@section('content')
  @include('partials.page-hero', ['title' => 'Frequently Asked Questions', 'crumbs' => ['FAQ' => null]])
  <section class="faq container">
    <div class="faq__intro">
      <p class="kicker">GOT QUESTIONS?</p>
      <h2>We're here to help</h2>
      <p>Can't find your answer? Call or message us on WhatsApp — we usually reply within minutes during opening hours.</p>
      <div class="faq__contact">
        <a href="{{ tel_link() }}"><i class="fa-solid fa-phone"></i> {{ setting('phone') }}</a>
        <a href="{{ whatsapp_link() }}" target="_blank" rel="noopener"><i class="fa-brands fa-whatsapp"></i> Chat on WhatsApp</a>
      </div>
    </div>
    <div class="faq__list">
      @include('pages._faq-items')
    </div>
  </section>
@endsection
