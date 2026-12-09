@extends('pages._policy', ['title' => 'Privacy Policy'])

@section('policy')
  <p>{{ setting('site_name') }} respects your privacy. This policy explains what information we collect and how we use it.</p>
  <h2>What we collect</h2>
  <ul>
    <li>Your name, phone number, email and delivery address when you place an order or create an account.</li>
    <li>Messages you send us through the contact form, email or WhatsApp.</li>
    <li>Your email address if you subscribe to our newsletter.</li>
  </ul>
  <h2>How we use it</h2>
  <ul>
    <li>To process, deliver and support your orders.</li>
    <li>To answer your questions and book requests.</li>
    <li>To send you news about new arrivals and offers, only if you subscribed. You can unsubscribe at any time by contacting us.</li>
  </ul>
  <h2>Sharing</h2>
  <p>We never sell your personal information. We share your name, phone number and address only with our delivery partners so they can deliver your order.</p>
  <h2>Cookies</h2>
  <p>We use essential cookies to keep your cart and login session working. We do not use advertising cookies.</p>
  <h2>Your rights</h2>
  <p>You can view and update your details from your account page, or ask us to delete your account and data by contacting us.</p>
@endsection
