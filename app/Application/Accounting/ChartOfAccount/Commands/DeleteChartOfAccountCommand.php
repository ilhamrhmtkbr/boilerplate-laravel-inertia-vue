<?php

declare(strict_types=1);

namespace App\Application\Accounting\ChartOfAccount\Commands;

use App\Domain\Accounting\Repositories\ChartOfAccountRepositoryInterface;
use Illuminate\Support\Facades\DB;

final class DeleteChartOfAccountCommand
{
    public function __construct(private readonly ChartOfAccountRepositoryInterface $repository) {}

    public function __invoke(int $id): void
    {
        DB::transaction(function () use ($id) {
            $this->repository->findOrFail($id);
            $this->repository->delete($id);
        });
    }
}
