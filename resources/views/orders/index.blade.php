<x-layout title="Pesanan">
    @if ($orders->isEmpty())
        <p class="mb-6 text-lg text-soft">Belum ada pesanan.</p>
        <a href="{{ route('products.index') }}" class="btn">Lihat produk</a>
    @else
        <ul class="divide-y divide-line border-y border-line">
            @foreach ($orders as $order)
                <li>
                    <a href="{{ route('orders.show', $order) }}" class="group grid grid-cols-[1fr_auto] items-center gap-x-4 gap-y-2 py-4 sm:grid-cols-[auto_1fr_auto_auto] sm:gap-x-8 sm:py-5">
                        <span class="flex items-baseline gap-3 sm:w-44"><span class="clock text-4xl text-court">{{ $order->created_at->format('H.i') }}</span><span class="text-sm text-soft">{{ $order->created_at->translatedFormat('j M Y') }}</span></span>
                        <span class="text-right sm:order-1"><x-status :$order /></span>
                        <span><span class="font-medium underline-offset-4 group-hover:underline">{{ $order->order_number }}</span><br><span class="text-sm text-muted">{{ $order->items_count }} jenis barang</span></span>
                        <span class="text-right sm:order-2 sm:w-32"><span class="text-lg tabular-nums">@rupiah($order->total)</span></span>
                    </a>
                </li>
            @endforeach
        </ul>
        <x-pages :items="$orders" />
    @endif
</x-layout>
