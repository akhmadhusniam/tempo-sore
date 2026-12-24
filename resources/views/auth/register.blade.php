<x-auth title="Daftar" note="Pemain baru, silakan masuk lapangan">
    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf
        <x-field name="name" label="Nama" maxlength="255" autocomplete="name" />
        <x-field name="email" label="Email" type="email" maxlength="255" autocomplete="username" hint="Kami kirim tautan verifikasi ke sini" />
        <x-field name="password" label="Password" type="password" minlength="8" maxlength="72" autocomplete="new-password" hint="Minimal 8 karakter" />
        <x-field name="password_confirmation" label="Ulangi password" type="password" autocomplete="new-password" />
        <button class="btn w-full">Buat akun</button>
        <p class="text-soft">Sudah punya akun? <a href="{{ route('login') }}" class="link text-ink">Masuk</a></p>
    </form>
</x-auth>
