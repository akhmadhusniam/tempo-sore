<x-email :$title>
    <p style="margin:0 0 20px;font-size:16px;line-height:1.5;color:#465264;">{{ $text }}</p>
    <p style="margin:0 0 28px;"><a href="{{ $url }}" style="display:inline-block;background:#1b5fae;color:#ffffff;text-decoration:none;font-weight:bold;padding:13px 22px;border-radius:8px;">{{ $button }}</a></p>
    <p style="margin:0 0 8px;font-size:14px;color:#5f6b7d;">Pesanan {{ $order->order_number }}</p>
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="font-size:15px;line-height:1.4;">
        @foreach ($order->items as $item)
            <tr><td style="border-top:1px solid #d8dee6;padding:12px 12px 12px 0;"><strong>{{ $item->product_name }}</strong><br><span style="color:#5f6b7d;">{{ $item->color }}, {{ $item->size }}, {{ $item->quantity }} buah</span></td><td align="right" valign="top" style="border-top:1px solid #d8dee6;padding:12px 0;">@rupiah($item->unit_price * $item->quantity)</td></tr>
        @endforeach
        <tr><td style="border-top:1px solid #d8dee6;padding:12px 0 4px;color:#5f6b7d;">Ongkos kirim</td><td align="right" style="border-top:1px solid #d8dee6;padding:12px 0 4px;">@rupiah($order->shipping_cost)</td></tr>
        <tr><td style="padding:4px 0;font-weight:bold;">Total</td><td align="right" style="padding:4px 0;font-weight:bold;">@rupiah($order->total)</td></tr>
    </table>
    <p style="margin:24px 0 0;font-size:14px;line-height:1.5;color:#5f6b7d;">Dikirim ke {{ $order->recipient_name }}, {{ $order->shipping_address }}</p>
    <x-slot:footer>
        @if ($forAdmin ?? false)
            Email ini dikirim ke semua akun admin.
        @else
            Ada pertanyaan? <a href="{{ route('contact', ['pesanan' => $order->order_number]) }}" style="color:#1b5fae;">Hubungi kami</a>
        @endif
    </x-slot:footer>
</x-email>
