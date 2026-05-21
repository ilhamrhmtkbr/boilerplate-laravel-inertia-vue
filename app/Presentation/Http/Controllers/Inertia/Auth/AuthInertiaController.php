<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Inertia\Auth;

use App\Application\Auth\Services\GoogleAuthService;
use App\Application\Auth\Services\RecaptchaService;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Inertia\Inertia;
use Inertia\Response as InertiaResponse;

/**
 * AuthInertiaController
 *
 * Auth strategy: Laravel Session + Sanctum (stateful).
 *   - Auth::attempt()         → stores session, no token needed
 *   - auth()->login($user)    → for Google Sign-In
 *   - Auth::logout()          → invalidates session
 *   - 'auth:sanctum'          → middleware for protected routes
 *   - CSRF auto-handled by Inertia (X-XSRF-TOKEN header)
 */
class AuthInertiaController
{
    public function __construct(
        private readonly RecaptchaService  $recaptcha,
        private readonly GoogleAuthService $googleAuth,
    ) {}

    // ── Page renderers ─────────────────────────────────────────────

    public function loginPage(): InertiaResponse
    {
        return Inertia::render('Auth/Login');
    }

    public function registerPage(): InertiaResponse
    {
        return Inertia::render('Auth/Register');
    }

    public function forgotPasswordPage(): InertiaResponse
    {
        return Inertia::render('Auth/ForgotPassword', [
            'status' => session('status'),
        ]);
    }

    public function resetPasswordPage(Request $request, string $token): InertiaResponse
    {
        return Inertia::render('Auth/ResetPassword', [
            'token' => $token,
            'email' => $request->string('email')->toString(),
        ]);
    }

    // ── Auth actions ───────────────────────────────────────────────

    /**
     * POST /auth/login
     * email + password + reCAPTCHA v3
     */
    public function login(Request $request): RedirectResponse
    {
        $request->validate([
            'email'           => ['required', 'string', 'email'],
            'password'        => ['required', 'string'],
            'recaptcha_token' => ['required', 'string'],
        ]);

        // Rate limiting: 5 attempts per minute per IP+email
        $key = 'login:' . Str::lower($request->string('email')) . '|' . $request->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);
            return back()->withErrors([
                'email' => "Too many login attempts. Please try again in {$seconds} seconds.",
            ]);
        }

        // Validate reCAPTCHA
        try {
            $this->recaptcha->validate($request->string('recaptcha_token')->toString(), 'login');
        } catch (\DomainException $e) {
            return back()->withErrors(['recaptcha_token' => $e->getMessage()]);
        }

        // Attempt session-based login
        $credentials = $request->only('email', 'password');
        $remember    = $request->boolean('remember', false);

        if (!Auth::attempt($credentials, $remember)) {
            RateLimiter::hit($key, 60);
            return back()
                ->withErrors(['email' => 'Invalid email or password.'])
                ->withInput($request->only('email'));
        }

        RateLimiter::clear($key);
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    /**
     * POST /auth/login/google
     * Google ID token + reCAPTCHA v3 → Auth::login()
     */
    public function loginWithGoogle(Request $request): RedirectResponse
    {
        $request->validate([
            'id_token'        => ['required', 'string'],
            'recaptcha_token' => ['required', 'string'],
        ]);

        try {
            $this->recaptcha->validate($request->string('recaptcha_token')->toString(), 'login_google');
            $payload = $this->googleAuth->validateIdToken($request->string('id_token')->toString());
        } catch (\DomainException $e) {
            return back()->withErrors(['id_token' => $e->getMessage()]);
        }

        // Find or create user by google_sub (stable unique identifier)
        $user = User::firstOrCreate(
            ['google_sub' => $payload['sub']],
            [
                'name'              => $payload['name'],
                'email'             => $payload['email'],
                'avatar'            => $payload['picture'],
                'email_verified_at' => now(),
                'password'          => Hash::make(Str::random(40)),
                'google_sub'        => $payload['sub'],
            ]
        );

        // Sync email if changed on Google side
        if ($user->email !== $payload['email']) {
            $user->update(['email' => $payload['email']]);
        }

        Auth::login($user, remember: true);
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    /**
     * POST /auth/register
     * name + email + password + reCAPTCHA v3
     */
    public function register(Request $request): RedirectResponse
    {
        $request->validate([
            'name'                  => ['required', 'string', 'max:255'],
            'email'                 => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password'              => ['required', 'confirmed', Rules\Password::defaults()],
            'recaptcha_token'       => ['required', 'string'],
        ]);

        try {
            $this->recaptcha->validate($request->string('recaptcha_token')->toString(), 'register');
        } catch (\DomainException $e) {
            return back()->withErrors(['recaptcha_token' => $e->getMessage()])->withInput();
        }

        $user = User::create([
            'name'     => $request->string('name'),
            'email'    => $request->string('email'),
            'password' => Hash::make($request->string('password')),
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard');
    }

    /**
     * POST /auth/logout
     * Invalidates session, redirects to login.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    /**
     * POST /auth/forgot-password
     * Sends password reset link via Laravel Password broker.
     */
    public function sendResetLink(Request $request): RedirectResponse
    {
        $request->validate([
            'email'           => ['required', 'email'],
            'recaptcha_token' => ['required', 'string'],
        ]);

        try {
            $this->recaptcha->validate($request->string('recaptcha_token')->toString(), 'forgot_password');
        } catch (\DomainException $e) {
            return back()->withErrors(['recaptcha_token' => $e->getMessage()])->withInput();
        }

        $status = Password::sendResetLink($request->only('email'));

        return $status === Password::RESET_LINK_SENT
            ? back()->with('status', __($status))
            : back()->withErrors(['email' => __($status)])->withInput();
    }

    /**
     * POST /auth/reset-password
     * Validates token, resets password.
     */
    public function resetPassword(Request $request): RedirectResponse
    {
        $request->validate([
            'token'           => ['required'],
            'email'           => ['required', 'email'],
            'password'        => ['required', 'confirmed', Rules\Password::defaults()],
            'recaptcha_token' => ['required', 'string'],
        ]);

        try {
            $this->recaptcha->validate($request->string('recaptcha_token')->toString(), 'reset_password');
        } catch (\DomainException $e) {
            return back()->withErrors(['recaptcha_token' => $e->getMessage()])->withInput();
        }

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->forceFill(['password' => Hash::make($password)])
                     ->setRememberToken(Str::random(60));
                $user->save();
                event(new PasswordReset($user));
            }
        );

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login')->with('success', 'Password reset successfully. Please sign in.')
            : back()->withErrors(['email' => __($status)])->withInput();
    }
}
