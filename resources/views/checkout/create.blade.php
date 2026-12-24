<x-layout title="Checkout">
    <x-errors />
    <form method="POST" action="{{ route('checkout') }}" class="grid gap-10 md:grid-cols-[1.3fr_1fr]">
        @csrf
        <input type="hidden" name="total" value="{{ $total }}">
        <fieldset>
            <legend class="mb-4 text-xl font-bold">Kirim ke</legend>
            <div class="space-y-3">
                @foreach ($addresses as $address)
                    <label class="flex cursor-pointer gap-3 border border-line bg-white p-4 has-checked:border-court has-checked:outline-1 has-checked:outline-court">
                        <input type="radio" name="address_id" value="{{ $address->id }}" required class="mt-1 size-4 accent-court" @checked(old('address_id', $addresses->first()->id) == $address->id)>
                        <span><strong>{{ $address->recipient_name }}</strong> ({{ $address->phone }})<br>{{ $address->full() }}</span>
                    </label>
                @endforeach
            </div>
            <a href="{{ route('addresses.index') }}" class="link mt-4 inline-block">Kelola alamat</a>
        </fieldset>
        <div class="panel self-start">
            <h2 class="mb-4 text-xl">Ringkasan</h2>
            <ul class="space-y-2">
                @foreach ($items as $item)
                    <li class="flex justify-between gap-4">
                        <span>{{ $item->quantity }} x {{ $item->variant->label() }}</span>
                        <span class="tabular-nums">@rupiah($item->total())</span>
                    </li>
                @endforeach
            </ul>
            <x-totals :$subtotal :$shipping :$total />
            <button class="btn btn-sun mt-6 w-full">Buat pesanan</button>
            <p class="mt-3 text-sm text-muted">Pembayaran memakai mode uji Midtrans. Tidak ada uang sungguhan yang ditagih dan barang tidak dikirim.</p>
        </div>
    </form>
</x-layout>
