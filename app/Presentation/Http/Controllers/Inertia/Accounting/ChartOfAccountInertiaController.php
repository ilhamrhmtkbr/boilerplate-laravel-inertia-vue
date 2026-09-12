<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Inertia\Accounting;

use App\Application\Accounting\ChartOfAccount\Commands\CreateChartOfAccountCommand;
use App\Application\Accounting\ChartOfAccount\Commands\UpdateChartOfAccountCommand;
use App\Application\Accounting\ChartOfAccount\Commands\DeleteChartOfAccountCommand;
use App\Application\Accounting\ChartOfAccount\Queries\GetChartOfAccountListQuery;
use App\Application\Accounting\ChartOfAccount\Queries\GetChartOfAccountDetailQuery;
use App\Application\Accounting\ChartOfAccount\DTOs\ChartOfAccountDTO;
use App\Domain\Shared\Exceptions\EntityNotFoundException;
use App\Infrastructure\Accounting\Exports\ChartOfAccountExport;
use App\Presentation\Http\Requests\Accounting\StoreChartOfAccountRequest;
use App\Presentation\Http\Requests\Accounting\UpdateChartOfAccountRequest;
use App\Presentation\Http\Resources\Accounting\ChartOfAccountResource;
use App\Presentation\Http\Resources\Accounting\ChartOfAccountCollection;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Inertia\Inertia;
use Inertia\Response as InertiaResponse;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 * Thin controller: HTTP in -> FormRequest/DTO -> Command/Query -> Resource.
 * No business logic lives here. Writes go through Commands (which own the
 * transaction boundary and talk to the Domain repository); reads go
 * through Queries (which talk to a read-only query repository and never
 * touch the Domain Entity — see Application/Accounting/ChartOfAccount/Queries).
 */
class ChartOfAccountInertiaController
{
    public function __construct(
        private readonly GetChartOfAccountListQuery   $getListQuery,
        private readonly GetChartOfAccountDetailQuery $getDetailQuery,
        private readonly CreateChartOfAccountCommand  $createCommand,
        private readonly UpdateChartOfAccountCommand  $updateCommand,
        private readonly DeleteChartOfAccountCommand  $deleteCommand,
    ) {}

    /** INDEX — Accounting/ChartOfAccount/Index.vue */
    public function index(Request $request): InertiaResponse
    {
        $filters   = $request->only(['search', 'sort', 'order', 'page']);
        $perPage   = (int) $request->get('per_page', 15);
        $paginated = ($this->getListQuery)($filters, $perPage);

        return Inertia::render('Accounting/ChartOfAccount/Index', [
            'items'   => new ChartOfAccountCollection($paginated),
            'filters' => array_merge($filters, ['per_page' => $perPage]),
        ]);
    }

    /** CREATE — Accounting/ChartOfAccount/Create.vue */
    public function create(): InertiaResponse
    {
        return Inertia::render('Accounting/ChartOfAccount/Create');
    }

    /** STORE */
    public function store(StoreChartOfAccountRequest $request): RedirectResponse
    {
        try {
            ($this->createCommand)(ChartOfAccountDTO::fromArray($request->validated()));
            return redirect()
                ->route('accounting.chart-of-accounts.index')
                ->with('success', 'Chart Of Accounts created successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()])->withInput();
        }
    }

    /** SHOW — Accounting/ChartOfAccount/Show.vue */
    public function show(int $id): InertiaResponse
    {
        $data = ($this->getDetailQuery)($id);
        abort_if($data === null, 404);

        return Inertia::render('Accounting/ChartOfAccount/Show', [
            'chartOfAccount' => new ChartOfAccountResource($data),
        ]);
    }

    /** EDIT — Accounting/ChartOfAccount/Edit.vue */
    public function edit(int $id): InertiaResponse
    {
        $data = ($this->getDetailQuery)($id);
        abort_if($data === null, 404);

        return Inertia::render('Accounting/ChartOfAccount/Edit', [
            'chartOfAccount' => new ChartOfAccountResource($data),
        ]);
    }

    /** UPDATE */
    public function update(UpdateChartOfAccountRequest $request, int $id): RedirectResponse
    {
        try {
            ($this->updateCommand)($id, ChartOfAccountDTO::fromArray($request->validated()));
            return redirect()
                ->route('accounting.chart-of-accounts.show', $id)
                ->with('success', 'Chart Of Accounts updated successfully.');
        } catch (EntityNotFoundException $e) {
            abort(404, $e->getMessage());
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()])->withInput();
        }
    }

    /** DESTROY */
    public function destroy(int $id): RedirectResponse
    {
        try {
            ($this->deleteCommand)($id);
            return redirect()
                ->route('accounting.chart-of-accounts.index')
                ->with('success', 'Chart Of Accounts deleted successfully.');
        } catch (EntityNotFoundException $e) {
            abort(404, $e->getMessage());
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()]);
        }
    }

    /** DOWNLOAD PDF — single entity detail */
    public function downloadPdf(int $id): Response
    {
        $entity = ($this->getDetailQuery)($id);
        abort_if($entity === null, 404);

        return Pdf::loadView('pdf.accounting.chart_of_accounts-detail', [
            'entity' => $entity,
            'title'  => 'Chart Of Accounts Report',
        ])->setPaper('a4', 'portrait')->download("chart_of_accounts-{$id}.pdf");
    }

    /** EXPORT PDF — paginated list */
    public function exportPdf(Request $request): Response
    {
        $data = ($this->getListQuery)($request->only(['search']), 9999);
        return Pdf::loadView('pdf.accounting.chart_of_accounts-list', [
            'items' => $data->items(),
            'title' => 'Chart Of Accounts List',
        ])->setPaper('a4', 'landscape')->download("chart_of_accounts-list.pdf");
    }

    /** EXPORT EXCEL */
    public function exportExcel(Request $request): BinaryFileResponse
    {
        return Excel::download(
            new ChartOfAccountExport($request->only(['search'])),
            "chart_of_accounts-export.xlsx"
        );
    }
}
