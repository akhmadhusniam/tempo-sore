@php($cover = $product->images->first())
<x-layout :title="$product->name" :heading="false" :description="Str::limit($product->description, 155)" :image="$cover?->url()">
    <script type="application/ld+json">{!! json_encode([
        '@context' => 'https://schema.org', '@type' => 'Product', 'name' => $product->name, 'description' => $product->description,
        'image' => $product->images->map->url(), 'material' => $product->material, 'brand' => ['@type' => 'Brand', 'name' => config('app.name')],
        'offers' => ['@type' => 'Offer', 'price' => $product->finalPrice(), 'priceCurrency' => 'IDR',
            ...($product->onSale() && $product->sale_ends_on ? ['priceValidUntil' => $product->sale_ends_on] : []),
            'url' => route('products.show', $product),
            'availability' => 'https://schema.org/'.($colors->flatten()->sum('stock') ? 'InStock' : 'OutOfStock')],
    ], JSON_HEX_TAG | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @php($available = $colors->flatten()->contains(fn ($variant) => $variant->stock > 0))
    @php($chosen = $colors->flatten()->firstWhere('id', old('variant_id'))?->color ?? $colors->keys()->first())
    <div data-picker class="wrap grid gap-8 pt-6 pb-20 lg:grid-cols-[1.25fr_1fr] lg:gap-14 lg:pt-10">
        {{-- Desktop: foto utama lebar dan sisanya berdampingan. Ponsel: digeser ke samping. --}}
        <div class="flex snap-x snap-mandatory gap-3 self-start overflow-x-auto max-lg:-mx-4 max-lg:sm:mx-0 lg:grid lg:grid-cols-2 lg:gap-4">
            @forelse ($product->images as $image)
                @php($main = $image->is($product->images->firstWhere('color', $image->color)))
                <div data-photo="{{ $image->color }}" @class(['w-[92%] shrink-0 snap-center lg:w-auto', 'lg:col-span-2' => $main])>
                    <x-product-image :$image @class(['aspect-square sm:rounded-2xl', 'lg:aspect-[1/1.02]' => $main, 'lg:aspect-4/5' => ! $main]) />
                </div>
            @empty
                <x-product-image :image="null" class="aspect-square sm:rounded-2xl" />
            @endforelse
        </div>
        <div class="lg:sticky lg:top-8 lg:self-start">
            <a href="{{ route('products.index', ['kategori' => $product->category->slug]) }}" class="inline-flex min-h-11 items-center gap-2 text-soft hover:text-court">
                <span class="clock text-xl text-court">{{ $product->category->starts_at }}</span>{{ $product->category->name }}
            </a>
            <h1 class="mt-1 text-5xl sm:text-6xl">{{ $product->name }}</h1>
            <p class="mt-4 text-2xl"><x-price :$product /></p>
            @if ($product->onSale() && $product->sale_ends_on)
                <p class="mt-1 text-soft">Harga diskon sampai {{ \Illuminate\Support\Carbon::parse($product->sale_ends_on)->translatedFormat('j F Y') }}</p>
            @endif
            <p class="mt-5 mb-8 max-w-prose whitespace-pre-line text-soft">{{ $product->description }}</p>

            <form method="POST" action="{{ route('cart.store') }}" class="max-sm:contents">
                @csrf
                <x-errors />
                @if ($colors->count() > 1)
                    <fieldset class="mb-6">
                        <legend class="mb-2 font-medium">Warna</legend>
                        <div class="flex flex-wrap gap-2">
                            @foreach ($colors as $color => $variants)
                                @php($image = $product->images->firstWhere('color', $color))
                                <label class="flex cursor-pointer items-center gap-3 rounded-lg bg-white py-1 pr-4 pl-1 ring-1 ring-line transition-shadow ring-inset hover:ring-ink has-checked:ring-2 has-checked:ring-court has-focus-visible:outline-3 has-focus-visible:outline-offset-2 has-focus-visible:outline-court">
                                    <input type="radio" name="color" value="{{ $color }}" class="sr-only" @checked($color === $chosen)>
                                    <x-product-image :$image :shadow="false" class="size-12 rounded-md [&_p]:hidden" />
                                    <span class="font-medium">{{ $color }}</span>
                                </label>
                            @endforeach
                        </div>
                    </fieldset>
                @endif
                @foreach ($colors as $color => $variants)
                    <fieldset data-sizes="{{ $color }}" class="mb-6">
                        <legend class="mb-2 font-medium">Ukuran {{ $color }}</legend>
                        <div class="grid grid-cols-4 gap-2">
                            @foreach ($variants as $variant)
                                <label class="flex min-h-16 cursor-pointer flex-col items-center justify-center rounded-lg bg-white ring-1 ring-line transition-colors ring-inset hover:ring-ink has-checked:bg-court has-checked:text-white has-checked:ring-court has-focus-visible:outline-3 has-focus-visible:outline-offset-2 has-focus-visible:outline-court has-disabled:cursor-not-allowed has-disabled:bg-transparent has-disabled:text-muted has-disabled:ring-line">
                                    <input type="radio" name="variant_id" value="{{ $variant->id }}" data-size="{{ $variant->size }}" required class="sr-only" @disabled(! $variant->stock) @checked(old('variant_id') == $variant->id)>
                                    <span class="font-board text-2xl leading-none font-semibold">{{ $variant->size }}</span>
                                    <span class="mt-1 text-sm">{{ $variant->stock ? "sisa {$variant->stock}" : 'habis' }}</span>
                                </label>
                            @endforeach
                        </div>
                    </fieldset>
                @endforeach
                @php($guide = config("shop.size_guides.$product->size_guide"))
                <div class="mb-6 divide-y divide-line border-y border-line">
                    @if ($guide)
                        <x-disclosure title="Panduan ukuran">
                            <p class="mb-2 text-soft">Ukuran baju jadi dalam cm. Selisih 1 sampai 2 cm masih wajar.</p>
                            <div class="overflow-x-auto">
                                <table class="table">
                                    <thead><tr><th scope="col" class="!pl-0">Ukuran</th>@foreach ($guide['columns'] as $column)<th scope="col">{{ $column }}</th>@endforeach</tr></thead>
                                    <tbody class="tabular-nums">
                                        @foreach (\App\Models\SizeGuide::rows($product->size_guide) as $size => $values)
                                            <tr><th scope="row" class="!pl-0 !text-ink">{{ $size }}</th>@foreach ($values as $value)<td>{{ $value }}</td>@endforeach</tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </x-disclosure>
                    @endif
                    @if ($product->material || $product->fit || $product->care)
                        <x-disclosure title="Bahan dan perawatan">
                            <dl class="grid grid-cols-[6rem_1fr] gap-y-2">
                                @foreach (array_filter(['Bahan' => $product->material, 'Potongan' => $product->fit, 'Perawatan' => $product->care]) as $label => $text)
                                    <dt class="text-soft">{{ $label }}</dt><dd>{{ $text }}</dd>
                                @endforeach
                            </dl>
                        </x-disclosure>
                    @endif
                    <x-disclosure title="Pengiriman dan penukaran">
                        <p>Ongkos kirim @rupiah(config('shop.shipping_cost')) ke semua alamat. Ukuran bisa ditukar dalam {{ config('shop.exchange_days') }} hari sejak barang diterima. <a href="{{ route('help.returns') }}" class="link">Baca ketentuannya</a></p>
                    </x-disclosure>
                </div>
                @if ($available)
                    {{-- Di ponsel bar ini menempel di bawah layar sejak halaman dibuka. --}}
                    <div class="sticky bottom-0 z-10 -mx-4 flex flex-wrap items-end gap-x-3 gap-y-2 border-t border-line bg-page px-4 py-3 sm:static sm:mx-0 sm:border-0 sm:p-0">
                        <p class="flex w-full justify-between gap-4 font-medium sm:hidden"><span class="truncate">{{ $product->name }}</span><x-price :$product class="shrink-0" /></p>
                        <div class="w-20">
                            <label for="quantity" class="mb-1 block text-sm font-medium max-sm:sr-only">Jumlah</label>
                            <input id="quantity" name="quantity" type="number" min="1" value="{{ old('quantity', 1) }}" required class="input">
                        </div>
                        <button class="btn grow">Masukkan keranjang</button>
                    </div>
                @else
                    <p class="font-medium">Stok habis untuk semua ukuran dan warna.</p>
                @endif
            </form>
        </div>
    </div>
    @if ($related->isNotEmpty())
        <section class="border-t border-line bg-white">
            <div class="wrap py-16 lg:py-20">
                <div class="grid grid-cols-2 gap-x-4 gap-y-8 lg:grid-cols-4 lg:gap-x-6">
                    <h2 @class(['col-span-2 text-5xl', 'lg:col-span-1' => $related->count() === 3])>
                        @if ($product->category->starts_at)
                            <span class="clock mb-2 block text-court">{{ $product->category->starts_at }}</span>
                        @endif
                        Di jadwal yang sama
                    </h2>
                    @foreach ($related as $item)
                        <x-product-card :product="$item" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</x-layout>
