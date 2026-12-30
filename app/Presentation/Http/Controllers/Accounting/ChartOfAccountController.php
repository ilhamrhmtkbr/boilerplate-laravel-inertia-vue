<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Accounting;

use App\Application\Accounting\ChartOfAccount\Actions\CreateChartOfAccountAction;
use App\Application\Accounting\ChartOfAccount\Actions\DeleteChartOfAccountAction;
use App\Application\Accounting\ChartOfAccount\Actions\GetChartOfAccountAction;
use App\Application\Accounting\ChartOfAccount\Actions\ListChartOfAccountAction;
use App\Application\Accounting\ChartOfAccount\Actions\UpdateChartOfAccountAction;
use App\Application\Accounting\ChartOfAccount\DTOs\ChartOfAccountData;
use App\Infrastructure\Accounting\ChartOfAccount\Models\ChartOfAccountModel;
use App\Presentation\Http\Requests\Accounting\ChartOfAccount\StoreChartOfAccountRequest;
use App\Presentation\Http\Requests\Accounting\ChartOfAccount\UpdateChartOfAccountRequest;
use App\Presentation\Http\Requests\Shared\ListRequest;
use App\Presentation\Http\Resources\Accounting\ChartOfAccountResource;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

/** Tipis: validasi ada di Form Request, otorisasi di route (Policy), logika di Action. */
final class ChartOfAccountController
{
    public function index(ListRequest $request, ListChartOfAccountAction $action): Response
    {
        $criteria = $request->criteria();
        $result = $action->handle($criteria);

        return Inertia::render('Accounting/ChartOfAccount/Index', [
            'items' => [
                'data' => array_map(
                    fn (object $entity): array => (new ChartOfAccountResource($entity))->resolve($request),
                    $result->items,
                ),
                'meta' => [
                    'current_page' => $result->currentPage,
                    'last_page' => $result->lastPage,
                    'per_page' => $result->perPage,
                    'total' => $result->total,
                ],
            ],
            'filters' => [
                'search' => $criteria->search ?? '',
                'sort' => $criteria->sortBy.':'.$criteria->sortDirection,
                'per_page' => $criteria->perPage,
            ],
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Accounting/ChartOfAccount/Create');
    }

    public function store(StoreChartOfAccountRequest $request, CreateChartOfAccountAction $action): RedirectResponse
    {
        $action->handle(ChartOfAccountData::fromArray($request->validated()));

        return redirect()->route('accounting.chart-of-accounts.index')->with('success', __(':name created.', ['name' => 'Chart Of Account']));
    }

    public function show(ChartOfAccountModel $record, GetChartOfAccountAction $action): Response
    {
        return $this->page('Show', (int) $record->getKey(), $action);
    }

    public function edit(ChartOfAccountModel $record, GetChartOfAccountAction $action): Response
    {
        return $this->page('Edit', (int) $record->getKey(), $action);
    }

    public function update(ChartOfAccountModel $record, UpdateChartOfAccountRequest $request, UpdateChartOfAccountAction $action): RedirectResponse
    {
        $action->handle((int) $record->getKey(), ChartOfAccountData::fromArray($request->validated()));

        return redirect()->route('accounting.chart-of-accounts.show', $record->getKey())->with('success', __(':name updated.', ['name' => 'Chart Of Account']));
    }

    public function destroy(ChartOfAccountModel $record, DeleteChartOfAccountAction $action): RedirectResponse
    {
        $action->handle((int) $record->getKey());

        return redirect()->route('accounting.chart-of-accounts.index')->with('success', __(':name deleted.', ['name' => 'Chart Of Account']));
    }

    private function page(string $page, int $id, GetChartOfAccountAction $action): Response
    {
        $entity = $action->handle($id);

        return Inertia::render('Accounting/ChartOfAccount/'.$page, [
            'record' => (new ChartOfAccountResource($entity))->resolve(request()),
        ]);
    }
}
