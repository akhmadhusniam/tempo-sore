<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    private array $form = [
        'name' => 'Budi',
        'email' => 'budi@example.com',
        'password' => 'rahasia123',
        'password_confirmation' => 'rahasia123',
    ];

    public function test_forms_render(): void
    {
        $this->get(route('login'))->assertOk();
        $this->get(route('register'))->assertOk();
    }

    public function test_registration_logs_in_as_customer_even_if_role_is_sent(): void
    {
        $this->post(route('register'), $this->form + ['role' => 'admin'])->assertRedirect(route('home'));

        $user = User::sole();
        $this->assertAuthenticatedAs($user);
        $this->assertSame('customer', $user->role);
        $this->assertTrue(Hash::check('rahasia123', $user->password));
    }

    public function test_registration_rejects_duplicate_email_and_weak_password(): void
    {
        User::factory()->create(['email' => 'budi@example.com']);

        $this->post(route('register'), ['password' => 'pendek', 'password_confirmation' => 'pendek'] + $this->form)
            ->assertSessionHasErrors(['email', 'password']);
        $this->assertSame(1, User::count());
    }

    public function test_login_returns_to_intended_page_and_logout_works(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->post(route('login'), ['email' => $admin->email, 'password' => 'password'])
            ->assertRedirect(route('admin.dashboard'));
        $this->get(route('admin.dashboard'))->assertOk();
        $this->post(route('logout'))->assertRedirect(route('home'));
        $this->assertGuest();
    }

    public function test_failed_login_does_not_reveal_whether_email_exists(): void
    {
        $user = User::factory()->create();

        foreach ([$user->email, 'tidakada@example.com'] as $email) {
            $this->post(route('login'), ['email' => $email, 'password' => 'salah'])
                ->assertSessionHasErrors(['email' => __('auth.failed')]);
        }
        $this->assertGuest();
    }

    public function test_login_is_blocked_after_five_failures(): void
    {
        $user = User::factory()->create();

        for ($i = 0; $i < 5; $i++) {
            $this->post(route('login'), ['email' => $user->email, 'password' => 'salah']);
        }

        $this->post(route('login'), ['email' => $user->email, 'password' => 'password'])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_customer_cannot_open_admin(): void
    {
        $this->actingAs(User::factory()->create())->get(route('admin.dashboard'))->assertForbidden();
    }
}
