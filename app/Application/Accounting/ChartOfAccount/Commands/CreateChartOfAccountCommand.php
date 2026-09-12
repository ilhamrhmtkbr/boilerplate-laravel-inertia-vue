<?php

declare(strict_types=1);

namespace App\Application\Accounting\ChartOfAccount\Commands;

use App\Application\Accounting\ChartOfAccount\DTOs\ChartOfAccountDTO;
use App\Domain\Accounting\Entities\ChartOfAccount;
use App\Domain\Accounting\Repositories\ChartOfAccountRepositoryInterface;
use Illuminate\Support\Facades\DB;

/**
 * Application use case: create a ChartOfAccount.
 *
 * This talks to the Domain repository abstraction directly — there is no
 * Domain Service here because there is no domain rule to enforce yet
 * (see DOMAIN_SERVICE_GUIDE.md). If ChartOfAccount creation later needs to enforce a
 * real business invariant, that rule belongs on the ChartOfAccount entity itself or
 * in a purpose-named Domain Service that this Command calls before
 * persisting — not in a generic "DomainService::create()" forwarder.
 */
final class CreateChartOfAccountCommand
{
    public function __construct(private readonly ChartOfAccountRepositoryInterface $repository) {}

    public function __invoke(ChartOfAccountDTO $dto): ChartOfAccount
    {
        return DB::transaction(fn () => $this->repository->create($dto->toArray()));
    }
}
