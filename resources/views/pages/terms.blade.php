@extends('pages._policy', ['title' => 'Terms & Conditions'])

@section('policy')
  <p>By using this website and placing an order with {{ setting('site_name') }}, you agree to the following terms.</p>
  <h2>Orders</h2>
  <p>All orders are subject to availability and confirmation. Many of our used and bargain books are single copies; if an item becomes unavailable we will contact you and offer an alternative or a refund.</p>
  <h2>Prices</h2>
  <p>All prices are in Sri Lankan Rupees (LKR). We do our best to keep prices accurate; if a pricing error occurs we will contact you before processing your order.</p>
  <h2>Condition descriptions</h2>
  <p>Used and bargain books are graded honestly. Photos of a specific copy are available on request before purchase.</p>
  <h2>Delivery and returns</h2>
  <p>Please see our <a href="{{ route('pages.shipping') }}" class="text-link">Shipping &amp; Returns</a> policy.</p>
  <h2>Accounts</h2>
  <p>You are responsible for keeping your account password safe. Contact us immediately if you suspect unauthorised use.</p>
  <h2>Changes</h2>
  <p>We may update these terms from time to time. The version published on this page applies to your order.</p>
@endsection
