<x-admin :title="$order->order_number">
    <x-slot:actions>
        <div class="flex items-center gap-3">
            <x-status :$order />
            @if (in_array($order->status, \App\Models\Order::SOLD))
                <a href="{{ route('admin.orders.label', $order) }}" target="_blank" class="btn btn-line"><x-icon name="print" /> Label kirim</a>
            @endif
        </div>
    </x-slot:actions>
    <x-errors />
    @if ($order->needsRefund())
        <div role="alert" class="mb-6 flex flex-wrap items-center justify-between gap-x-6 gap-y-3 rounded-lg bg-[#fdecea] px-4 py-3">
            <p class="max-w-prose text-bad">Perlu refund: pesanan ditutup, sedangkan uang pembeli sudah masuk. Kembalikan @rupiah($order->total) lewat dashboard Midtrans, atau transfer manual jika metodenya tidak mendukung refund.</p>
            <form method="POST" action="{{ route('admin.orders.refunded', $order) }}" onsubmit="return confirm('Dana sudah benar-benar dikembalikan ke pembeli?')">
                @csrf
                <button class="btn btn-line">Tandai dana sudah kembali</button>
            </form>
        </div>
    @endif
    <div class="panel mb-6"><x-timeline :$order /></div>
    <div class="grid items-start gap-6 lg:grid-cols-[1.6fr_1fr]">
        <div class="panel"><x-order-items :$order /></div>
        <div class="grid gap-6">
            @if ($order->status === 'paid')
                <form method="POST" action="{{ route('admin.orders.ship', $order) }}" class="panel space-y-4">
                    @csrf
                    <h2 class="text-2xl">Kirim pesanan</h2>
                    <x-field name="courier" label="Kurir" maxlength="100" placeholder="JNE REG" />
                    <x-field name="tracking_number" label="Nomor resi" maxlength="100" />
                    <button class="btn w-full">Tandai dikirim</button>
                </form>
                <form method="POST" action="{{ route('admin.orders.cancel', $order) }}" class="panel" onsubmit="return confirm('Batalkan pesanan ini? Dana pembeli harus Anda kembalikan.')">
                    @csrf
                    <h2 class="mb-3 text-2xl">Tidak bisa dikirim?</h2>
                    <p class="mb-4 text-soft">Stok kembali ke toko dan pembeli dikabari. Jika barangnya rusak, kurangi lagi stoknya di halaman produk.</p>
                    <button class="btn btn-line w-full">Batalkan pesanan</button>
                </form>
            @elseif ($order->tracking_number)
                <div class="panel">
                    <h2 class="mb-3 text-2xl">Pengiriman</h2>
                    <p class="text-soft">{{ $order->courier }}</p>
                    <p class="text-lg font-medium break-all">{{ $order->tracking_number }}</p>
                    @if ($order->status === 'shipped')
                        <form method="POST" action="{{ route('admin.orders.complete', $order) }}" class="mt-4">
                            @csrf
                            <button class="btn btn-line w-full">Tandai selesai</button>
                        </form>
                    @endif
                </div>
            @endif
            <div class="panel">
                <h2 class="mb-3 text-2xl">Pembeli</h2>
                <p><a href="{{ route('admin.customers.show', $order->user_id) }}" class="link font-medium">{{ $order->user->name }}</a> <span class="text-soft">{{ $order->user->email }}</span></p>
                <p class="mt-4"><span class="font-medium">{{ $order->recipient_name }}</span> <span class="text-soft">{{ $order->phone }}</span></p>
                <p class="text-soft">{{ $order->shipping_address }}</p>
            </div>
            <div class="panel">
                <h2 class="mb-3 text-2xl">Pembayaran</h2>
                <dl class="grid grid-cols-[auto_1fr] gap-x-6 gap-y-1">
                    <dt class="text-soft">Status Midtrans</dt><dd>{{ $order->payment->status ?? 'belum dimulai' }}</dd>
                    @if ($order->payment?->payment_type)
                        <dt class="text-soft">Metode</dt><dd>{{ $order->payment->payment_type }}</dd>
                    @endif
                </dl>
            </div>
        </div>
    </div>
</x-admin>
