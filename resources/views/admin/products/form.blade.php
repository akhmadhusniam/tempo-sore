<x-admin :title="$product->exists ? $product->name : 'Tambah produk'">
    <x-errors />
    <form method="POST" action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}" class="grid max-w-2xl gap-4 sm:grid-cols-2">
        @csrf
        @if ($product->exists)
            @method('PUT')
        @endif
        <div class="sm:col-span-2"><x-field name="name" label="Nama produk" :value="$product->name" maxlength="200" /></div>
        <div>
            <label for="category_id" class="mb-1 block font-medium">Kategori</label>
            <select id="category_id" name="category_id" required class="input">
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <x-field name="price" label="Harga (rupiah, tanpa titik)" type="number" min="0" :value="$product->price" />
        <div class="sm:col-span-2">
            <label for="description" class="mb-1 block font-medium">Deskripsi</label>
            <textarea id="description" name="description" rows="5" maxlength="5000" required class="input">{{ old('description', $product->description) }}</textarea>
        </div>
        <label class="flex items-center gap-2 sm:col-span-2"><input type="checkbox" name="is_active" value="1" class="size-4 accent-court" @checked(old('_token') ? old('is_active') : $product->is_active)> Tampilkan di toko</label>
        <div class="sm:col-span-2"><button class="btn">Simpan produk</button></div>
    </form>

    @if ($product->exists)
        <section class="mt-12">
            <h2 class="mb-4 text-xl">Varian dan stok</h2>
            @if ($product->variants->isNotEmpty())
                <div class="overflow-x-auto">
                    <table class="table">
                        <thead><tr><th scope="col">Warna</th><th scope="col">Ukuran</th><th scope="col">SKU</th><th scope="col">Stok</th><th scope="col">Tambah atau kurangi stok</th></tr></thead>
                        <tbody>
                            @foreach ($product->variants as $variant)
                                <tr>
                                    <td>{{ $variant->color }}</td>
                                    <td>{{ $variant->size }}</td>
                                    <td>{{ $variant->sku }}</td>
                                    <td class="tabular-nums">{{ $variant->stock }}</td>
                                    <td>
                                        <form method="POST" action="{{ route('admin.variants.update', $variant) }}" class="flex items-center gap-3">
                                            @csrf @method('PATCH')
                                            <input type="number" name="adjustment" placeholder="+10 / -2" aria-label="Perubahan stok {{ $variant->sku }}" class="input !w-28">
                                            <label class="flex items-center gap-2"><input type="checkbox" name="is_active" value="1" class="size-4 accent-court" @checked($variant->is_active)> Dijual</label>
                                            <button class="btn btn-line" aria-label="Simpan {{ $variant->sku }}">Simpan</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
            <form method="POST" action="{{ route('admin.variants.store', $product) }}" class="mt-6 grid items-end gap-3 sm:grid-cols-5">
                @csrf
                <x-field name="color" label="Warna" maxlength="50" />
                <x-field name="size" label="Ukuran" maxlength="20" />
                <x-field name="sku" label="SKU" maxlength="100" />
                <x-field name="stock" label="Stok awal" type="number" min="0" />
                <button class="btn">Tambah varian</button>
            </form>
        </section>

        <section class="mt-12">
            <h2 class="mb-4 text-xl">Foto</h2>
            <ul class="mb-6 grid grid-cols-2 gap-4 sm:grid-cols-4 lg:grid-cols-6">
                @foreach ($product->images as $image)
                    <li>
                        <x-product-image :$image />
                        <form method="POST" action="{{ route('admin.images.destroy', $image) }}" onsubmit="return confirm('Hapus foto ini?')">
                            @csrf @method('DELETE')
                            <button class="min-h-11 underline" aria-label="Hapus foto {{ $image->alt_text }}">Hapus</button>
                        </form>
                    </li>
                @endforeach
            </ul>
            <form method="POST" action="{{ route('admin.images.store', $product) }}" enctype="multipart/form-data" class="grid max-w-2xl items-end gap-3 sm:grid-cols-[1fr_1fr_auto]">
                @csrf
                <x-field name="image" label="JPG, PNG, atau WebP (maks. 2 MB)" type="file" accept="image/jpeg,image/png,image/webp" />
                <x-field name="alt_text" label="Keterangan foto" maxlength="200" placeholder="Polo Baseline warna Hijau" />
                <button class="btn">Unggah</button>
            </form>
        </section>
    @endif
</x-admin>
