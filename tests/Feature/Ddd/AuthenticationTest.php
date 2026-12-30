<?php

declare(strict_types=1);

namespace Tests\Feature\Ddd;

use App\Infrastructure\Auth\AuthUser;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Notification;
use Tests\Concerns\InteractsWithUsers;
use Tests\TestCase;

final class AuthenticationTest extends TestCase
{
    use InteractsWithUsers, RefreshDatabase;

    public function test_guest_pages_render(): void
    {
        foreach (['login', 'register', 'password.request'] as $name) {
            $this->get(route($name))->assertOk();
        }

        $this->get(route('password.reset', 'abc'))->assertOk();
    }

    public function test_guests_are_sent_to_the_login_page(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
    }

    public function test_login_starts_a_session(): void
    {
        $user = $this->createUser(attributes: ['email' => 'budi@example.test']);

        $this->post(route('login.store'), ['email' => 'BUDI@example.test', 'password' => 'password123'])
            ->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);
        $this->get(route('dashboard'))->assertOk()->assertSee('budi@example.test');
    }

    public function test_remember_me_sets_the_recaller_cookie(): void
    {
        $user = $this->createUser();

        $this->post(route('login.store'), ['email' => $user->email, 'password' => 'password123', 'remember' => '1'])
            ->assertCookie(Auth::guard('web')->getRecallerName());
    }

    public function test_wrong_password_and_unknown_email_are_rejected(): void
    {
        $user = $this->createUser();

        $this->post(route('login.store'), ['email' => $user->email, 'password' => 'salah-salah'])
            ->assertSessionHasErrors('email');
        $this->post(route('login.store'), ['email' => 'tidak-ada@example.test', 'password' => 'password123'])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_login_is_rate_limited(): void
    {
        $user = $this->createUser();

        foreach (range(1, 5) as $attempt) {
            $this->post(route('login.store'), ['email' => $user->email, 'password' => 'salah-salah']);
        }

        $this->post(route('login.store'), ['email' => $user->email, 'password' => 'password123'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_logout_ends_the_session(): void
    {
        $this->actingAsUser();

        $this->post(route('logout'))->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_register_creates_a_user_without_permissions(): void
    {
        $this->post(route('register.store'), [
            'name' => 'Sari',
            'email' => 'Sari@Example.test',
            'password' => 'rahasia-123',
            'password_confirmation' => 'rahasia-123',
        ])->assertRedirect(route('dashboard'));

        $user = AuthUser::query()->where('email', 'sari@example.test')->firstOrFail();
        $this->assertAuthenticatedAs($user);
        $this->assertCount(0, $user->getAllPermissions());
    }

    public function test_register_rejects_a_taken_email(): void
    {
        $this->createUser(attributes: ['email' => 'Sari@Example.test']);

        $this->post(route('register.store'), [
            'name' => 'Sari',
            'email' => 'sari@example.test',
            'password' => 'rahasia-123',
            'password_confirmation' => 'rahasia-123',
        ])->assertSessionHasErrors('email');
    }

    public function test_password_can_be_reset_with_the_emailed_link(): void
    {
        Notification::fake();
        $user = $this->createUser();

        $this->post(route('password.email'), ['email' => $user->email])->assertSessionHas('status');

        $token = '';
        Notification::assertSentTo($user, ResetPassword::class, function (ResetPassword $mail) use (&$token): bool {
            $token = $mail->token;

            return true;
        });

        $this->post(route('password.update'), [
            'token' => $token,
            'email' => $user->email,
            'password' => 'password-baru-1',
            'password_confirmation' => 'password-baru-1',
        ])->assertRedirect(route('login'));

        $this->assertTrue(Hash::check('password-baru-1', $user->refresh()->password));
    }

    public function test_reset_link_does_not_reveal_unknown_emails(): void
    {
        Notification::fake();

        $this->post(route('password.email'), ['email' => 'asing@example.test'])
            ->assertSessionHas('status')
            ->assertSessionHasNoErrors();

        Notification::assertNothingSent();
    }

    public function test_recaptcha_is_enforced_when_enabled(): void
    {
        config()->set('ddd.recaptcha.enabled', true);
        config()->set('ddd.recaptcha.secret_key', 'secret');
        Http::fake(['www.google.com/*' => Http::sequence()
            ->push(['success' => false])
            ->push(['success' => true, 'action' => 'login', 'score' => 0.9])]);

        $user = $this->createUser();
        $credentials = ['email' => $user->email, 'password' => 'password123'];

        $this->post(route('login.store'), $credentials)->assertSessionHasErrors('recaptcha_token');
        $this->post(route('login.store'), $credentials + ['recaptcha_token' => 'buruk'])->assertSessionHasErrors('general');
        $this->assertGuest();

        $this->post(route('login.store'), $credentials + ['recaptcha_token' => 'baik']);
        $this->assertAuthenticatedAs($user);
    }

    public function test_google_login_is_off_until_configured(): void
    {
        $this->post(route('login.google'), ['id_token' => 'x'])->assertSessionHasErrors('general');
        $this->assertGuest();
    }

    public function test_google_login_links_a_registered_gmail_user(): void
    {
        config()->set('ddd.google.client_id', 'client-id');
        $user = $this->createUser(attributes: ['email' => 'budi@gmail.com']);
        $this->fakeGoogle(['email' => 'budi@gmail.com']);

        $this->post(route('login.google'), ['id_token' => 'x'])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);
        $this->assertSame('google-123', $user->refresh()->google_sub);
    }

    public function test_google_login_does_not_link_an_unverified_account(): void
    {
        config()->set('ddd.google.client_id', 'client-id');
        $user = $this->createUser(attributes: ['email' => 'budi@gmail.com', 'email_verified_at' => null]);
        $this->fakeGoogle(['email' => 'budi@gmail.com']);

        $this->post(route('login.google'), ['id_token' => 'x'])->assertSessionHasErrors('email');

        $this->assertGuest();
        $this->assertNull($user->refresh()->google_sub);
    }

    public function test_google_token_for_another_application_is_rejected(): void
    {
        config()->set('ddd.google.client_id', 'client-id');
        $this->fakeGoogle(['aud' => 'aplikasi-lain']);

        $this->post(route('login.google'), ['id_token' => 'x'])->assertSessionHasErrors('general');
        $this->assertGuest();
    }

    public function test_google_login_does_not_register_strangers(): void
    {
        config()->set('ddd.google.client_id', 'client-id');
        $this->fakeGoogle(['email' => 'asing@gmail.com']);

        $this->post(route('login.google'), ['id_token' => 'x'])->assertSessionHasErrors('email');

        $this->assertDatabaseMissing('users', ['email' => 'asing@gmail.com']);
    }

    public function test_make_admin_command_grants_full_access(): void
    {
        $this->artisan('app:make-admin', ['email' => 'bos@example.test', '--password' => 'rahasia-123'])
            ->assertSuccessful();

        $this->post(route('login.store'), ['email' => 'bos@example.test', 'password' => 'rahasia-123'])
            ->assertRedirect(route('dashboard'));

        $this->assertTrue(AuthUser::query()->where('email', 'bos@example.test')->firstOrFail()->hasRole('admin', 'web'));
    }

    /** @param array<string, string> $claims */
    private function fakeGoogle(array $claims): void
    {
        Http::fake(['oauth2.googleapis.com/*' => Http::response($claims + [
            'aud' => 'client-id',
            'iss' => 'https://accounts.google.com',
            'sub' => 'google-123',
            'email' => 'budi@gmail.com',
            'email_verified' => 'true',
            'name' => 'Budi',
            'picture' => 'https://example.test/budi.png',
            'exp' => (string) (time() + 3600),
        ])]);
    }
}
