<?php

declare(strict_types=1);

namespace App\Application\Accounting\ChartOfAccount\Contracts;

use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;

/** Sisi baca. Tambahkan query khusus laporan/dashboard di sini. */
interface ChartOfAccountQueryRepositoryInterface
{
    /** @return PaginatedResult<\App\Domain\Accounting\ChartOfAccount\Entities\ChartOfAccount> */
    public function paginate(ListCriteria $criteria): PaginatedResult;
}
