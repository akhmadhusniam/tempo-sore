@php($min = \App\Http\Controllers\AccountController::minPassword(request()))
<x-layout title="Akun">
    <div class="max-w-md space-y-12">
        <form method="POST" action="{{ route('account') }}" class="space-y-5">
            @csrf @method('PATCH')
            <x-field name="name" label="Nama" :value="auth()->user()->name" maxlength="255" autocomplete="name" />
            <p class="text-soft">Email: <span class="break-all text-ink">{{ auth()->user()->email }}</span></p>
            <button class="btn">Simpan nama</button>
        </form>
        <form method="POST" action="{{ route('account.password') }}" class="space-y-5">
            @csrf @method('PUT')
            <h2 class="text-3xl">Ganti password</h2>
            <input type="hidden" autocomplete="username" value="{{ auth()->user()->email }}">
            <x-field name="current_password" label="Password sekarang" type="password" autocomplete="current-password" />
            <x-field name="password" label="Password baru" type="password" :minlength="$min" maxlength="72" autocomplete="new-password" hint="Minimal {{ $min }} karakter. Perangkat lain akan keluar otomatis." />
            <x-field name="password_confirmation" label="Ulangi password baru" type="password" autocomplete="new-password" />
            <button class="btn">Ganti password</button>
        </form>
    </div>
</x-layout>
