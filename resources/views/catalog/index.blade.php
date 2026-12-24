<x-layout title="Produk">
    <form method="GET" action="{{ route('products.index') }}" role="search" class="mb-6 flex max-w-lg gap-2">
        @if ($category)
            <input type="hidden" name="kategori" value="{{ $category }}">
        @endif
        <label for="q" class="sr-only">Cari produk</label>
        <input id="q" name="q" type="search" maxlength="100" value="{{ $search }}" placeholder="Cari nama produk" class="input">
        <button class="btn">Cari</button>
    </form>
    <nav aria-label="Kategori" class="mb-10 flex flex-wrap gap-x-6 gap-y-1">
        @foreach ($categories->prepend(null) as $option)
            <a href="{{ route('products.index', array_filter(['kategori' => $option?->slug, 'q' => $search])) }}"
                @if ($category === $option?->slug) aria-current="page" @endif
                class="border-b-3 border-transparent py-2 hover:border-line aria-[current]:border-sun aria-[current]:font-semibold">{{ $option?->name ?? 'Semua' }}</a>
        @endforeach
    </nav>
    @if ($products->isEmpty())
        <p class="text-lg">Tidak ada produk yang cocok. <a href="{{ route('products.index') }}" class="link">Lihat semua produk</a></p>
    @else
        <x-product-grid :products="$products" />
        <x-pages :items="$products" />
    @endif
</x-layout>
