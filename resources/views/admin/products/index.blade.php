<x-admin title="Produk">
    <x-slot:actions><a href="{{ route('admin.products.create') }}" class="btn"><x-icon name="plus" /> Tambah produk</a></x-slot:actions>
    <x-admin-search :$search placeholder="Nama produk" />
    @if ($products->isEmpty())
        <p class="panel text-soft">Tidak ada produk yang cocok.</p>
    @else
    <div class="overflow-x-auto rounded-xl bg-white ring-1 ring-line">
        <table class="table">
            <thead><tr><th scope="col">Produk</th><th scope="col">Kategori</th><th scope="col">Status</th><th scope="col" class="num">Total stok</th><th scope="col" class="num">Harga</th></tr></thead>
            <tbody>
                @foreach ($products as $product)
                    <tr>
                        <td><a href="{{ route('admin.products.edit', $product) }}" class="group flex items-center gap-3 font-medium"><x-product-image :image="$product->images->first()" :shadow="false" class="size-11 shrink-0 rounded-md [&_p]:hidden" /><span class="underline-offset-4 group-hover:underline">{{ $product->name }}</span></a></td>
                        <td>{{ $product->category->name }}</td>
                        <td @class(['text-muted' => ! $product->is_active])>{{ $product->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                        <td class="num">{{ (int) $product->variants_sum_stock }}</td>
                        <td class="num">@rupiah($product->price)</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <x-pages :items="$products" />
    @endif
</x-admin>
