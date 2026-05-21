<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Inertia\Accounting;

use App\Application\Accounting\GeneralLedger\Actions\GetGeneralLedgerListAction;
use App\Application\Accounting\GeneralLedger\Actions\GetGeneralLedgerByIdAction;
use App\Application\Accounting\GeneralLedger\Actions\CreateGeneralLedgerAction;
use App\Application\Accounting\GeneralLedger\Actions\UpdateGeneralLedgerAction;
use App\Application\Accounting\GeneralLedger\Actions\DeleteGeneralLedgerAction;
use App\Application\Accounting\GeneralLedger\DTOs\GeneralLedgerDTO;
use App\Infrastructure\Accounting\Exports\GeneralLedgerExport;
use App\Presentation\Http\Requests\Accounting\StoreGeneralLedgerRequest;
use App\Presentation\Http\Requests\Accounting\UpdateGeneralLedgerRequest;
use App\Presentation\Http\Resources\Accounting\GeneralLedgerResource;
use App\Presentation\Http\Resources\Accounting\GeneralLedgerCollection;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Inertia\Inertia;
use Inertia\Response as InertiaResponse;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class GeneralLedgerInertiaController
{
    public function __construct(
        private readonly GetGeneralLedgerListAction  $getListAction,
        private readonly GetGeneralLedgerByIdAction  $getByIdAction,
        private readonly CreateGeneralLedgerAction   $createAction,
        private readonly UpdateGeneralLedgerAction   $updateAction,
        private readonly DeleteGeneralLedgerAction   $deleteAction,
    ) {}

    /** INDEX — Accounting/GeneralLedger/Index.vue */
    public function index(Request $request): InertiaResponse
    {
        $filters  = $request->only(['search', 'sort', 'order', 'page']);
        $perPage  = (int) $request->get('per_page', 15);
        $paginated = ($this->getListAction)($filters, $perPage);

        return Inertia::render('Accounting/GeneralLedger/Index', [
            'items'   => new GeneralLedgerCollection($paginated),
            'filters' => array_merge($filters, ['per_page' => $perPage]),
        ]);
    }

    /** CREATE — Accounting/GeneralLedger/Create.vue */
    public function create(): InertiaResponse
    {
        return Inertia::render('Accounting/GeneralLedger/Create');
    }

    /** STORE */
    public function store(StoreGeneralLedgerRequest $request): RedirectResponse
    {
        try {
            ($this->createAction)(GeneralLedgerDTO::fromArray($request->validated()));
            return redirect()
                ->route('accounting.general-ledgers.index')
                ->with('success', 'General Ledgers created successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()])->withInput();
        }
    }

    /** SHOW — Accounting/GeneralLedger/Show.vue */
    public function show(int $id): InertiaResponse
    {
        $entity = ($this->getByIdAction)($id);
        return Inertia::render('Accounting/GeneralLedger/Show', [
            'generalLedger' => new GeneralLedgerResource($entity),
        ]);
    }

    /** EDIT — Accounting/GeneralLedger/Edit.vue */
    public function edit(int $id): InertiaResponse
    {
        $entity = ($this->getByIdAction)($id);
        return Inertia::render('Accounting/GeneralLedger/Edit', [
            'generalLedger' => new GeneralLedgerResource($entity),
        ]);
    }

    /** UPDATE */
    public function update(UpdateGeneralLedgerRequest $request, int $id): RedirectResponse
    {
        try {
            ($this->updateAction)($id, GeneralLedgerDTO::fromArray($request->validated()));
            return redirect()
                ->route('accounting.general-ledgers.show', $id)
                ->with('success', 'General Ledgers updated successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()])->withInput();
        }
    }

    /** DESTROY */
    public function destroy(int $id): RedirectResponse
    {
        try {
            ($this->deleteAction)($id);
            return redirect()
                ->route('accounting.general-ledgers.index')
                ->with('success', 'General Ledgers deleted successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()]);
        }
    }

    /** DOWNLOAD PDF — single entity detail */
    public function downloadPdf(int $id): Response
    {
        $entity = ($this->getByIdAction)($id);
        return Pdf::loadView('pdf.accounting.general_ledgers-detail', [
            'entity' => $entity,
            'title'  => 'General Ledgers Report',
        ])->setPaper('a4', 'portrait')->download("general_ledgers-{$id}.pdf");
    }

    /** EXPORT PDF — paginated list */
    public function exportPdf(Request $request): Response
    {
        $data = ($this->getListAction)($request->only(['search']), 9999);
        return Pdf::loadView('pdf.accounting.general_ledgers-list', [
            'items' => $data->items(),
            'title' => 'General Ledgers List',
        ])->setPaper('a4', 'landscape')->download("general_ledgers-list.pdf");
    }

    /** EXPORT EXCEL */
    public function exportExcel(Request $request): BinaryFileResponse
    {
        return Excel::download(
            new GeneralLedgerExport($request->only(['search'])),
            "general_ledgers-export.xlsx"
        );
    }
}
