<x-layout title="Pesanan saya">
    @if ($orders->isEmpty())
        <p class="mb-6 text-lg">Belum ada pesanan.</p>
        <a href="{{ route('products.index') }}" class="btn">Lihat produk</a>
    @else
        <ul class="divide-y divide-line border-y border-line">
            @foreach ($orders as $order)
                <li class="flex flex-wrap items-center justify-between gap-4 py-5">
                    <div>
                        <a href="{{ route('orders.show', $order) }}" class="link font-semibold">{{ $order->order_number }}</a>
                        <p class="mt-1 text-muted">{{ $order->created_at->translatedFormat('j F Y, H:i') }}, {{ $order->items_count }} jenis barang</p>
                    </div>
                    <div class="flex items-center gap-4">
                        <span class="tabular-nums">@rupiah($order->total)</span>
                        <x-status :$order />
                    </div>
                </li>
            @endforeach
        </ul>
        <x-pages :items="$orders" />
    @endif
</x-layout>
