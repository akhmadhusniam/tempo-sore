<?php

use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

Artisan::command('admin:create', function () {
    $data = [
        'name' => $this->ask('Nama'),
        'email' => $this->ask('Email'),
        'password' => $this->secret('Password (minimal 12 karakter, tidak ditampilkan)'),
    ];

    $validator = Validator::make($data, [
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
        'password' => ['required', 'string', Password::min(12)->max(72)],
    ]);

    if ($validator->fails()) {
        foreach ($validator->errors()->all() as $error) {
            $this->error($error);
        }

        return 1;
    }

    User::forceCreate($data + ['role' => 'admin', 'email_verified_at' => now()]);
    $this->info('Admin dibuat.');

    return 0;
})->purpose('Membuat akun admin');

Artisan::command('orders:expire', function () {
    Order::where('status', 'pending_payment')->where('expires_at', '<=', now())
        ->eachById(fn (Order $order) => $order->release('expired'));
})->purpose('Menutup pesanan yang lewat batas bayar dan mengembalikan stoknya');

Schedule::command('orders:expire')->everyMinute();
