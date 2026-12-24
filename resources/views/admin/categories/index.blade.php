<x-admin title="Jadwal">
    <x-errors />
    <p class="mb-6 max-w-prose text-soft">Setiap kategori punya jam sendiri. Jam menentukan urutannya di beranda dan menu. Foto paling pas berukuran 2000 x 800 dengan sisi kiri kosong untuk judul.</p>
    <ul class="mb-6 divide-y divide-line rounded-xl bg-white ring-1 ring-line">
        @foreach ($categories as $category)
            <li class="flex flex-wrap items-end gap-3 p-4 xl:flex-nowrap">
                @if ($category->photo)
                    <img src="{{ $category->photoUrl() }}" alt="" class="h-18 w-28 rounded-lg object-cover object-[80%_50%]">
                @endif
                <form method="POST" action="{{ route('admin.categories.update', $category) }}" enctype="multipart/form-data" class="grid grow items-end gap-3 sm:grid-cols-[110px_1fr_2fr] xl:grid-cols-[110px_1fr_2fr_1.4fr_auto]">
                    @csrf @method('PATCH')
                    <label class="text-sm text-muted">Jam<input name="starts_at" value="{{ $category->starts_at }}" placeholder="16.30" maxlength="5" class="input clock mt-1 h-11 py-0! text-2xl! text-ink"></label>
                    <label class="text-sm text-muted">Nama<input name="name" value="{{ $category->name }}" maxlength="100" required class="input mt-1 text-base text-ink"></label>
                    <label class="text-sm text-muted">Keterangan<input name="tagline" value="{{ $category->tagline }}" maxlength="100" class="input mt-1 text-base text-ink"></label>
                    <label class="text-sm text-muted max-xl:sm:col-span-2">Ganti foto<input type="file" name="photo" accept="image/jpeg,image/png,image/webp" class="input mt-1 text-sm text-ink"></label>
                    <button class="btn btn-line" aria-label="Simpan {{ $category->name }}">Simpan</button>
                </form>
                <div class="flex min-h-11 w-24 items-center text-soft">
                    @if ($category->products_count)
                        {{ $category->products_count }} produk
                    @else
                        <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Hapus kategori ini?')">
                            @csrf @method('DELETE')
                            <button class="link min-h-11" aria-label="Hapus {{ $category->name }}">Hapus</button>
                        </form>
                    @endif
                </div>
            </li>
        @endforeach
    </ul>
    <form method="POST" action="{{ route('admin.categories.store') }}" class="panel grid items-end gap-3 sm:grid-cols-[110px_1fr_2fr_auto]">
        @csrf
        <h2 class="text-2xl sm:col-span-4">Tambah kategori</h2>
        <x-field name="starts_at" label="Jam" :required="false" placeholder="19.30" maxlength="5" />
        <x-field name="name" label="Nama" maxlength="100" />
        <x-field name="tagline" label="Keterangan" :required="false" maxlength="100" />
        <button class="btn">Tambah</button>
    </form>
</x-admin>
