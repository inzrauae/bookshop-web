@php
  $faqs = [
    ['How long does delivery take?', 'Orders within Colombo usually arrive in 1–2 working days, and islandwide orders in 2–4 working days. We will contact you to confirm your order before dispatch.'],
    ['What do "New", "Used" and "Bargain" mean?', 'New books are brand new copies. Used books are pre-loved copies that we inspect page by page and describe honestly in the condition note. Bargain books are overstock, remainders or gently used copies sold at special prices.'],
    ['How much is delivery?', 'Delivery is ' . lkr(setting('shipping_fee')) . ' islandwide, and free for orders of ' . lkr(setting('free_shipping_threshold')) . ' or more.'],
    ['Do you offer Cash on Delivery?', 'Yes. You can pay cash on delivery, or by bank transfer. Bank details are shown at checkout and on your order confirmation.'],
    ['Do you sell rare or out-of-print books?', 'Yes — rare, collectable and out-of-print titles are our speciality after more than four decades of collecting. Browse the Rare & Out-of-Print category, or send us the title on WhatsApp at ' . setting('phone') . ' and we will check our collection.'],
    ['Can I order a book that isn\'t listed?', 'Yes! Send us the title or author on WhatsApp at ' . setting('phone') . ' and we will do our best to source it for you.'],
    ['What if my book arrives damaged?', 'Contact us within 7 days with a photo and we will replace it or issue a refund — no hassle.'],
    ['Can I see photos of a used copy before buying?', 'Of course. Message us on WhatsApp with the book title and we will send you photos of the exact copy.'],
    ['Do you hold pop-up book sales?', 'Yes. We regularly hold pop-up book sales in and around Colombo. The next sale is announced on our homepage — or message us on WhatsApp to be told about it.'],
    ['Do I need an account to order?', 'No. You can check out as a guest. Creating an account lets you track orders, save a wishlist and check out faster next time.'],
    ['Can I cancel my order?', 'Pending orders can be cancelled from your account page, or by contacting us. Once an order has been dispatched it can no longer be cancelled.'],
  ];
  $faqs = isset($limit) ? array_slice($faqs, 0, $limit) : $faqs;
@endphp
@foreach ($faqs as $i => [$q, $a])
  <details {{ $i === 0 ? 'open' : '' }}>
    <summary>{{ $q }}</summary>
    <p>{{ $a }}</p>
  </details>
@endforeach
