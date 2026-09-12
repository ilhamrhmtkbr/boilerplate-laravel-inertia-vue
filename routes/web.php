<?php

declare(strict_types=1);

use App\Presentation\Http\Controllers\Inertia\Auth\AuthInertiaController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

/*
|--------------------------------------------------------------------------
| Web Routes — Inertia SPA
|--------------------------------------------------------------------------
|
| Auth strategy: Laravel Session + Sanctum (stateful).
|
| Setup checklist (bootstrap/app.php — Laravel 11):
|   ->withMiddleware(function (Middleware $mw) {
|       // Register Inertia middleware for all web routes
|       $mw->web(append: [\App\Http\Middleware\HandleInertiaRequests::class]);
|
|       // Register guest middleware alias
|       $mw->alias(['guest' => \App\Http\Middleware\RedirectIfAuthenticated::class]);
|
|       // Sanctum stateful domains (config/sanctum.php)
|       // 'stateful' => explode(',', env('SANCTUM_STATEFUL_DOMAINS', ...))
|   })
|
| config/sanctum.php:
|   'stateful' => explode(',', env('SANCTUM_STATEFUL_DOMAINS',
|       sprintf('%s,%s', 'localhost', '127.0.0.1')
|   )),
|
|--------------------------------------------------------------------------
*/

// ── Guest-only pages ──────────────────────────────────────────────────────
Route::middleware(['guest'])->group(function () {
    Route::get('/login',                 [AuthInertiaController::class, 'loginPage'])->name('login');
    Route::get('/register',              [AuthInertiaController::class, 'registerPage'])->name('auth.register');
    Route::get('/forgot-password',       [AuthInertiaController::class, 'forgotPasswordPage'])->name('auth.forgot-password');
    Route::get('/reset-password/{token}',[AuthInertiaController::class, 'resetPasswordPage'])->name('auth.reset-password');
});

// ── Auth actions (public POST) ────────────────────────────────────────────
Route::prefix('auth')->name('auth.')->group(function () {
    Route::post('/login',          [AuthInertiaController::class, 'login'])->name('login');
    Route::post('/login/google',   [AuthInertiaController::class, 'loginWithGoogle'])->name('login.google');
    Route::post('/register',       [AuthInertiaController::class, 'register'])->name('register');
    Route::post('/forgot-password',[AuthInertiaController::class, 'sendResetLink'])->name('forgot-password');
    Route::post('/reset-password', [AuthInertiaController::class, 'resetPassword'])->name('reset-password');

    // Logout — requires authenticated session
    Route::post('/logout', [AuthInertiaController::class, 'logout'])
        ->name('logout')
        ->middleware('auth:sanctum');
});

// ── Protected pages (auth:sanctum) ────────────────────────────────────────
Route::middleware(['auth:sanctum'])->group(function () {

    Route::get('/', fn () => Inertia::render('Dashboard'))->name('dashboard');

    require __DIR__ . '/web/finance.php';
    require __DIR__ . '/web/hrm.php';
    require __DIR__ . '/web/inventory.php';
    require __DIR__ . '/web/sales.php';
    require __DIR__ . '/web/procurement.php';
    require __DIR__ . '/web/asset.php';
    require __DIR__ . '/web/crm.php';
    require __DIR__ . '/web/project.php';
    require __DIR__ . '/web/accounting.php';

});
