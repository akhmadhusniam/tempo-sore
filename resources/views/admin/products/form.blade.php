<x-admin :title="$product->exists ? $product->name : 'Tambah produk'">
    @if ($product->exists && $product->is_active)
        <x-slot:actions><a href="{{ route('products.show', $product) }}" class="btn btn-line">Lihat di toko</a></x-slot:actions>
    @endif
    <x-errors />
    <div class="grid items-start gap-6 xl:grid-cols-[1.5fr_1fr]">
        <form method="POST" action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}" class="panel grid gap-5 sm:grid-cols-2">
            @csrf
            @if ($product->exists)
                @method('PUT')
            @endif
            <div class="sm:col-span-2"><x-field name="name" label="Nama produk" :value="$product->name" maxlength="200" /></div>
            <div>
                <label for="category_id" class="mb-1.5 block font-medium">Kategori</label>
                <select id="category_id" name="category_id" required class="input">
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <x-field name="price" label="Harga (rupiah, tanpa titik)" type="number" min="0" :value="$product->price" />
            <div class="grid gap-5 sm:col-span-2 sm:grid-cols-3">
                <x-field name="sale_price" label="Harga diskon" type="number" min="1" :value="$product->sale_price" :required="false" hint="Kosongkan jika tidak ada diskon" />
                <x-field name="sale_starts_on" label="Diskon mulai" type="date" :value="$product->sale_starts_on" :required="false" hint="Kosong: langsung berlaku" />
                <x-field name="sale_ends_on" label="Diskon selesai" type="date" :value="$product->sale_ends_on" :required="false" hint="Kosong: tanpa batas" />
            </div>
            <div class="sm:col-span-2">
                <label for="description" class="mb-1.5 block font-medium">Deskripsi</label>
                <textarea id="description" name="description" rows="4" maxlength="5000" required class="input">{{ old('description', $product->description) }}</textarea>
            </div>
            <x-field name="material" label="Bahan" :value="$product->material" :required="false" maxlength="200" />
            <x-field name="fit" label="Potongan" :value="$product->fit" :required="false" maxlength="200" />
            <div class="sm:col-span-2">
                <label for="care" class="mb-1.5 block font-medium">Perawatan</label>
                <textarea id="care" name="care" rows="2" maxlength="1000" class="input">{{ old('care', $product->care) }}</textarea>
            </div>
            <div class="sm:col-span-2">
                <label for="size_guide" class="mb-1.5 block font-medium">Panduan ukuran</label>
                <select id="size_guide" name="size_guide" class="input">
                    <option value="">Tidak ditampilkan</option>
                    @foreach (config('shop.size_guides') as $key => $guide)
                        <option value="{{ $key }}" @selected(old('size_guide', $product->size_guide) === $key)>{{ $guide['label'] }}</option>
                    @endforeach
                </select>
            </div>
            <label class="flex min-h-11 items-center gap-2"><input type="checkbox" name="is_active" value="1" class="size-4 accent-court" @checked(old('_token') ? old('is_active') : $product->is_active)> Tampilkan di toko</label>
            <button class="btn sm:justify-self-end">Simpan produk</button>
        </form>

        @if ($product->exists)
            <section class="panel" aria-labelledby="foto">
                <h2 id="foto" class="mb-4 text-2xl">Foto</h2>
                <ul class="mb-5 grid grid-cols-3 gap-3">
                    @foreach ($product->images as $image)
                        <li>
                            <x-product-image :$image :shadow="false" class="aspect-4/5 rounded-lg" />
                            <div class="flex items-center justify-between text-sm">
                                <span class="text-soft">{{ $image->color }}</span>
                                <form method="POST" action="{{ route('admin.images.destroy', $image) }}" onsubmit="return confirm('Hapus foto ini?')">
                                    @csrf @method('DELETE')
                                    <button class="link min-h-11 text-soft" aria-label="Hapus foto {{ $image->alt_text }}">Hapus</button>
                                </form>
                            </div>
                        </li>
                    @endforeach
                </ul>
                <form method="POST" action="{{ route('admin.images.store', $product) }}" enctype="multipart/form-data" class="grid gap-4 border-t border-line pt-5">
                    @csrf
                    <x-field name="image" label="Unggah foto" type="file" accept="image/jpeg,image/png,image/webp" hint="JPG, PNG, atau WebP, maksimal 2 MB" />
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="foto-warna" class="mb-1.5 block font-medium">Untuk warna</label>
                            <select id="foto-warna" name="color" class="input">
                                <option value="">Semua warna</option>
                                @foreach ($product->variants->pluck('color')->unique() as $color)
                                    <option @selected(old('alt_text') && old('color') === $color)>{{ $color }}</option>
                                @endforeach
                            </select>
                        </div>
                        <x-field name="alt_text" label="Keterangan foto" maxlength="200" />
                    </div>
                    <button class="btn btn-line">Unggah</button>
                </form>
            </section>
        @endif
    </div>

    @if ($product->exists)
        <section id="varian" class="mt-6 overflow-hidden rounded-xl bg-white ring-1 ring-line" aria-labelledby="judul-varian">
            <div class="flex items-baseline justify-between px-4 pt-5 pb-3"><h2 id="judul-varian" class="text-2xl">Varian dan stok</h2><a href="{{ route('admin.stock.index', ['q' => $product->name]) }}" class="link">Riwayat stok</a></div>
            @if ($product->variants->isNotEmpty())
                <div class="overflow-x-auto">
                    <table class="table">
                        <thead><tr><th scope="col">Warna</th><th scope="col">Ukuran</th><th scope="col">SKU</th><th scope="col" class="num">Stok</th><th scope="col">Tambah atau kurangi</th></tr></thead>
                        <tbody>
                            @foreach ($product->variants as $variant)
                                <tr>
                                    <td>{{ $variant->color }}</td>
                                    <td class="font-medium">{{ $variant->size }}</td>
                                    <td class="text-soft">{{ $variant->sku }}</td>
                                    <td @class(['num font-medium', 'text-bad' => ! $variant->stock])>{{ $variant->stock }}</td>
                                    <td class="!py-1.5">
                                        <form method="POST" action="{{ route('admin.variants.update', $variant) }}" class="flex items-center gap-3">
                                            @csrf @method('PATCH')
                                            <input type="number" name="adjustment" placeholder="+10 / -2" aria-label="Perubahan stok {{ $variant->sku }}" class="input min-h-9! w-28! py-1!">
                                            <label class="flex min-h-9 items-center gap-2"><input type="checkbox" name="is_active" value="1" class="size-4 accent-court" @checked($variant->is_active)> Dijual</label>
                                            <button class="btn btn-line btn-small" aria-label="Simpan {{ $variant->sku }}">Simpan</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
            <form method="POST" action="{{ route('admin.variants.store', $product) }}" class="grid items-end gap-3 border-t border-line bg-page p-4 sm:grid-cols-5">
                @csrf
                <x-field name="color" label="Warna" id="varian-warna" maxlength="50" />
                <x-field name="size" label="Ukuran" maxlength="20" />
                <x-field name="sku" label="SKU" maxlength="100" />
                <x-field name="stock" label="Stok awal" type="number" min="0" />
                <button class="btn">Tambah varian</button>
            </form>
        </section>
    @endif
</x-admin>
