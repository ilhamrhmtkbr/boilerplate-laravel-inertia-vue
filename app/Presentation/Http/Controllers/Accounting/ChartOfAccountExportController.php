<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Accounting;

use App\Infrastructure\Accounting\ChartOfAccount\Exports\ChartOfAccountExport;
use App\Infrastructure\Accounting\ChartOfAccount\Persistence\ChartOfAccountQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

final class ChartOfAccountExportController
{
    /** Filter dan urutan sama dengan daftar (?search=, ?sort_by=, ?sort_direction=). */
    public function __invoke(ListRequest $request, ChartOfAccountQueryRepository $queries): BinaryFileResponse
    {
        return Excel::download(
            new ChartOfAccountExport($queries->filtered($request->criteria())),
            'chart-of-accounts.xlsx',
        );
    }
}
