<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Accounting;

use App\Infrastructure\Accounting\ChartOfAccount\Models\ChartOfAccountModel;
use App\Infrastructure\Accounting\ChartOfAccount\Persistence\ChartOfAccountQueryRepository;
use App\Presentation\Http\Requests\Shared\ListRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

/** PDF Chart Of Account: daftar (mengikuti filter) dan satu data. Tampilan: resources/views/ddd/pdf. */
final class ChartOfAccountPdfController
{
    public function index(ListRequest $request, ChartOfAccountQueryRepository $queries): Response
    {
        $records = $queries->filtered($request->criteria())
            ->limit((int) config('ddd.pdf.max_rows'))
            ->get();

        return Pdf::loadView('ddd.pdf.list', [
            'title' => 'Chart Of Account List',
            'columns' => ['ID', 'Name', 'Created At'],
            'rows' => $records->map(fn (ChartOfAccountModel $record): array => [
                $record->getKey(),
                $record->name,
                $record->created_at?->format('Y-m-d H:i'),
            ])->all(),
        ])->setPaper('a4', 'landscape')->download('chart-of-accounts.pdf');
    }

    public function show(ChartOfAccountModel $record): Response
    {
        return Pdf::loadView('ddd.pdf.detail', [
            'title' => 'Chart Of Account #'.$record->getKey(),
            'row' => [
                'ID' => $record->getKey(),
                'Name' => $record->name,
                'Created At' => $record->created_at?->format('Y-m-d H:i'),
                'Updated At' => $record->updated_at?->format('Y-m-d H:i'),
            ],
        ])->download('chart-of-accounts-'.$record->getKey().'.pdf');
    }
}
