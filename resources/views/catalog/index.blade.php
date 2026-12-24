@php($active = $categories->firstWhere('slug', $category))
<x-layout :title="$active->name ?? 'Semua produk'" :heading="false" :description="$active?->tagline" :image="$active?->photoUrl()">
    <div class="border-b border-line bg-white">
        <div class="wrap pt-10 sm:pt-14">
            <div class="flex flex-wrap items-end justify-between gap-6">
                <div>
                    <h1 class="flex flex-wrap items-baseline gap-x-4 text-5xl sm:text-6xl">
                        @if ($active?->starts_at)
                            <span class="clock text-court">{{ $active->starts_at }}</span>
                        @endif
                        {{ $active->name ?? 'Semua produk' }}
                    </h1>
                    @if ($active?->tagline)
                        <p class="mt-3 text-lg text-soft">{{ $active->tagline }}</p>
                    @endif
                </div>
                <form method="GET" action="{{ route('products.index') }}" role="search" class="flex w-full gap-2 sm:w-80">
                    @if ($category)
                        <input type="hidden" name="kategori" value="{{ $category }}">
                    @endif
                    <label for="q" class="sr-only">Cari produk</label>
                    <input id="q" name="q" type="search" maxlength="100" value="{{ $search }}" placeholder="Nama produk" class="input">
                    @foreach (array_filter(['ukuran' => $size, 'urut' => $sort]) as $name => $value)
                        <input type="hidden" name="{{ $name }}" value="{{ $value }}">
                    @endforeach
                    <button class="btn" aria-label="Cari"><x-icon name="search" /></button>
                </form>
            </div>
            <nav aria-label="Kategori" class="mt-8 flex gap-6 overflow-x-auto">
                @foreach ($categories->toBase()->prepend(null) as $option)
                    <a href="{{ route('products.index', array_filter(['kategori' => $option?->slug, 'q' => $search, 'ukuran' => $size, 'urut' => $sort])) }}"
                        @if ($category === $option?->slug) aria-current="page" @endif
                        class="flex min-h-12 shrink-0 items-center gap-2 border-b-3 border-transparent text-soft transition-colors hover:text-ink aria-[current]:border-court aria-[current]:font-medium aria-[current]:text-ink">
                        @if ($option?->starts_at)
                            <span class="clock text-lg">{{ $option->starts_at }}</span>
                        @endif
                        {{ $option?->name ?? 'Semua' }}
                    </a>
                @endforeach
            </nav>
        </div>
    </div>
    <div class="wrap pt-6 pb-24">
        <form method="GET" action="{{ route('products.index') }}" class="mb-6 flex flex-wrap items-center gap-x-5 gap-y-3" data-autosubmit>
            @foreach (array_filter(['kategori' => $category, 'q' => $search]) as $name => $value)
                <input type="hidden" name="{{ $name }}" value="{{ $value }}">
            @endforeach
            <p class="mr-auto text-soft tabular-nums max-sm:w-full">{{ $products->total() }} produk</p>
            <label class="flex items-center gap-2"><span class="text-soft">Ukuran</span>
                <select name="ukuran" class="input w-auto!"><option value="">Semua</option>
                    @foreach ($sizes as $option)
                        <option @selected($option === $size)>{{ $option }}</option>
                    @endforeach
                </select>
            </label>
            <label class="flex items-center gap-2"><span class="text-soft">Urutkan</span>
                <select name="urut" class="input w-auto!"><option value="">Pilihan kami</option>
                    @foreach (\App\Http\Controllers\CatalogController::SORTS as $value => [$label])
                        <option value="{{ $value }}" @selected($value === $sort)>{{ $label }}</option>
                    @endforeach
                </select>
            </label>
            <button class="btn btn-line">Terapkan</button>
        </form>
        @if ($products->isEmpty())
            <p class="text-lg">Tidak ada produk yang cocok{{ $search ? " dengan \"$search\"" : '' }}. <a href="{{ route('products.index') }}" class="link">Lihat semua produk</a></p>
        @else
            {{-- Produk pertama lebih besar jika barisnya cukup untuk mengisi grid. --}}
            @php($lead = $products->count() >= 5)
            <div @class(['grid grid-cols-2 gap-x-4 gap-y-10 lg:gap-x-6', 'lg:grid-cols-4' => $lead, 'lg:grid-cols-3' => ! $lead])>
                @foreach ($products as $product)
                    <x-product-card :$product :large="$lead && $loop->first" @class(['col-span-2 lg:row-span-2' => $lead && $loop->first]) />
                @endforeach
            </div>
            <x-pages :items="$products" />
        @endif
    </div>
</x-layout>
