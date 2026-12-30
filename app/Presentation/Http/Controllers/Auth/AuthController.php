<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Auth;

use App\Application\Auth\Services\GoogleIdTokenVerifier;
use App\Application\Auth\Services\RecaptchaVerifier;
use App\Infrastructure\Auth\AuthUser;
use App\Models\User;
use App\Presentation\Http\Requests\Auth\ForgotPasswordRequest;
use App\Presentation\Http\Requests\Auth\GoogleLoginRequest;
use App\Presentation\Http\Requests\Auth\LoginRequest;
use App\Presentation\Http\Requests\Auth\RegisterRequest;
use App\Presentation\Http\Requests\Auth\ResetPasswordRequest;
use Closure;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Auth\Events\Registered;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

/** Autentikasi bawaan Laravel: session guard "web", CSRF, remember me, password broker. */
final class AuthController
{
    public function showLogin(): Response
    {
        return Inertia::render('Auth/Login');
    }

    public function showRegister(): Response
    {
        return Inertia::render('Auth/Register');
    }

    public function showForgotPassword(): Response
    {
        return Inertia::render('Auth/ForgotPassword');
    }

    public function showResetPassword(Request $request, string $token): Response
    {
        return Inertia::render('Auth/ResetPassword', [
            'token' => $token,
            'email' => $request->string('email')->toString(),
        ]);
    }

    public function login(LoginRequest $request, RecaptchaVerifier $recaptcha): RedirectResponse
    {
        $recaptcha->verify($request->input('recaptcha_token'), 'login', $request->ip());

        $credentials = [
            $this->whereEmail((string) $request->input('email')),
            'password' => (string) $request->input('password'),
        ];

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withErrors(['email' => __('Invalid email or password.')])
                ->withInput($request->only('email'));
        }

        return $this->enter($request);
    }

    public function google(GoogleLoginRequest $request, RecaptchaVerifier $recaptcha, GoogleIdTokenVerifier $google): RedirectResponse
    {
        $recaptcha->verify($request->input('recaptcha_token'), 'login_google', $request->ip());

        $user = $this->resolveGoogleUser($google->verify((string) $request->input('id_token')));

        if ($user === null) {
            return back()->withErrors(['email' => __('This Google account is not registered.')]);
        }

        Auth::login($user);

        return $this->enter($request);
    }

    /** User baru tidak punya izin apa pun sampai diberi role/permission. */
    public function register(RegisterRequest $request, RecaptchaVerifier $recaptcha): RedirectResponse
    {
        $recaptcha->verify($request->input('recaptcha_token'), 'register', $request->ip());

        $user = AuthUser::query()->forceCreate([
            'name' => (string) $request->input('name'),
            'email' => (string) $request->input('email'),
            'password' => Hash::make((string) $request->input('password')),
        ]);

        event(new Registered($user));
        Auth::login($user);

        return $this->enter($request);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    public function sendResetLink(ForgotPasswordRequest $request, RecaptchaVerifier $recaptcha): RedirectResponse
    {
        $recaptcha->verify($request->input('recaptcha_token'), 'forgot_password', $request->ip());

        Password::sendResetLink([$this->whereEmail((string) $request->input('email'))]);

        // Jawaban selalu sama, agar email terdaftar tidak bisa ditebak.
        return back()->with('status', __('If that email is registered, a reset link has been sent.'));
    }

    public function resetPassword(ResetPasswordRequest $request, RecaptchaVerifier $recaptcha): RedirectResponse
    {
        $recaptcha->verify($request->input('recaptcha_token'), 'reset_password', $request->ip());

        $status = Password::reset(
            [
                $this->whereEmail((string) $request->input('email')),
                'password' => (string) $request->input('password'),
                'token' => (string) $request->input('token'),
            ],
            function (User $user, string $password): void {
                $user->forceFill(['password' => Hash::make($password)])->setRememberToken(Str::random(60));
                $user->save();
                event(new PasswordReset($user));
            },
        );

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login')->with('success', __('Password reset successfully. Please sign in.'))
            : back()->withErrors(['email' => __('This password reset link is invalid or has expired.')])
                ->withInput($request->only('email'));
    }

    /** Session ID diganti setelah login (cegah session fixation). */
    private function enter(Request $request): RedirectResponse
    {
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    /** Pencarian email tanpa membedakan huruf besar/kecil di semua database. */
    private function whereEmail(string $email): Closure
    {
        return fn (Builder $query) => $query->whereRaw('LOWER(email) = ?', [mb_strtolower($email)]);
    }

    /** @param array{sub: string, email: string, name: string, avatar: ?string, authoritative: bool} $identity */
    private function resolveGoogleUser(array $identity): ?AuthUser
    {
        $user = AuthUser::query()->where('google_sub', $identity['sub'])->first();

        if ($user !== null) {
            return $user;
        }

        $byEmail = AuthUser::query()->whereRaw('LOWER(email) = ?', [$identity['email']])->first();

        if ($byEmail !== null) {
            // Tautkan otomatis hanya bila Google memang berwenang atas domain email itu
            // (Gmail / Workspace), email akun ini sudah terverifikasi (cegah pembajakan
            // lewat pendaftaran lebih dulu), dan belum tertaut ke akun Google lain.
            if (! $identity['authoritative'] || $byEmail->email_verified_at === null || $byEmail->google_sub !== null) {
                return null;
            }

            $byEmail->forceFill([
                'google_sub' => $identity['sub'],
                'avatar' => $byEmail->avatar ?? $identity['avatar'],
            ])->save();

            return $byEmail;
        }

        if (! config('ddd.google.auto_register')) {
            return null;
        }

        return AuthUser::query()->forceCreate([
            'name' => $identity['name'] !== '' ? $identity['name'] : $identity['email'],
            'email' => $identity['email'],
            'google_sub' => $identity['sub'],
            'avatar' => $identity['avatar'],
            'password' => Hash::make(Str::random(40)),
            'email_verified_at' => now(),
        ]);
    }
}
