<?php

declare(strict_types=1);

namespace App\Domain\Accounting\ChartOfAccount\Repositories;

use App\Domain\Accounting\ChartOfAccount\Entities\ChartOfAccount;
use App\Domain\Accounting\ChartOfAccount\Exceptions\ChartOfAccountNotFoundException;

/** Sisi tulis. Daftar/pencarian ada di Application\...\Contracts. */
interface ChartOfAccountRepositoryInterface
{
    public function findById(int $id): ?ChartOfAccount;

    /** @throws ChartOfAccountNotFoundException */
    public function findOrFail(int $id): ChartOfAccount;

    public function save(ChartOfAccount $entity): ChartOfAccount;

    public function delete(ChartOfAccount $entity): void;
}
