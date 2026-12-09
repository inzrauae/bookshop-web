<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>{{ setting('site_name') }}</title></head>
<body style="margin:0;padding:0;background:#f4f1ea;font-family:Arial,Helvetica,sans-serif;color:#1d2a2c;">
  <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f4f1ea;padding:24px 0;">
    <tr><td align="center">
      <table role="presentation" width="600" cellpadding="0" cellspacing="0" style="max-width:600px;width:100%;background:#ffffff;border-radius:10px;overflow:hidden;">
        <tr><td style="background:#0c363d;padding:22px 28px;text-align:center;">
          <img src="{{ asset('images/icon-192.png') }}" width="64" height="64" alt="" style="border-radius:50%;border:2px solid #c3932d;">
          <div style="color:#e2b955;font-family:Georgia,serif;font-size:22px;letter-spacing:2px;margin-top:8px;">{{ strtoupper(setting('site_name')) }}</div>
          <div style="color:#cfe0e0;font-size:11px;letter-spacing:2px;">A LEGACY OF BOOKS</div>
        </td></tr>
        <tr><td style="padding:28px;">
          @yield('body')
        </td></tr>
        <tr><td style="background:#fbf6ec;padding:18px 28px;font-size:12px;color:#5f6b6d;text-align:center;">
          {{ setting('site_name') }} · {{ setting('phone') }} · {{ setting('email') }}<br>
          <a href="{{ route('home') }}" style="color:#114750;">{{ preg_replace('#^https?://#', '', rtrim(route('home'), '/')) }}</a>
        </td></tr>
      </table>
    </td></tr>
  </table>
</body>
</html>
