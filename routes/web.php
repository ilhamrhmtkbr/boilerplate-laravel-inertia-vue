<?php

use App\Presentation\Http\Controllers\Inertia\Auth\AuthInertiaController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

require_once __DIR__ . '/web/accounting.php';

Route::get('/auth/login', [AuthInertiaController::class, 'loginPage'])->name('loginPage');

Route::get('/', function () {
    return Inertia::render('Index', []);
});
