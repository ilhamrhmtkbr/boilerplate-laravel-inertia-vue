<?php

declare(strict_types=1);

use App\Infrastructure\Accounting\ChartOfAccount\Models\ChartOfAccountModel;
use App\Presentation\Http\Controllers\Accounting\ChartOfAccountPdfController;
use Illuminate\Support\Facades\Route;

Route::get('chart-of-accounts/export/list-pdf', [ChartOfAccountPdfController::class, 'index'])
    ->can('export', ChartOfAccountModel::class)
    ->name('chart-of-accounts.export.pdf');

Route::get('chart-of-accounts/{record}/pdf', [ChartOfAccountPdfController::class, 'show'])
    ->can('view', 'record')
    ->whereNumber('record')
    ->name('chart-of-accounts.pdf');
