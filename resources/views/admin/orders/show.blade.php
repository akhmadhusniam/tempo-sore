<x-admin :title="$order->order_number">
    <x-errors />
    @if ($order->needsRefund())
        <p role="alert" class="mb-6 border-l-4 border-red-700 bg-red-50 px-4 py-3 text-red-900">Perlu refund: pembayaran masuk setelah pesanan ditutup. Kembalikan dananya lewat dashboard Midtrans.</p>
    @endif
    <div class="grid gap-10 md:grid-cols-[1.3fr_1fr]">
        <div><x-order-items :$order /></div>
        <div class="space-y-5 self-start">
            <div class="panel">
                <x-status :$order />
                @if ($order->status === 'paid')
                    <form method="POST" action="{{ route('admin.orders.ship', $order) }}" class="mt-4 space-y-3">
                        @csrf
                        <x-field name="courier" label="Kurir" maxlength="100" placeholder="JNE REG" />
                        <x-field name="tracking_number" label="Nomor resi" maxlength="100" />
                        <button class="btn w-full">Tandai dikirim</button>
                    </form>
                @elseif ($order->tracking_number)
                    <p class="mt-3">{{ $order->courier }}, nomor resi {{ $order->tracking_number }}</p>
                    @if ($order->status === 'shipped')
                        <form method="POST" action="{{ route('admin.orders.complete', $order) }}" class="mt-4">
                            @csrf
                            <button class="btn w-full">Tandai selesai</button>
                        </form>
                    @endif
                @endif
            </div>
            <div class="panel">
                <h2 class="mb-2 text-xl">Pembeli</h2>
                <p>{{ $order->user->name }} ({{ $order->user->email }})</p>
                <p class="mt-3"><strong>{{ $order->recipient_name }}</strong> ({{ $order->phone }})</p>
                <p>{{ $order->shipping_address }}</p>
            </div>
            <div class="panel">
                <h2 class="mb-2 text-xl">Pembayaran</h2>
                <p>Status Midtrans: {{ $order->payment->status ?? 'belum dimulai' }}</p>
                @if ($order->payment?->payment_type)
                    <p>Metode: {{ $order->payment->payment_type }}</p>
                @endif
                @if ($order->paid_at)
                    <p>Dibayar {{ $order->paid_at->translatedFormat('j F Y, H:i') }}</p>
                @endif
            </div>
        </div>
    </div>
</x-admin>
