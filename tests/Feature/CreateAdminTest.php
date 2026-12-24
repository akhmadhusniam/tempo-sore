<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CreateAdminTest extends TestCase
{
    use RefreshDatabase;

    private function createWithPassword(string $password, int $exitCode): void
    {
        $this->artisan('admin:create')
            ->expectsQuestion('Nama', 'Sari')
            ->expectsQuestion('Email', 'sari@example.com')
            ->expectsQuestion('Password (minimal 12 karakter, tidak ditampilkan)', $password)
            ->assertExitCode($exitCode);
    }

    public function test_creates_admin_with_hashed_password(): void
    {
        $this->createWithPassword('kata-sandi-panjang', 0);

        $user = User::sole();
        $this->assertSame('admin', $user->role);
        $this->assertTrue(Hash::check('kata-sandi-panjang', $user->password));
    }

    public function test_rejects_short_password(): void
    {
        $this->createWithPassword('pendek', 1);

        $this->assertSame(0, User::count());
    }
}
