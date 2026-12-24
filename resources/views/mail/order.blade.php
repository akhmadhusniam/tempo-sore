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
        <p style="margin:0 0 20px;font-size:16px;line-height:1.5;color:#465264;">{{ $text }}</p>
        <p style="margin:0 0 28px;"><a href="{{ route('orders.show', $order) }}" style="display:inline-block;background:#1b5fae;color:#ffffff;text-decoration:none;font-weight:bold;padding:13px 22px;border-radius:8px;">{{ $button }}</a></p>
        <p style="margin:0 0 8px;font-size:14px;color:#5f6b7d;">Pesanan {{ $order->order_number }}</p>
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="font-size:15px;line-height:1.4;">
            @foreach ($order->items as $item)
                <tr><td style="border-top:1px solid #d8dee6;padding:12px 12px 12px 0;"><strong>{{ $item->product_name }}</strong><br><span style="color:#5f6b7d;">{{ $item->color }}, {{ $item->size }}, {{ $item->quantity }} buah</span></td><td align="right" valign="top" style="border-top:1px solid #d8dee6;padding:12px 0;">@rupiah($item->unit_price * $item->quantity)</td></tr>
            @endforeach
            <tr><td style="border-top:1px solid #d8dee6;padding:12px 0 4px;color:#5f6b7d;">Ongkos kirim</td><td align="right" style="border-top:1px solid #d8dee6;padding:12px 0 4px;">@rupiah($order->shipping_cost)</td></tr>
            <tr><td style="padding:4px 0;font-weight:bold;">Total</td><td align="right" style="padding:4px 0;font-weight:bold;">@rupiah($order->total)</td></tr>
        </table>
        <p style="margin:24px 0 0;font-size:14px;line-height:1.5;color:#5f6b7d;">Dikirim ke {{ $order->recipient_name }}, {{ $order->shipping_address }}</p>
    </td></tr>
</table>
<p style="font-size:13px;color:#5f6b7d;">Ada pertanyaan? <a href="{{ route('contact', ['pesanan' => $order->order_number]) }}" style="color:#1b5fae;">Hubungi kami</a></p>
</td></tr></table>
</body>
</html>
