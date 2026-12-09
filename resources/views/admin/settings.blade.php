@extends('admin.layout')

@section('title', 'Settings')

@section('content')
  <form method="POST" action="{{ route('admin.settings.update') }}" class="settings">
    @csrf @method('PUT')
    <div class="panel">
      <h2><i class="fa-solid fa-store"></i> Shop details</h2>
      <div class="form-grid">
        <div class="field"><label for="site_name">Shop name *</label><input id="site_name" name="site_name" required maxlength="100" value="{{ old('site_name', $s['site_name']) }}"></div>
        <div class="field"><label for="tagline">Tagline</label><input id="tagline" name="tagline" maxlength="200" value="{{ old('tagline', $s['tagline']) }}"></div>
        <div class="field field--full"><label for="tagline_sub">Sub-tagline</label><input id="tagline_sub" name="tagline_sub" maxlength="200" value="{{ old('tagline_sub', $s['tagline_sub']) }}"></div>
        <div class="field field--full"><label for="announcement">Top bar announcement</label><input id="announcement" name="announcement" maxlength="200" value="{{ old('announcement', $s['announcement']) }}"></div>
        <div class="field field--full"><label for="popup_sale">Next pop-up book sale (shown on the homepage — leave empty to hide)</label><input id="popup_sale" name="popup_sale" maxlength="300" placeholder="e.g. Sat 14 &amp; Sun 15 Dec, 9am–6pm · (venue), Colombo" value="{{ old('popup_sale', $s['popup_sale']) }}"></div>
        <div class="field field--full"><label for="about_text">About text (homepage &amp; About page)</label><textarea id="about_text" name="about_text" rows="5" maxlength="5000">{{ old('about_text', $s['about_text']) }}</textarea></div>
        <div class="field field--full"><label for="meta_description">SEO description (Google)</label><textarea id="meta_description" name="meta_description" rows="2" maxlength="300">{{ old('meta_description', $s['meta_description']) }}</textarea></div>
      </div>
    </div>

    <div class="panel">
      <h2><i class="fa-solid fa-address-book"></i> Contact</h2>
      <div class="form-grid">
        <div class="field"><label for="phone">Phone (display) *</label><input id="phone" name="phone" required maxlength="30" value="{{ old('phone', $s['phone']) }}"></div>
        <div class="field"><label for="phone2">Second phone (optional)</label><input id="phone2" name="phone2" maxlength="30" value="{{ old('phone2', $s['phone2']) }}"></div>
        <div class="field"><label for="whatsapp">WhatsApp number *</label><input id="whatsapp" name="whatsapp" required maxlength="20" value="{{ old('whatsapp', $s['whatsapp']) }}"><small class="muted">Digits only with country code, e.g. 94772831810</small></div>
        <div class="field"><label for="email">Email (receives orders &amp; messages) *</label><input id="email" name="email" type="email" required maxlength="150" value="{{ old('email', $s['email']) }}"></div>
        <div class="field"><label for="opening_hours">Opening hours</label><input id="opening_hours" name="opening_hours" maxlength="150" value="{{ old('opening_hours', $s['opening_hours']) }}"></div>
        <div class="field field--full"><label for="address">Address</label><input id="address" name="address" maxlength="300" value="{{ old('address', $s['address']) }}"></div>
        <div class="field field--full"><label for="map_embed">Google Maps embed link</label><input id="map_embed" name="map_embed" maxlength="2000" value="{{ old('map_embed', $s['map_embed']) }}" placeholder="https://www.google.com/maps/embed?pb=..."><small class="muted">Google Maps → Share → Embed a map → copy only the src="…" link.</small></div>
      </div>
    </div>

    <div class="panel">
      <h2><i class="fa-solid fa-truck-fast"></i> Delivery &amp; payment</h2>
      <div class="form-grid">
        <div class="field"><label for="shipping_fee">Delivery fee (LKR) *</label><input id="shipping_fee" name="shipping_fee" type="number" min="0" required value="{{ old('shipping_fee', $s['shipping_fee']) }}"></div>
        <div class="field"><label for="free_shipping_threshold">Free delivery from (LKR) *</label><input id="free_shipping_threshold" name="free_shipping_threshold" type="number" min="0" required value="{{ old('free_shipping_threshold', $s['free_shipping_threshold']) }}"><small class="muted">Set 0 to disable free delivery.</small></div>
        <div class="field field--full"><label for="bank_details">Bank transfer details</label><textarea id="bank_details" name="bank_details" rows="5" maxlength="1000">{{ old('bank_details', $s['bank_details']) }}</textarea></div>
      </div>
    </div>

    <div class="panel">
      <h2><i class="fa-solid fa-share-nodes"></i> Social media</h2>
      <div class="form-grid">
        <div class="field"><label for="facebook">Facebook URL</label><input id="facebook" name="facebook" type="url" value="{{ old('facebook', $s['facebook']) }}"></div>
        <div class="field"><label for="instagram">Instagram URL</label><input id="instagram" name="instagram" type="url" value="{{ old('instagram', $s['instagram']) }}"></div>
        <div class="field"><label for="tiktok">TikTok URL</label><input id="tiktok" name="tiktok" type="url" value="{{ old('tiktok', $s['tiktok']) }}"></div>
        <div class="field"><label for="youtube">YouTube URL</label><input id="youtube" name="youtube" type="url" value="{{ old('youtube', $s['youtube']) }}"></div>
      </div>
    </div>

    <div class="sticky-save"><button type="submit" class="btn btn--primary"><i class="fa-solid fa-floppy-disk"></i> Save Settings</button></div>
  </form>
@endsection
