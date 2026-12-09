@extends('pages._policy', ['title' => 'Shipping & Returns'])

@section('policy')
  <h2>Delivery</h2>
  <ul>
    <li>We deliver to all 25 districts in Sri Lanka.</li>
    <li>Delivery fee: <strong>{{ lkr(setting('shipping_fee')) }}</strong> per order. Orders of <strong>{{ lkr(setting('free_shipping_threshold')) }}</strong> or more ship <strong>free</strong>.</li>
    <li>Colombo and suburbs: usually 1–2 working days. Other areas: usually 2–4 working days.</li>
    <li>We will call or message you to confirm your order before dispatch.</li>
  </ul>
  <h2>Payment</h2>
  <ul>
    <li><strong>Cash on Delivery</strong> — pay the courier when your parcel arrives.</li>
    <li><strong>Bank Transfer</strong> — orders are dispatched once your payment is confirmed. Please use your order number as the reference.</li>
  </ul>
  <h2>Used &amp; bargain books</h2>
  <p>Used and bargain books are described honestly in their condition notes. Minor signs of age or previous ownership that match the description are not considered defects. Ask us for photos before ordering if you are unsure.</p>
  <h2>Damaged or wrong items</h2>
  <p>If your book arrives damaged, or you received the wrong item, contact us within <strong>7 days</strong> of delivery with your order number and a photo. We will arrange a replacement or a full refund.</p>
  <h2>Returns</h2>
  <p>Because many of our books are single copies, we cannot accept returns for change of mind. Items that do not match their description can be returned within 7 days for a refund.</p>
  <h2>Cancellations</h2>
  <p>You can cancel a pending order from your account or by contacting us. Orders already dispatched cannot be cancelled.</p>
@endsection
