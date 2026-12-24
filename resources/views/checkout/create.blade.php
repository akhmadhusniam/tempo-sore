<x-layout title="Checkout">
    <x-errors />
    <form method="POST" action="{{ route('checkout') }}" class="grid gap-8 lg:grid-cols-[1.7fr_1fr] lg:gap-12">
        @csrf
        <input type="hidden" name="total" value="{{ $total }}">
        <div class="space-y-10">
            <fieldset>
                <legend class="mb-4 font-board text-2xl font-semibold">Kirim ke</legend>
                <div class="grid gap-3">
                    @foreach ($addresses as $address)
                        <label class="flex cursor-pointer gap-4 rounded-xl bg-white p-5 ring-1 ring-line transition-shadow ring-inset hover:ring-ink has-checked:ring-2 has-checked:ring-court">
                            <input type="radio" name="address_id" value="{{ $address->id }}" required class="mt-1 size-4 shrink-0 accent-court" @checked(old('address_id', $addresses->first()->id) == $address->id)>
                            <span><span class="font-medium">{{ $address->recipient_name }}</span> <span class="text-soft">{{ $address->phone }}</span><br>{{ $address->full() }}</span>
                        </label>
                    @endforeach
                </div>
                <a href="{{ route('addresses.index') }}" class="link mt-3 inline-flex min-h-11 items-center">Kelola alamat</a>
            </fieldset>
            <section>
                <h2 class="mb-4 text-2xl">Yang dikirim</h2>
                <ul class="divide-y divide-line border-y border-line">
                    @foreach ($items as $item)
                        @php($images = $item->variant->product->images)
                        <li class="flex items-center gap-4 py-3">
                            <x-product-image :image="$images->firstWhere('color', $item->variant->color) ?? $images->first()" :shadow="false" class="size-16 shrink-0 rounded-lg" />
                            <span class="grow"><span class="font-medium">{{ $item->variant->product->name }}</span><br><span class="text-sm text-soft">{{ $item->variant->color }}, {{ $item->variant->size }}, {{ $item->quantity }} buah</span></span>
                            <span class="tabular-nums">@rupiah($item->total())</span>
                        </li>
                    @endforeach
                </ul>
            </section>
        </div>
        <div class="panel self-start lg:sticky lg:top-8">
            <h2 class="mb-5 text-2xl">Total pesanan</h2>
            <x-totals :$subtotal :$shipping :$total />
            <button class="btn mt-6 w-full">Buat pesanan</button>
            <p class="mt-4 text-sm text-muted">Dengan membuat pesanan, Anda menyetujui <a href="{{ route('help.returns') }}" class="link">ketentuan penukaran</a>.</p>
            @sandbox
                <p class="mt-4 text-sm text-muted">Pembayaran memakai mode uji Midtrans. Tidak ada uang sungguhan yang ditagih dan barang tidak dikirim.</p>
            @endsandbox
        </div>
    </form>
</x-layout>
