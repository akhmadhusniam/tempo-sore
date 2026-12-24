<x-layout title="Alamat">
    @if ($addresses->isEmpty())
        <p class="mb-6 text-lg">Belum ada alamat tersimpan.</p>
    @else
        <ul class="mb-6 grid gap-4 md:grid-cols-2">
            @foreach ($addresses as $address)
                <li class="panel">
                    <p><strong>{{ $address->recipient_name }}</strong> ({{ $address->phone }})</p>
                    <p>{{ $address->full() }}</p>
                    @if ($address->is_default)
                        <p class="mt-2 font-semibold text-court">Alamat utama</p>
                    @endif
                    <div class="mt-3 flex items-center gap-5">
                        <a href="{{ route('addresses.edit', $address) }}" class="link">Ubah</a>
                        <form method="POST" action="{{ route('addresses.destroy', $address) }}" onsubmit="return confirm('Hapus alamat ini?')">
                            @csrf @method('DELETE')
                            <button class="min-h-11 underline">Hapus</button>
                        </form>
                    </div>
                </li>
            @endforeach
        </ul>
    @endif
    <a href="{{ route('addresses.create') }}" class="btn">Tambah alamat</a>
</x-layout>
