<?php

declare(strict_types=1);

namespace App\Application\Accounting\ChartOfAccount\Actions;

use App\Application\Accounting\ChartOfAccount\Contracts\ChartOfAccountQueryRepositoryInterface;
use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

class ListChartOfAccountAction
{
    public function __construct(
        private readonly ChartOfAccountQueryRepositoryInterface $queries,
    ) {}

    /** @return PaginatedResult<\App\Domain\Accounting\ChartOfAccount\Entities\ChartOfAccount> */
    public function handle(ListCriteria $criteria): PaginatedResult
    {
        return $this->queries->paginate($criteria);
    }
}
