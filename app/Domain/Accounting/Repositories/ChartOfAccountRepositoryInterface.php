<?php

declare(strict_types=1);

namespace App\Domain\Accounting\Repositories;

use App\Domain\Accounting\Entities\ChartOfAccount;

interface ChartOfAccountRepositoryInterface
{
    public function findById(int $id): ?ChartOfAccount;

    public function findOrFail(int $id): ChartOfAccount;

    public function create(array $data): ChartOfAccount;

    public function update(int $id, array $data): ChartOfAccount;

    public function delete(int $id): void;

    public function exists(int $id): bool;
}
