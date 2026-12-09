<dl class="totals">
  <dt>Subtotal</dt><dd>{{ lkr($totals['subtotal']) }}</dd>
  <dt>Delivery</dt><dd>{!! $totals['shipping'] > 0 ? e(lkr($totals['shipping'])) : '<span class="free">FREE</span>' !!}</dd>
  <dt class="totals__grand">Total</dt><dd class="totals__grand">{{ lkr($totals['total']) }}</dd>
</dl>
