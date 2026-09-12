<?php

declare(strict_types=1);

namespace App\Application\Accounting\ChartOfAccount\Commands;

use App\Application\Accounting\ChartOfAccount\DTOs\ChartOfAccountDTO;
use App\Domain\Accounting\Entities\ChartOfAccount;
use App\Domain\Accounting\Repositories\ChartOfAccountRepositoryInterface;
use Illuminate\Support\Facades\DB;

final class UpdateChartOfAccountCommand
{
    public function __construct(private readonly ChartOfAccountRepositoryInterface $repository) {}

    public function __invoke(int $id, ChartOfAccountDTO $dto): ChartOfAccount
    {
        return DB::transaction(function () use ($id, $dto) {
            $this->repository->findOrFail($id);

            return $this->repository->update($id, $dto->toArray());
        });
    }
}
