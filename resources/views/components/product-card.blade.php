@props(['product', 'large' => false, 'wide' => false])
{{-- large: petak 2x2 di katalog. wide: petak lebar di beranda, dua warna berdampingan. --}}
@php($images = $product->images)
@php($cutouts = $images->filter->isCutout()->values())
@php($photos = $images->reject->isCutout()->values()->whenEmpty(fn () => $cutouts))
<a href="{{ route('products.show', $product) }}" {{ $attributes->class('group flex flex-col') }}>
    <span class="relative block grow">
        @if ($wide && $cutouts->count() > 1)
            <span class="relative block size-full overflow-hidden rounded-xl bg-mist max-lg:aspect-[5/4]">
                <svg class="absolute inset-0 size-full" preserveAspectRatio="none" viewBox="0 0 100 100" aria-hidden="true"><path d="M0 78H100M50 78V100" stroke="#fff" stroke-width="3" vector-effect="non-scaling-stroke" fill="none"/></svg>
                <img src="{{ $cutouts[1]->url() }}" alt="{{ $cutouts[1]->alt_text }}" loading="lazy" class="late-sun absolute top-[7%] right-[5%] h-[82%] w-[50%] rotate-6 object-contain">
                <img src="{{ $cutouts[0]->url() }}" alt="{{ $cutouts[0]->alt_text }}" loading="lazy" class="late-sun absolute top-[9%] left-[5%] h-[86%] w-[54%] -rotate-5 object-contain">
            </span>
        @else
            <x-product-image :image="$photos->first()" @class(['size-full rounded-xl aspect-4/5', 'lg:aspect-auto' => $large || $wide]) />
            @if ($photos->count() > 1)
                <x-product-image :image="$photos[1]" class="absolute! inset-0 rounded-xl opacity-0 transition-opacity group-hover:opacity-100 group-focus-visible:opacity-100" aria-hidden="true" />
            @endif
        @endif
        @if (! $product->variants_sum_stock)
            <span class="absolute top-3 left-3 rounded-md bg-ink px-2 py-1 text-sm font-medium text-white">Stok habis</span>
        @endif
    </span>
    <span @class(['mt-3 flex justify-between gap-x-4 max-sm:flex-col sm:items-baseline', 'sm:flex-wrap' => $product->onSale()])>
        <span class="truncate font-medium underline-offset-4 group-hover:underline">{{ $product->name }}</span>
        <x-price :$product class="text-soft" />
    </span>
    @if ($images->pluck('color')->filter()->isNotEmpty())
        <span class="text-sm text-muted">{{ $images->pluck('color')->filter()->unique()->join(', ') }}</span>
    @endif
</a>
