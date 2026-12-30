<?php

declare(strict_types=1);

use App\Infrastructure\Accounting\ChartOfAccount\Models\ChartOfAccountModel;
use App\Presentation\Http\Controllers\Accounting\ChartOfAccountExportController;
use Illuminate\Support\Facades\Route;

Route::get('chart-of-accounts/export/excel', ChartOfAccountExportController::class)
    ->can('export', ChartOfAccountModel::class)
    ->name('chart-of-accounts.export.excel');
