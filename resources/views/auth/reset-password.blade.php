<x-auth title="Buat password baru" note="Ambil bola, mulai lagi">
    <form method="POST" action="{{ route('password.update') }}" class="space-y-5">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <x-field name="email" label="Email" type="email" :value="$email" autocomplete="username" />
        <x-field name="password" label="Password baru" type="password" minlength="8" maxlength="72" autocomplete="new-password" hint="Minimal 8 karakter" />
        <x-field name="password_confirmation" label="Ulangi password baru" type="password" autocomplete="new-password" />
        <button class="btn w-full">Simpan password</button>
        <p><a href="{{ route('password.request') }}" class="link">Minta tautan baru</a></p>
    </form>
</x-auth>
