<x-admin title="Kategori">
    <x-errors />
    <ul class="mb-8 divide-y divide-line border-y border-line">
        @foreach ($categories as $category)
            <li class="flex flex-wrap items-center gap-3 py-3">
                <form method="POST" action="{{ route('admin.categories.update', $category) }}" class="flex gap-2">
                    @csrf @method('PATCH')
                    <label for="kategori-{{ $category->id }}" class="sr-only">Nama kategori {{ $category->name }}</label>
                    <input id="kategori-{{ $category->id }}" name="name" value="{{ $category->name }}" maxlength="100" required class="input">
                    <button class="btn btn-line">Simpan</button>
                </form>
                <span class="grow text-muted">{{ $category->products_count }} produk</span>
                @unless ($category->products_count)
                    <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Hapus kategori ini?')">
                        @csrf @method('DELETE')
                        <button class="min-h-11 underline" aria-label="Hapus {{ $category->name }}">Hapus</button>
                    </form>
                @endunless
            </li>
        @endforeach
    </ul>
    <form method="POST" action="{{ route('admin.categories.store') }}" class="flex max-w-md items-end gap-2">
        @csrf
        <div class="grow">
            <label for="name" class="mb-1 block font-medium">Kategori baru</label>
            <input id="name" name="name" maxlength="100" required class="input">
        </div>
        <button class="btn">Tambah</button>
    </form>
</x-admin>
