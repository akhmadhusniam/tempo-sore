<x-auth title="Masuk">
    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf
        <x-field name="email" label="Email" type="email" autocomplete="username" />
        <x-field name="password" label="Password" type="password" autocomplete="current-password" />
        <div class="flex items-center justify-between">
            <label class="flex min-h-11 items-center gap-2"><input type="checkbox" name="remember" value="1" class="size-4 accent-court"> Ingat saya</label>
            <a href="{{ route('password.request') }}" class="link">Lupa password?</a>
        </div>
        <button class="btn w-full">Masuk</button>
        <p class="text-soft">Belum punya akun? <a href="{{ route('register') }}" class="link text-ink">Daftar</a></p>
    </form>
</x-auth>
