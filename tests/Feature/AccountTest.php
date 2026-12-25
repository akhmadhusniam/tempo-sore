<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Tests\ShopTestCase;

class AccountTest extends ShopTestCase
{
    public function test_user_changes_name_only(): void
    {
        $this->get(route('account'))->assertRedirect(route('login'));
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('account'))->assertOk()->assertSee($user->email);
        $this->patch(route('account'), ['name' => 'Budi Baru', 'email' => 'lain@example.com', 'role' => 'admin'])->assertSessionHasNoErrors();
        $this->assertSame(['Budi Baru', $user->email, 'customer'], array_values($user->fresh()->only('name', 'email', 'role')));
    }

    public function test_password_change_needs_current_password_and_ends_other_sessions(): void
    {
        $user = User::factory()->create();
        $new = ['password' => 'rahasia-baru', 'password_confirmation' => 'rahasia-baru'];
        $this->post(route('login'), ['email' => $user->email, 'password' => 'password']);
        $this->get(route('account'))->assertOk();
        $otherDevice = session()->all();

        $this->put(route('account.password'), $new + ['current_password' => 'salah'])->assertSessionHasErrors(['current_password' => 'Password sekarang salah.']);
        $this->put(route('account.password'), $new + ['current_password' => 'password'])->assertSessionHasNoErrors();
        $this->assertTrue(Hash::check('rahasia-baru', $user->fresh()->password));
        $this->get(route('account'))->assertOk();

        $this->app['auth']->forgetGuards();
        $this->flushSession()->withSession($otherDevice)->get(route('account'))->assertRedirect(route('login'));
    }

    public function test_admin_password_needs_twelve_characters(): void
    {
        $this->actingAs($this->admin());
        $change = fn (string $password) => $this->put(route('account.password'), ['current_password' => 'password', 'password' => $password, 'password_confirmation' => $password]);

        $change('sebelas-kar')->assertSessionHasErrors('password');
        $change('duabelas-kar')->assertSessionHasNoErrors();
    }
}
