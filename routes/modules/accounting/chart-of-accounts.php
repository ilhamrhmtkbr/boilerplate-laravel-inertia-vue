<?php

declare(strict_types=1);

use App\Infrastructure\Accounting\ChartOfAccount\Models\ChartOfAccountModel;
use App\Presentation\Http\Controllers\Accounting\ChartOfAccountController;
use Illuminate\Support\Facades\Route;

// Dimuat oleh ModuleServiceProvider di bawah /accounting (wajib login).
Route::prefix('chart-of-accounts')->name('chart-of-accounts.')->group(function (): void {
    Route::get('/', [ChartOfAccountController::class, 'index'])
        ->can('viewAny', ChartOfAccountModel::class)->name('index');
    Route::get('create', [ChartOfAccountController::class, 'create'])
        ->can('create', ChartOfAccountModel::class)->name('create');
    Route::post('/', [ChartOfAccountController::class, 'store'])
        ->can('create', ChartOfAccountModel::class)->name('store');
    Route::get('{record}', [ChartOfAccountController::class, 'show'])
        ->can('view', 'record')->whereNumber('record')->name('show');
    Route::get('{record}/edit', [ChartOfAccountController::class, 'edit'])
        ->can('update', 'record')->whereNumber('record')->name('edit');
    Route::match(['put', 'patch'], '{record}', [ChartOfAccountController::class, 'update'])
        ->can('update', 'record')->whereNumber('record')->name('update');
    Route::delete('{record}', [ChartOfAccountController::class, 'destroy'])
        ->can('delete', 'record')->whereNumber('record')->name('destroy');
});
