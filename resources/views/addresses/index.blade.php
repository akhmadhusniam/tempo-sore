<x-layout title="Alamat">
    <ul class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
        @foreach ($addresses as $address)
            <li class="panel flex flex-col">
                <p class="mb-3 text-sm font-medium text-court">{{ $address->is_default ? 'Alamat utama' : '' }}&nbsp;</p>
                <p><span class="font-medium">{{ $address->recipient_name }}</span> <span class="text-soft">{{ $address->phone }}</span></p>
                <p class="mb-4 text-soft">{{ $address->full() }}</p>
                <div class="mt-auto flex items-center gap-5 border-t border-line pt-2">
                    <a href="{{ route('addresses.edit', $address) }}" class="link inline-flex min-h-11 items-center">Ubah</a>
                    <form method="POST" action="{{ route('addresses.destroy', $address) }}" onsubmit="return confirm('Hapus alamat ini?')">
                        @csrf @method('DELETE')
                        <button class="link min-h-11 text-soft">Hapus</button>
                    </form>
                </div>
            </li>
        @endforeach
        <li><a href="{{ route('addresses.create') }}" class="flex h-full min-h-40 items-center justify-center gap-2 rounded-xl border-2 border-dashed border-[#8a95a5] font-medium transition-colors hover:border-court hover:text-court"><x-icon name="plus" /> Tambah alamat</a></li>
    </ul>
</x-layout>
