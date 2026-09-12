<?php

declare(strict_types=1);

namespace App\Application\Accounting\ChartOfAccount\Queries;

use App\Application\Accounting\ChartOfAccount\Queries\Contracts\ChartOfAccountQueryRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Read-only listing query. No domain behavior is involved — this simply
 * fetches display data. See Section 5 of the architecture guideline.
 */
final class GetChartOfAccountListQuery
{
    public function __construct(private readonly ChartOfAccountQueryRepositoryInterface $queryRepository) {}

    public function __invoke(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->queryRepository->paginate($filters, $perPage);
    }
}
