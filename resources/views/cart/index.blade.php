<x-layout title="Keranjang">
    <x-errors />
    @if ($items->isEmpty())
        <p class="mb-6 text-lg">Keranjang masih kosong.</p>
        <a href="{{ route('products.index') }}" class="btn">Lihat produk</a>
    @else
        <ul class="divide-y divide-line border-y border-line">
            @foreach ($items as $item)
                @php($name = $item->variant->label())
                <li class="flex gap-4 py-5">
                    <x-product-image :image="$item->variant->product->images->first(fn ($image) => str_contains($image->alt_text, $item->variant->color)) ?? $item->variant->product->images->first()" class="!w-20 shrink-0 self-start" />
                    <div class="flex grow flex-wrap items-start justify-between gap-4">
                        <div>
                            <a href="{{ route('products.show', $item->variant->product) }}" class="font-semibold hover:underline">{{ $item->variant->product->name }}</a>
                            <p class="text-muted">{{ $item->variant->color }}, {{ $item->variant->size }}</p>
                            <p>@rupiah($item->variant->product->price)</p>
                            @if ($item->problem())
                                <p class="font-medium text-red-700">Barang ini {{ $item->problem() }}.</p>
                            @endif
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            <form method="POST" action="{{ route('cart.update', $item) }}" class="flex gap-2">
                                @csrf @method('PATCH')
                                <label for="jumlah-{{ $item->id }}" class="sr-only">Jumlah {{ $name }}</label>
                                <input id="jumlah-{{ $item->id }}" name="quantity" type="number" min="1" value="{{ $item->quantity }}" required class="input !w-20">
                                <button class="btn btn-line" aria-label="Ubah jumlah {{ $name }}">Ubah</button>
                            </form>
                            <form method="POST" action="{{ route('cart.destroy', $item) }}">
                                @csrf @method('DELETE')
                                <button class="min-h-11 px-2 underline" aria-label="Hapus {{ $name }}">Hapus</button>
                            </form>
                        </div>
                    </div>
                </li>
            @endforeach
        </ul>
        <div class="mt-6 flex flex-wrap items-center justify-between gap-4">
            <p class="text-xl font-bold">Subtotal @rupiah($items->sum(fn ($item) => $item->total()))</p>
            <a href="{{ route('checkout') }}" class="btn btn-sun">Lanjut ke checkout</a>
        </div>
    @endif
</x-layout>
