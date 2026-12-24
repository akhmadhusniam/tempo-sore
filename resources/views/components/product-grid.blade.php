@props(['products'])
<ul class="grid grid-cols-2 gap-x-4 gap-y-8 lg:grid-cols-4">
    @foreach ($products as $product)
        <li>
            <a href="{{ route('products.show', $product) }}" class="group block">
                <x-product-image :image="$product->images->first()" loading="lazy" />
                <span class="mt-3 block font-semibold group-hover:underline">{{ $product->name }}</span>
                <span class="block">@rupiah($product->price)</span>
                @if (! $product->variants_sum_stock)
                    <span class="block text-sm text-muted">Stok habis</span>
                @endif
            </a>
        </li>
    @endforeach
</ul>
