<x-layout :title="'Pesanan '.$order->order_number">
    <x-errors />
    <div class="grid gap-10 md:grid-cols-[1.3fr_1fr]">
        <div><x-order-items :$order /></div>
        <div class="space-y-5 self-start">
            <div class="panel">
                <x-status :$order />
                @if ($order->status === 'pending_payment')
                    <p class="mt-3">Bayar sebelum {{ $order->expires_at->translatedFormat('j F Y, H:i') }} WIB.</p>
                    <form method="POST" action="{{ route('orders.pay', $order) }}" class="mt-4">
                        @csrf
                        <button class="btn btn-sun w-full">Bayar sekarang</button>
                    </form>
                    <form method="POST" action="{{ route('orders.cancel', $order) }}" class="mt-2" onsubmit="return confirm('Batalkan pesanan ini?')">
                        @csrf
                        <button class="min-h-11 w-full underline">Batalkan pesanan</button>
                    </form>
                    <p class="mt-2 text-sm text-muted">Mode uji Midtrans, tidak ada uang sungguhan yang ditagih. Baru saja membayar? Status berubah setelah Midtrans mengirim konfirmasi.</p>
                @elseif ($order->status === 'paid')
                    <p class="mt-3">Pembayaran diterima. Pesanan sedang disiapkan.</p>
                @elseif ($order->status === 'shipped')
                    <p class="mt-3">{{ $order->courier }}, nomor resi <strong>{{ $order->tracking_number }}</strong></p>
                    <form method="POST" action="{{ route('orders.receive', $order) }}" class="mt-4">
                        @csrf
                        <button class="btn w-full">Barang sudah diterima</button>
                    </form>
                @elseif ($order->status === 'completed')
                    <p class="mt-3">Diterima lewat {{ $order->courier }}, nomor resi {{ $order->tracking_number }}.</p>
                @elseif ($order->needsRefund())
                    <p class="mt-3">Pembayaran masuk setelah pesanan ditutup. Kami akan mengembalikan dana Anda.</p>
                @else
                    <p class="mt-3">Pesanan ini sudah ditutup dan tidak ditagih.</p>
                @endif
            </div>
            <div class="panel">
                <h2 class="mb-2 text-xl">Dikirim ke</h2>
                <p><strong>{{ $order->recipient_name }}</strong> ({{ $order->phone }})</p>
                <p>{{ $order->shipping_address }}</p>
            </div>
        </div>
    </div>
</x-layout>
