<x-layout title="Keranjang">
    <x-errors />
    @if ($items->isEmpty())
        <p class="mb-6 text-lg text-soft">Belum ada apa-apa di sini. Pilih baju untuk sore ini dulu.</p>
        <a href="{{ route('products.index') }}" class="btn">Lihat produk</a>
    @else
        @php($subtotal = $items->sum(fn ($item) => $item->total()))
        <div class="grid gap-8 lg:grid-cols-[1.7fr_1fr] lg:gap-12">
            <ul class="divide-y divide-line border-y border-line">
                @foreach ($items as $item)
                    @php($name = $item->variant->label())
                    @php($images = $item->variant->product->images)
                    <li class="flex gap-4 py-5 sm:gap-6">
                        <x-product-image :image="$images->firstWhere('color', $item->variant->color) ?? $images->first()" class="aspect-4/5 w-24 shrink-0 self-start rounded-lg sm:w-28" />
                        <div class="flex grow flex-col justify-between gap-4">
                            <div class="flex flex-wrap justify-between gap-x-6">
                                <div>
                                    <a href="{{ route('products.show', $item->variant->product) }}" class="text-lg font-medium underline-offset-4 hover:underline">{{ $item->variant->product->name }}</a>
                                    <p class="text-soft">{{ $item->variant->color }}, {{ $item->variant->size }}</p>
                                </div>
                                <p class="text-lg tabular-nums">@rupiah($item->total())</p>
                            </div>
                            @if ($item->problem())
                                <p class="font-medium text-bad">Barang ini {{ $item->problem() }}.</p>
                            @endif
                            <div class="flex items-center justify-between">
                                <form method="POST" action="{{ route('cart.update', $item) }}" class="flex items-center rounded-lg bg-white ring-1 ring-line">
                                    @csrf @method('PATCH')
                                    <button name="quantity" value="{{ $item->quantity - 1 }}" @disabled($item->quantity <= 1) class="flex size-11 items-center justify-center rounded-l-lg transition-colors hover:bg-mist disabled:text-line" aria-label="Kurangi {{ $name }}"><x-icon name="minus" /></button>
                                    <span class="min-w-8 text-center font-medium tabular-nums" aria-label="Jumlah">{{ $item->quantity }}</span>
                                    <button name="quantity" value="{{ $item->quantity + 1 }}" @disabled($item->quantity >= $item->variant->stock) class="flex size-11 items-center justify-center rounded-r-lg transition-colors hover:bg-mist disabled:text-line" aria-label="Tambah {{ $name }}"><x-icon name="plus" /></button>
                                </form>
                                <form method="POST" action="{{ route('cart.destroy', $item) }}">
                                    @csrf @method('DELETE')
                                    <button class="link min-h-11 px-2 text-soft" aria-label="Hapus {{ $name }}">Hapus</button>
                                </form>
                            </div>
                        </div>
                    </li>
                @endforeach
            </ul>
            <div class="panel self-start lg:sticky lg:top-8">
                <h2 class="mb-5 text-2xl">Ringkasan</h2>
                <x-totals :$subtotal :shipping="config('shop.shipping_cost')" :total="$subtotal + config('shop.shipping_cost')" />
                <a href="{{ route('checkout') }}" class="btn mt-6 w-full">Lanjut ke checkout</a>
            </div>
        </div>
    @endif
</x-layout>
