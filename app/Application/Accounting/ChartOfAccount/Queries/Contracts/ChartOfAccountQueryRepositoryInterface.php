<?php

declare(strict_types=1);

namespace App\Application\Accounting\ChartOfAccount\Queries\Contracts;

use Illuminate\Pagination\LengthAwarePaginator;

interface ChartOfAccountQueryRepositoryInterface
{
    public function paginate(array $filters = [], int $perPage = 15): LengthAwarePaginator;

    public function findById(int $id): ?array;
}
