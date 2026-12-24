<x-auth title="Lupa password" note="Ambil bola, mulai lagi">
    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
        @csrf
        <p class="text-soft">Tulis email akun Anda. Kami kirimkan tautan untuk membuat password baru.</p>
        <x-field name="email" label="Email" type="email" autocomplete="username" />
        <button class="btn w-full">Kirim tautan</button>
        <p><a href="{{ route('login') }}" class="link">Kembali ke halaman masuk</a></p>
    </form>
</x-auth>
