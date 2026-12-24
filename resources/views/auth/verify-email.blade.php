<x-auth title="Verifikasi email dulu" note="Tinggal satu langkah sebelum main">
    <x-errors />
    <p class="mb-6 text-soft">Buka tautan yang kami kirim ke <strong class="font-medium text-ink">{{ auth()->user()->email }}</strong> sebelum checkout. Keranjang Anda tetap tersimpan.</p>
    <form method="POST" action="{{ route('verification.send') }}">
        @csrf
        <button class="btn w-full">Kirim ulang email</button>
    </form>
</x-auth>
