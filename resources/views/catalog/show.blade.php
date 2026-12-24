<x-layout :title="$product->name" :heading="false">
    @php($available = $colors->flatten()->contains(fn ($variant) => $variant->stock > 0))
    @php($chosen = $colors->flatten()->firstWhere('id', old('variant_id'))?->color ?? $colors->keys()->first())
    <div data-picker class="wrap grid gap-8 pt-6 pb-20 lg:grid-cols-[1.25fr_1fr] lg:gap-14 lg:pt-10">
        <div class="grid gap-4 self-start max-lg:-mx-4 max-lg:sm:mx-0">
            @forelse ($product->images as $image)
                {{-- Di ponsel cukup satu foto per warna agar tombol beli langsung terlihat. --}}
                <div data-photo="{{ $image->color }}" @class(['max-lg:hidden' => $image->isCutout() && $product->images->where('color', $image->color)->count() > 1])><x-product-image :$image class="aspect-square sm:rounded-2xl lg:aspect-[1/1.02]" /></div>
            @empty
                <x-product-image :image="null" class="aspect-square sm:rounded-2xl" />
            @endforelse
        </div>
        <div class="lg:sticky lg:top-8 lg:self-start">
            <a href="{{ route('products.index', ['kategori' => $product->category->slug]) }}" class="inline-flex min-h-11 items-center gap-2 text-soft hover:text-court">
                <span class="clock text-xl text-court">{{ $product->category->starts_at }}</span>{{ $product->category->name }}
            </a>
            <h1 class="mt-1 text-5xl sm:text-6xl">{{ $product->name }}</h1>
            <p class="mt-4 text-2xl tabular-nums">@rupiah($product->price)</p>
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
                <details class="group mb-6 border-y border-line">
                    <summary class="flex min-h-12 list-none items-center justify-between font-medium">Panduan ukuran badan <x-icon name="chevron" class="transition-transform group-open:rotate-180" /></summary>
                    <table class="table mb-3">
                        <thead><tr><th scope="col" class="!px-0">Ukuran</th><th scope="col">Lingkar dada</th><th scope="col">Lingkar pinggang</th></tr></thead>
                        <tbody class="tabular-nums">
                            @foreach (config('shop.size_guide') as $size => [$chest, $waist])
                                <tr><th scope="row" class="!px-0 !text-ink">{{ $size }}</th><td>{{ $chest }} cm</td><td>{{ $waist }} cm</td></tr>
                            @endforeach
                        </tbody>
                    </table>
                </details>
                @if ($available)
                    {{-- Di ponsel bar ini menempel di bawah layar sejak halaman dibuka. --}}
                    <div class="sticky bottom-0 z-10 -mx-4 flex flex-wrap items-end gap-x-3 gap-y-2 border-t border-line bg-page px-4 py-3 sm:static sm:mx-0 sm:border-0 sm:p-0">
                        <p class="flex w-full justify-between gap-4 font-medium sm:hidden"><span class="truncate">{{ $product->name }}</span><span class="tabular-nums">@rupiah($product->price)</span></p>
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
