<x-layout title="Lupa password">
    <form method="POST" action="{{ route('password.email') }}" class="max-w-sm space-y-4">
        @csrf
        <p>Tulis email akun Anda. Kami kirimkan tautan untuk membuat password baru.</p>
        <x-field name="email" label="Email" type="email" autocomplete="username" />
        <button class="btn w-full">Kirim tautan</button>
        <p><a href="{{ route('login') }}" class="link">Kembali ke halaman masuk</a></p>
    </form>
</x-layout>
