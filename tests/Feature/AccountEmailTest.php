<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use RuntimeException;
use Tests\ShopTestCase;

class AccountEmailTest extends ShopTestCase
{
    private array $registration = [
        'name' => 'Budi', 'email' => 'budi@example.com', 'password' => 'rahasia123', 'password_confirmation' => 'rahasia123',
    ];

    public function test_new_buyer_must_verify_before_checkout_and_then_returns_there(): void
    {
        Notification::fake();
        $this->post(route('register'), $this->registration);
        $user = User::sole();
        $user->cartItems()->create(['product_variant_id' => $this->variant()->id, 'quantity' => 1]);

        $this->get(route('cart.index'))->assertOk();
        $this->get(route('checkout'))->assertRedirect(route('verification.notice'));
        $this->post(route('checkout'))->assertRedirect(route('verification.notice'));
        $this->get(route('checkout'));
        $this->get(route('verification.notice'))->assertOk()->assertSee('budi@example.com');
        $this->post(route('verification.send'))->assertSessionHasNoErrors();
        Notification::assertSentToTimes($user, VerifyEmail::class, 2);

        $url = Notification::sent($user, VerifyEmail::class)->first()->toMail($user)->actionUrl;
        $this->get($url.'x')->assertForbidden();
        $this->assertFalse($user->fresh()->hasVerifiedEmail());
        $this->get($url)->assertRedirect(route('checkout'));
        $this->assertTrue($user->fresh()->hasVerifiedEmail());
    }

    public function test_verification_link_of_another_user_is_rejected(): void
    {
        $user = User::factory()->unverified()->create();
        $url = (new VerifyEmail)->toMail($user)->actionUrl;

        $this->actingAs(User::factory()->unverified()->create())->get($url)->assertForbidden();
        $this->assertFalse($user->fresh()->hasVerifiedEmail());
    }

    public function test_registration_survives_mail_failure(): void
    {
        Notification::shouldReceive('send')->andThrow(new RuntimeException('SMTP mati'));

        $this->post(route('register'), $this->registration)->assertRedirect(route('home'));
        $this->assertAuthenticatedAs(User::sole());
        $this->post(route('verification.send'))->assertSessionHasErrors();
    }

    public function test_forgot_password_gives_the_same_answer_for_any_email(): void
    {
        Notification::fake();
        $user = User::factory()->create();

        foreach ([$user->email, $user->email, 'tidakada@example.com'] as $email) {
            $this->post(route('password.email'), ['email' => $email])
                ->assertSessionHasNoErrors()->assertSessionHas('status', __('passwords.sent'));
        }
        Notification::assertSentTimes(ResetPassword::class, 1);
    }

    public function test_reset_link_works_once_and_not_after_an_hour(): void
    {
        Notification::fake();
        $user = User::factory()->create();
        $form = fn (string $password) => [
            'token' => Notification::sent($user, ResetPassword::class)->last()->token,
            'email' => $user->email, 'password' => $password, 'password_confirmation' => $password,
        ];

        $this->post(route('password.email'), ['email' => $user->email]);
        $url = Notification::sent($user, ResetPassword::class)->last()->toMail($user)->actionUrl;
        $this->get($url)->assertOk()->assertSee($user->email);
        $this->post(route('password.update'), $form('pendek'))->assertSessionHasErrors('password');
        $this->post(route('password.update'), ['token' => 'salah'] + $form('password-baru'))->assertSessionHasErrors('email');
        $this->post(route('password.update'), $form('password-baru'))->assertRedirect(route('login'));
        $this->assertTrue(Hash::check('password-baru', $user->fresh()->password));
        $this->post(route('password.update'), $form('password-lain'))->assertSessionHasErrors('email');

        $this->travel(2)->minutes();
        $this->post(route('password.email'), ['email' => $user->email]);
        $this->travel(61)->minutes();
        $this->post(route('password.update'), $form('password-lain'))->assertSessionHasErrors('email');
        $this->assertTrue(Hash::check('password-baru', $user->fresh()->password));
    }

    public function test_password_change_ends_existing_sessions(): void
    {
        $user = User::factory()->create();
        $this->post(route('login'), ['email' => $user->email, 'password' => 'password']);
        $this->get(route('orders.index'))->assertOk();

        $user->update(['password' => 'password-baru']);
        Auth::forgetGuards();

        $this->get(route('orders.index'))->assertRedirect(route('login'));
    }
}
