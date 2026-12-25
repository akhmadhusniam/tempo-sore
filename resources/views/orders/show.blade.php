<x-layout :title="'Pesanan '.$order->order_number">
    <x-errors />
    <div class="panel mb-8 sm:p-8"><x-timeline :$order /></div>
    <div class="grid gap-8 lg:grid-cols-[1.7fr_1fr] lg:gap-12">
        <div class="lg:pt-2"><x-order-items :$order /></div>
        <div class="space-y-5 self-start">
            <div class="panel">
                <x-status :$order />
                @if ($order->status === 'pending_payment')
                    <p class="mt-4 text-soft">Bayar sebelum</p>
                    <p class="flex items-baseline gap-3"><span class="clock text-5xl">{{ $order->expires_at->format('H.i') }}</span> {{ $order->expires_at->translatedFormat('l, j F Y') }}</p>
                    <form method="POST" action="{{ route('orders.pay', $order) }}" class="mt-5">
                        @csrf
                        <button class="btn w-full">Bayar sekarang</button>
                    </form>
                    <form method="POST" action="{{ route('orders.cancel', $order) }}" class="mt-1" onsubmit="return confirm('Batalkan pesanan ini?')">
                        @csrf
                        <button class="link min-h-11 w-full text-soft">Batalkan pesanan</button>
                    </form>
                    <p class="mt-2 text-sm text-muted">@sandbox Mode uji Midtrans, tidak ada uang sungguhan yang ditagih. @endsandbox Baru saja membayar? Status berubah setelah Midtrans mengirim konfirmasi.</p>
                @elseif ($order->status === 'paid')
                    <p class="mt-4">Pembayaran diterima. Pesanan sedang disiapkan.</p>
                @elseif ($order->status === 'shipped')
                    <p class="mt-4 text-soft">Nomor resi {{ $order->courier }}</p>
                    <p class="text-lg font-semibold break-all select-all">{{ $order->tracking_number }}</p>
                    <form method="POST" action="{{ route('orders.receive', $order) }}" class="mt-5">
                        @csrf
                        <button class="btn w-full">Barang sudah diterima</button>
                    </form>
                @elseif ($order->status === 'completed')
                    <p class="mt-4">Diterima lewat {{ $order->courier }}, nomor resi {{ $order->tracking_number }}.</p>
                @elseif ($order->needsRefund())
                    <p class="mt-4">Pesanan ini ditutup, sedangkan pembayaran Anda sudah masuk. Kami akan mengembalikan dana Anda.</p>
                @elseif ($order->payment?->status === 'refund')
                    <p class="mt-4">Pesanan ini ditutup dan dana Anda sudah dikembalikan.</p>
                @else
                    <p class="mt-4">Pesanan ini sudah ditutup dan tidak ditagih.</p>
                @endif
            </div>
            <div class="panel">
                <h2 class="mb-3 text-xl">Dikirim ke</h2>
                <p><span class="font-medium">{{ $order->recipient_name }}</span> <span class="text-soft">{{ $order->phone }}</span></p>
                <p class="text-soft">{{ $order->shipping_address }}</p>
            </div>
            <p class="text-soft">Ada masalah dengan pesanan ini? <a href="{{ route('contact', ['pesanan' => $order->order_number]) }}" class="link text-ink">Hubungi kami</a></p>
        </div>
    </div>
</x-layout>
