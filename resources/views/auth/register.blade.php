<x-layout title="Daftar">
    <form method="POST" action="{{ route('register') }}" class="max-w-sm space-y-4">
        @csrf
        <x-field name="name" label="Nama" maxlength="255" autocomplete="name" />
        <x-field name="email" label="Email" type="email" maxlength="255" autocomplete="username" />
        <x-field name="password" label="Password (minimal 8 karakter)" type="password" minlength="8" maxlength="72" autocomplete="new-password" />
        <x-field name="password_confirmation" label="Ulangi password" type="password" autocomplete="new-password" />
        <button class="w-full cursor-pointer rounded bg-stone-900 px-4 py-2 text-white hover:bg-stone-700">Daftar</button>
        <p>Sudah punya akun? <a href="{{ route('login') }}" class="underline">Masuk</a></p>
    </form>
</x-layout>
