<?php

use App\Models\User;
use Illuminate\Support\Facades\Artisan;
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

    User::forceCreate($data + ['role' => 'admin']);
    $this->info('Admin dibuat.');

    return 0;
})->purpose('Membuat akun admin');
