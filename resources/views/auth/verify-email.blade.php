<x-layout title="Verifikasi email dulu">
    <x-errors />
    <p class="mb-6 max-w-prose text-lg">Buka tautan yang kami kirim ke <strong>{{ auth()->user()->email }}</strong> sebelum checkout. Keranjang Anda tetap tersimpan.</p>
    <form method="POST" action="{{ route('verification.send') }}">
        @csrf
        <button class="btn">Kirim ulang email</button>
    </form>
</x-layout>
