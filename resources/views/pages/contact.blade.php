@extends('layouts.app')

@section('title', 'Contact Us')
@section('inline_errors', '1')

@section('content')
  @include('partials.page-hero', ['title' => 'Contact Us', 'subtitle' => 'Questions, book requests or bulk orders — we would love to hear from you.', 'crumbs' => ['Contact' => null]])

  <section class="container contact">
    <div class="contact__info">
      <div class="contact-card"><i class="fa-solid fa-phone"></i><div><strong>Call us</strong><span><a href="{{ tel_link() }}" class="inline-link">{{ setting('phone') }}</a>@if (setting('phone2')) · <a href="{{ tel_link(setting('phone2')) }}" class="inline-link">{{ setting('phone2') }}</a>@endif</span></div></div>
      <a href="{{ whatsapp_link('Hello ' . setting('site_name') . '!') }}" target="_blank" rel="noopener" class="contact-card contact-card--wa"><i class="fa-brands fa-whatsapp"></i><div><strong>WhatsApp</strong><span>Fastest way to reach us</span></div></a>
      <a href="mailto:{{ setting('email') }}" class="contact-card"><i class="fa-solid fa-envelope"></i><div><strong>Email</strong><span>{{ setting('email') }}</span></div></a>
      @if (setting('address'))
        <div class="contact-card"><i class="fa-solid fa-location-dot"></i><div><strong>Address</strong><span>{{ setting('address') }}</span></div></div>
      @endif
      @if (setting('opening_hours'))
        <div class="contact-card"><i class="fa-solid fa-clock"></i><div><strong>Opening hours</strong><span>{{ setting('opening_hours') }}</span></div></div>
      @endif
    </div>

    <div class="card contact__form">
      <h2>Send us a message</h2>
      <form method="POST" action="{{ route('pages.contact.send') }}">
        @csrf
        <div class="hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
        <div class="form-grid">
          <div class="field">
            <label for="c_name">Your name *</label>
            <input id="c_name" name="name" type="text" required maxlength="120" value="{{ old('name', auth()->user()?->name) }}" class="@error('name') is-invalid @enderror">
            @error('name')<span class="field__error">{{ $message }}</span>@enderror
          </div>
          <div class="field">
            <label for="c_email">Email *</label>
            <input id="c_email" name="email" type="email" required maxlength="150" value="{{ old('email', auth()->user()?->email) }}" class="@error('email') is-invalid @enderror">
            @error('email')<span class="field__error">{{ $message }}</span>@enderror
          </div>
          <div class="field">
            <label for="c_phone">Phone</label>
            <input id="c_phone" name="phone" type="tel" maxlength="30" value="{{ old('phone', auth()->user()?->phone) }}">
          </div>
          <div class="field">
            <label for="c_subject">Subject</label>
            <input id="c_subject" name="subject" type="text" maxlength="150" value="{{ old('subject') }}" placeholder="Book request, order question…">
          </div>
          <div class="field field--full">
            <label for="c_message">Message *</label>
            <textarea id="c_message" name="message" rows="6" required maxlength="3000" class="@error('message') is-invalid @enderror">{{ old('message') }}</textarea>
            @error('message')<span class="field__error">{{ $message }}</span>@enderror
          </div>
        </div>
        <button type="submit" class="btn btn--teal"><i class="fa-solid fa-paper-plane"></i> Send Message</button>
      </form>
    </div>
  </section>

  @if (setting('map_embed'))
    <section class="container map">
      <iframe src="{{ setting('map_embed') }}" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Map" allowfullscreen></iframe>
    </section>
  @endif
@endsection
