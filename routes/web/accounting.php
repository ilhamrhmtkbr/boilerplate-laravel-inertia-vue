<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use App\Presentation\Http\Controllers\Inertia\Accounting\ChartOfAccountInertiaController;
use App\Presentation\Http\Controllers\Inertia\Accounting\GeneralLedgerInertiaController;
use App\Presentation\Http\Controllers\Inertia\Accounting\TrialBalanceInertiaController;
use App\Presentation\Http\Controllers\Inertia\Accounting\ClosingEntryInertiaController;

Route::prefix('accounting')->name('accounting.')->middleware(['auth:sanctum'])->group(function () {

    // ChartOfAccount
    Route::get('chart-of-accounts/export/pdf',   [ChartOfAccountInertiaController::class, 'exportPdf'])->name('chart-of-accounts.export.pdf');
    Route::get('chart-of-accounts/export/excel', [ChartOfAccountInertiaController::class, 'exportExcel'])->name('chart-of-accounts.export.excel');
    Route::get('chart-of-accounts/{chartOfAccount}/pdf',     [ChartOfAccountInertiaController::class, 'downloadPdf'])->name('chart-of-accounts.pdf');
    Route::resource('chart-of-accounts', ChartOfAccountInertiaController::class);

    // GeneralLedger
    Route::get('general-ledgers/export/pdf',   [GeneralLedgerInertiaController::class, 'exportPdf'])->name('general-ledgers.export.pdf');
    Route::get('general-ledgers/export/excel', [GeneralLedgerInertiaController::class, 'exportExcel'])->name('general-ledgers.export.excel');
    Route::get('general-ledgers/{generalLedger}/pdf',     [GeneralLedgerInertiaController::class, 'downloadPdf'])->name('general-ledgers.pdf');
    Route::resource('general-ledgers', GeneralLedgerInertiaController::class);

    // TrialBalance
    Route::get('trial-balances/export/pdf',   [TrialBalanceInertiaController::class, 'exportPdf'])->name('trial-balances.export.pdf');
    Route::get('trial-balances/export/excel', [TrialBalanceInertiaController::class, 'exportExcel'])->name('trial-balances.export.excel');
    Route::get('trial-balances/{trialBalance}/pdf',     [TrialBalanceInertiaController::class, 'downloadPdf'])->name('trial-balances.pdf');
    Route::resource('trial-balances', TrialBalanceInertiaController::class);

    // ClosingEntry
    Route::get('closing-entries/export/pdf',   [ClosingEntryInertiaController::class, 'exportPdf'])->name('closing-entries.export.pdf');
    Route::get('closing-entries/export/excel', [ClosingEntryInertiaController::class, 'exportExcel'])->name('closing-entries.export.excel');
    Route::get('closing-entries/{closingEntry}/pdf',     [ClosingEntryInertiaController::class, 'downloadPdf'])->name('closing-entries.pdf');
    Route::resource('closing-entries', ClosingEntryInertiaController::class);
});
