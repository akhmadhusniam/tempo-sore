<x-article title="Hubungi kami" intro="Tanya ukuran, stok, atau pesanan Anda. Kami membalas lewat email.">
    <form method="POST" action="{{ route('contact') }}" class="panel grid gap-5 sm:grid-cols-2">
        @csrf
        <x-field name="name" label="Nama" :value="auth()->user()?->name" maxlength="100" autocomplete="name" />
        <x-field name="email" label="Email" type="email" :value="auth()->user()?->email" maxlength="255" autocomplete="email" />
        <div class="sm:col-span-2"><x-field name="order_number" label="Nomor pesanan (jika ada)" :value="is_string(request('pesanan')) ? request('pesanan') : null" :required="false" maxlength="30" placeholder="TS-261224-ABCD1234" /></div>
        <div class="sm:col-span-2">
            <label for="body" class="mb-1.5 block font-medium">Pesan</label>
            <textarea id="body" name="body" rows="6" maxlength="3000" required @error('body') aria-invalid="true" aria-describedby="body-info" @enderror class="input">{{ old('body') }}</textarea>
            @error('body') <p id="body-info" class="mt-1.5 text-sm text-bad">{{ $message }}</p> @enderror
        </div>
        <button class="btn sm:justify-self-start">Kirim pesan</button>
    </form>
    <p>Mungkin jawabannya sudah ada di halaman <a href="{{ route('help.shipping') }}">pengiriman</a> atau <a href="{{ route('help.returns') }}">penukaran</a>.</p>
</x-article>
