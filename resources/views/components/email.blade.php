@props(['title', 'footer'])
{{-- Email memakai tabel dan gaya langsung karena banyak aplikasi email mengabaikan CSS biasa. --}}
<!DOCTYPE html>
<html lang="id">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width"><title>{{ $title }}</title></head>
<body style="margin:0;background:#f5f7fa;font-family:Arial,Helvetica,sans-serif;color:#101b2c;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f5f7fa;padding:24px 12px;"><tr><td align="center">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:560px;background:#ffffff;border:1px solid #d8dee6;">
    <tr><td style="background:#0d3263;color:#ffffff;padding:20px 28px;font-size:20px;font-weight:bold;">{{ config('app.name') }}</td></tr>
    <tr><td style="padding:28px;">
        <h1 style="margin:0 0 12px;font-size:24px;line-height:1.25;">{{ $title }}</h1>
        {{ $slot }}
    </td></tr>
</table>
<p style="font-size:13px;color:#5f6b7d;">{{ $footer }}</p>
</td></tr></table>
</body>
</html>
