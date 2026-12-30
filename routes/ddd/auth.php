<?php

declare(strict_types=1);

use App\Presentation\Http\Controllers\Auth\AuthController;
use Illuminate\Support\Facades\Route;

// Dimuat oleh ModuleServiceProvider di dalam middleware "web" (session + CSRF).
// Nama route mengikuti bawaan Laravel: login, logout, password.request, password.reset.
Route::middleware('guest')->group(function (): void {
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::get('register', [AuthController::class, 'showRegister'])->name('register');
    Route::get('forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::get('reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');

    Route::middleware('throttle:ddd-login')->group(function (): void {
        Route::post('login', [AuthController::class, 'login'])->name('login.store');
        Route::post('login/google', [AuthController::class, 'google'])->name('login.google');
        Route::post('register', [AuthController::class, 'register'])->name('register.store');
        Route::post('forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');
        Route::post('reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
    });
});

Route::middleware('auth')->group(function (): void {
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');
    // Nama kedua untuk komponen yang memanggil route('auth.logout').
    Route::post('auth/logout', [AuthController::class, 'logout'])->name('auth.logout');
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');
});
