<x-layout :title="$product->name" :heading="false">
    <div class="mx-auto grid max-w-6xl gap-8 px-4 py-10 md:grid-cols-2 md:gap-12">
        <div class="grid grid-cols-2 gap-3 self-start md:grid-cols-1">
            @forelse ($product->images as $image)
                <x-product-image :image="$image" />
            @empty
                <x-product-image :image="null" />
            @endforelse
        </div>
        <div class="md:sticky md:top-6 md:self-start">
            <a href="{{ route('products.index', ['kategori' => $product->category->slug]) }}" class="link">{{ $product->category->name }}</a>
            <h1 class="mt-3 text-4xl sm:text-5xl">{{ $product->name }}</h1>
            <p class="mt-3 text-2xl">@rupiah($product->price)</p>
            <p class="mt-5 max-w-prose whitespace-pre-line">{{ $product->description }}</p>

            @php($available = $colors->flatten()->contains(fn ($variant) => $variant->stock > 0))
            <form method="POST" action="{{ route('cart.store') }}" class="mt-8">
                @csrf
                <x-errors />
                @foreach ($colors as $color => $variants)
                    <fieldset class="mb-5">
                        <legend class="mb-2 font-semibold">{{ $color }}</legend>
                        <div class="flex flex-wrap gap-2">
                            @foreach ($variants as $variant)
                                <label class="flex min-h-14 min-w-18 cursor-pointer flex-col items-center justify-center border border-[#87918a] bg-white px-3 py-1 has-checked:border-court has-checked:bg-court has-checked:text-white has-focus-visible:outline-3 has-focus-visible:outline-offset-2 has-focus-visible:outline-sun has-disabled:cursor-not-allowed has-disabled:border-line has-disabled:bg-transparent has-disabled:text-muted">
                                    <input type="radio" name="variant_id" value="{{ $variant->id }}" required class="sr-only" @disabled(! $variant->stock) @checked(old('variant_id') == $variant->id)>
                                    <span class="font-semibold">{{ $variant->size }}</span>
                                    <span class="text-xs">{{ $variant->stock ? "sisa {$variant->stock}" : 'habis' }}</span>
                                </label>
                            @endforeach
                        </div>
                    </fieldset>
                @endforeach
                @if ($available)
                    <div class="flex items-end gap-3">
                        <div class="w-24">
                            <label for="quantity" class="mb-1 block font-medium">Jumlah</label>
                            <input id="quantity" name="quantity" type="number" min="1" value="{{ old('quantity', 1) }}" required class="input">
                        </div>
                        <button class="btn btn-sun grow">Masukkan keranjang</button>
                    </div>
                @else
                    <p class="font-semibold">Stok habis untuk semua ukuran dan warna.</p>
                @endif
            </form>
        </div>
    </div>
</x-layout>
