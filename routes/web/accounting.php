<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use App\Presentation\Http\Controllers\Inertia\Accounting\ChartOfAccountInertiaController;

Route::prefix('accounting')->name('accounting.')->middleware(['auth:sanctum'])->group(function () {

    // ChartOfAccount
    Route::get('chart-of-accounts/export/pdf',   [ChartOfAccountInertiaController::class, 'exportPdf'])->name('chart-of-accounts.export.pdf');
    Route::get('chart-of-accounts/export/excel', [ChartOfAccountInertiaController::class, 'exportExcel'])->name('chart-of-accounts.export.excel');
    Route::get('chart-of-accounts/{chartOfAccount}/pdf',     [ChartOfAccountInertiaController::class, 'downloadPdf'])->name('chart-of-accounts.pdf');
    Route::resource('chart-of-accounts', ChartOfAccountInertiaController::class);
});
