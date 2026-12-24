<x-layout title="Masuk">
    <form method="POST" action="{{ route('login') }}" class="max-w-sm space-y-4">
        @csrf
        <x-field name="email" label="Email" type="email" autocomplete="username" />
        <x-field name="password" label="Password" type="password" autocomplete="current-password" />
        <label class="flex items-center gap-2"><input type="checkbox" name="remember" value="1"> Ingat saya</label>
        <button class="w-full cursor-pointer rounded bg-stone-900 px-4 py-2 text-white hover:bg-stone-700">Masuk</button>
        <p>Belum punya akun? <a href="{{ route('register') }}" class="underline">Daftar</a></p>
    </form>
</x-layout>
