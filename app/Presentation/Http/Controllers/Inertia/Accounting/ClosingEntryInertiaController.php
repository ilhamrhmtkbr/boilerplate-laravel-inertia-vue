<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Inertia\Accounting;

use App\Application\Accounting\ClosingEntry\Actions\GetClosingEntryListAction;
use App\Application\Accounting\ClosingEntry\Actions\GetClosingEntryByIdAction;
use App\Application\Accounting\ClosingEntry\Actions\CreateClosingEntryAction;
use App\Application\Accounting\ClosingEntry\Actions\UpdateClosingEntryAction;
use App\Application\Accounting\ClosingEntry\Actions\DeleteClosingEntryAction;
use App\Application\Accounting\ClosingEntry\DTOs\ClosingEntryDTO;
use App\Infrastructure\Accounting\Exports\ClosingEntryExport;
use App\Presentation\Http\Requests\Accounting\StoreClosingEntryRequest;
use App\Presentation\Http\Requests\Accounting\UpdateClosingEntryRequest;
use App\Presentation\Http\Resources\Accounting\ClosingEntryResource;
use App\Presentation\Http\Resources\Accounting\ClosingEntryCollection;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Inertia\Inertia;
use Inertia\Response as InertiaResponse;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ClosingEntryInertiaController
{
    public function __construct(
        private readonly GetClosingEntryListAction  $getListAction,
        private readonly GetClosingEntryByIdAction  $getByIdAction,
        private readonly CreateClosingEntryAction   $createAction,
        private readonly UpdateClosingEntryAction   $updateAction,
        private readonly DeleteClosingEntryAction   $deleteAction,
    ) {}

    /** INDEX — Accounting/ClosingEntry/Index.vue */
    public function index(Request $request): InertiaResponse
    {
        $filters  = $request->only(['search', 'sort', 'order', 'page']);
        $perPage  = (int) $request->get('per_page', 15);
        $paginated = ($this->getListAction)($filters, $perPage);

        return Inertia::render('Accounting/ClosingEntry/Index', [
            'items'   => new ClosingEntryCollection($paginated),
            'filters' => array_merge($filters, ['per_page' => $perPage]),
        ]);
    }

    /** CREATE — Accounting/ClosingEntry/Create.vue */
    public function create(): InertiaResponse
    {
        return Inertia::render('Accounting/ClosingEntry/Create');
    }

    /** STORE */
    public function store(StoreClosingEntryRequest $request): RedirectResponse
    {
        try {
            ($this->createAction)(ClosingEntryDTO::fromArray($request->validated()));
            return redirect()
                ->route('accounting.closing-entries.index')
                ->with('success', 'Closing Entries created successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()])->withInput();
        }
    }

    /** SHOW — Accounting/ClosingEntry/Show.vue */
    public function show(int $id): InertiaResponse
    {
        $entity = ($this->getByIdAction)($id);
        return Inertia::render('Accounting/ClosingEntry/Show', [
            'closingEntry' => new ClosingEntryResource($entity),
        ]);
    }

    /** EDIT — Accounting/ClosingEntry/Edit.vue */
    public function edit(int $id): InertiaResponse
    {
        $entity = ($this->getByIdAction)($id);
        return Inertia::render('Accounting/ClosingEntry/Edit', [
            'closingEntry' => new ClosingEntryResource($entity),
        ]);
    }

    /** UPDATE */
    public function update(UpdateClosingEntryRequest $request, int $id): RedirectResponse
    {
        try {
            ($this->updateAction)($id, ClosingEntryDTO::fromArray($request->validated()));
            return redirect()
                ->route('accounting.closing-entries.show', $id)
                ->with('success', 'Closing Entries updated successfully.');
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
                ->route('accounting.closing-entries.index')
                ->with('success', 'Closing Entries deleted successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()]);
        }
    }

    /** DOWNLOAD PDF — single entity detail */
    public function downloadPdf(int $id): Response
    {
        $entity = ($this->getByIdAction)($id);
        return Pdf::loadView('pdf.accounting.closing_entries-detail', [
            'entity' => $entity,
            'title'  => 'Closing Entries Report',
        ])->setPaper('a4', 'portrait')->download("closing_entries-{$id}.pdf");
    }

    /** EXPORT PDF — paginated list */
    public function exportPdf(Request $request): Response
    {
        $data = ($this->getListAction)($request->only(['search']), 9999);
        return Pdf::loadView('pdf.accounting.closing_entries-list', [
            'items' => $data->items(),
            'title' => 'Closing Entries List',
        ])->setPaper('a4', 'landscape')->download("closing_entries-list.pdf");
    }

    /** EXPORT EXCEL */
    public function exportExcel(Request $request): BinaryFileResponse
    {
        return Excel::download(
            new ClosingEntryExport($request->only(['search'])),
            "closing_entries-export.xlsx"
        );
    }
}
