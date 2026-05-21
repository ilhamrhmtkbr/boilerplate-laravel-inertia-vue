<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Inertia\Accounting;

use App\Application\Accounting\TrialBalance\Actions\GetTrialBalanceListAction;
use App\Application\Accounting\TrialBalance\Actions\GetTrialBalanceByIdAction;
use App\Application\Accounting\TrialBalance\Actions\CreateTrialBalanceAction;
use App\Application\Accounting\TrialBalance\Actions\UpdateTrialBalanceAction;
use App\Application\Accounting\TrialBalance\Actions\DeleteTrialBalanceAction;
use App\Application\Accounting\TrialBalance\DTOs\TrialBalanceDTO;
use App\Infrastructure\Accounting\Exports\TrialBalanceExport;
use App\Presentation\Http\Requests\Accounting\StoreTrialBalanceRequest;
use App\Presentation\Http\Requests\Accounting\UpdateTrialBalanceRequest;
use App\Presentation\Http\Resources\Accounting\TrialBalanceResource;
use App\Presentation\Http\Resources\Accounting\TrialBalanceCollection;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Inertia\Inertia;
use Inertia\Response as InertiaResponse;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class TrialBalanceInertiaController
{
    public function __construct(
        private readonly GetTrialBalanceListAction  $getListAction,
        private readonly GetTrialBalanceByIdAction  $getByIdAction,
        private readonly CreateTrialBalanceAction   $createAction,
        private readonly UpdateTrialBalanceAction   $updateAction,
        private readonly DeleteTrialBalanceAction   $deleteAction,
    ) {}

    /** INDEX — Accounting/TrialBalance/Index.vue */
    public function index(Request $request): InertiaResponse
    {
        $filters  = $request->only(['search', 'sort', 'order', 'page']);
        $perPage  = (int) $request->get('per_page', 15);
        $paginated = ($this->getListAction)($filters, $perPage);

        return Inertia::render('Accounting/TrialBalance/Index', [
            'items'   => new TrialBalanceCollection($paginated),
            'filters' => array_merge($filters, ['per_page' => $perPage]),
        ]);
    }

    /** CREATE — Accounting/TrialBalance/Create.vue */
    public function create(): InertiaResponse
    {
        return Inertia::render('Accounting/TrialBalance/Create');
    }

    /** STORE */
    public function store(StoreTrialBalanceRequest $request): RedirectResponse
    {
        try {
            ($this->createAction)(TrialBalanceDTO::fromArray($request->validated()));
            return redirect()
                ->route('accounting.trial-balances.index')
                ->with('success', 'Trial Balances created successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()])->withInput();
        }
    }

    /** SHOW — Accounting/TrialBalance/Show.vue */
    public function show(int $id): InertiaResponse
    {
        $entity = ($this->getByIdAction)($id);
        return Inertia::render('Accounting/TrialBalance/Show', [
            'trialBalance' => new TrialBalanceResource($entity),
        ]);
    }

    /** EDIT — Accounting/TrialBalance/Edit.vue */
    public function edit(int $id): InertiaResponse
    {
        $entity = ($this->getByIdAction)($id);
        return Inertia::render('Accounting/TrialBalance/Edit', [
            'trialBalance' => new TrialBalanceResource($entity),
        ]);
    }

    /** UPDATE */
    public function update(UpdateTrialBalanceRequest $request, int $id): RedirectResponse
    {
        try {
            ($this->updateAction)($id, TrialBalanceDTO::fromArray($request->validated()));
            return redirect()
                ->route('accounting.trial-balances.show', $id)
                ->with('success', 'Trial Balances updated successfully.');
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
                ->route('accounting.trial-balances.index')
                ->with('success', 'Trial Balances deleted successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()]);
        }
    }

    /** DOWNLOAD PDF — single entity detail */
    public function downloadPdf(int $id): Response
    {
        $entity = ($this->getByIdAction)($id);
        return Pdf::loadView('pdf.accounting.trial_balances-detail', [
            'entity' => $entity,
            'title'  => 'Trial Balances Report',
        ])->setPaper('a4', 'portrait')->download("trial_balances-{$id}.pdf");
    }

    /** EXPORT PDF — paginated list */
    public function exportPdf(Request $request): Response
    {
        $data = ($this->getListAction)($request->only(['search']), 9999);
        return Pdf::loadView('pdf.accounting.trial_balances-list', [
            'items' => $data->items(),
            'title' => 'Trial Balances List',
        ])->setPaper('a4', 'landscape')->download("trial_balances-list.pdf");
    }

    /** EXPORT EXCEL */
    public function exportExcel(Request $request): BinaryFileResponse
    {
        return Excel::download(
            new TrialBalanceExport($request->only(['search'])),
            "trial_balances-export.xlsx"
        );
    }
}
