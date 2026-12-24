<x-layout :title="$address->exists ? 'Ubah alamat' : 'Tambah alamat'">
    <form method="POST" action="{{ $address->exists ? route('addresses.update', $address) : route('addresses.store') }}" class="grid max-w-2xl gap-4 sm:grid-cols-2">
        @csrf
        @if ($address->exists)
            @method('PUT')
        @endif
        <x-field name="recipient_name" label="Nama penerima" :value="$address->recipient_name" maxlength="255" autocomplete="name" />
        <x-field name="phone" label="Nomor HP" type="tel" :value="$address->phone" autocomplete="tel" placeholder="081234567890" />
        <div class="sm:col-span-2"><x-field name="street" label="Jalan dan nomor rumah" :value="$address->street" maxlength="255" autocomplete="street-address" /></div>
        <x-field name="district" label="Kecamatan" :value="$address->district" maxlength="255" />
        <x-field name="city" label="Kota atau kabupaten" :value="$address->city" maxlength="255" />
        <x-field name="province" label="Provinsi" :value="$address->province" maxlength="255" />
        <x-field name="postal_code" label="Kode pos" :value="$address->postal_code" inputmode="numeric" maxlength="5" autocomplete="postal-code" />
        @unless ($address->is_default)
            <label class="flex items-center gap-2 sm:col-span-2"><input type="checkbox" name="is_default" value="1" class="size-4 accent-court" @checked(old('is_default'))> Jadikan alamat utama</label>
        @endunless
        <div class="sm:col-span-2"><button class="btn">Simpan alamat</button></div>
    </form>
</x-layout>
