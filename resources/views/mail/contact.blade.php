<x-email :title="'Pesan baru dari '.$contact->name">
    <p style="margin:0 0 20px;font-size:14px;line-height:1.5;color:#5f6b7d;">{{ $contact->email }}@if ($contact->order_number)<br>Pesanan {{ $contact->order_number }}@endif</p>
    <p style="margin:0 0 28px;font-size:16px;line-height:1.5;">{!! nl2br(e($contact->body)) !!}</p>
    <p style="margin:0;"><a href="{{ route('admin.messages.index') }}" style="display:inline-block;background:#1b5fae;color:#ffffff;text-decoration:none;font-weight:bold;padding:13px 22px;border-radius:8px;">Buka pesan</a></p>
    <x-slot:footer>Balas email ini untuk menjawab {{ $contact->name }}.</x-slot:footer>
</x-email>
