<x-admin title="Produk">
    <a href="{{ route('admin.products.create') }}" class="btn mb-6">Tambah produk</a>
    <div class="overflow-x-auto">
        <table class="table">
            <thead><tr><th scope="col">Nama</th><th scope="col">Kategori</th><th scope="col">Harga</th><th scope="col">Total stok</th><th scope="col">Status</th></tr></thead>
            <tbody>
                @foreach ($products as $product)
                    <tr>
                        <td><a href="{{ route('admin.products.edit', $product) }}" class="link">{{ $product->name }}</a></td>
                        <td>{{ $product->category->name }}</td>
                        <td class="tabular-nums">@rupiah($product->price)</td>
                        <td class="tabular-nums">{{ (int) $product->variants_sum_stock }}</td>
                        <td>{{ $product->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <x-pages :items="$products" />
</x-admin>
