<?php

declare(strict_types=1);

namespace App\Domain\Accounting\Services;

use App\Domain\Accounting\Entities\ChartOfAccount;

/**
 * EXAMPLE DOMAIN SERVICE — illustration only, not wired into any Command.
 * ============================================================================
 *
 * This is the one example file referenced by DOMAIN_SERVICE_GUIDE.md. It
 * shows what a *real* domain service looks like, using the exact rule
 * from the architecture brief: "Account cannot be deleted if it has
 * journal entries."
 *
 * It is intentionally NOT called from DeleteChartOfAccountCommand — doing
 * that would bake an unconfirmed business rule into the skeleton, which
 * is precisely what this project set out to avoid. Delete or replace
 * this file once the real Accounting rules are known.
 *
 * Why this qualifies as a genuine Domain Service (see the 3-point test
 * in DOMAIN_SERVICE_GUIDE.md):
 *   1. It is a real business rule, not input validation.
 *   2. It does not naturally belong to ChartOfAccount alone — deciding
 *      "can this be deleted" depends on data from a DIFFERENT aggregate
 *      (GeneralLedger entries), so it cannot be a self-contained method
 *      on the ChartOfAccount entity.
 *   3. It coordinates two domain concepts: ChartOfAccount + the fact
 *      that ledger entries exist against it.
 *
 * How it WOULD be wired in (not done here — reference only):
 *
 *   final class DeleteChartOfAccountCommand
 *   {
 *       public function __construct(
 *           private readonly ChartOfAccountRepositoryInterface $repository,
 *           private readonly AccountDeletionPolicy $policy,
 *           private readonly GeneralLedgerRepositoryInterface $ledgerRepository,
 *       ) {}
 *
 *       public function __invoke(int $id): void
 *       {
 *           DB::transaction(function () use ($id) {
 *               $account    = $this->repository->findOrFail($id);
 *               $hasEntries = $this->ledgerRepository->existsForAccount($id);
 *               $this->policy->ensureCanBeDeleted($account, $hasEntries);
 *               $this->repository->delete($id);
 *           });
 *       }
 *   }
 */
final class AccountDeletionPolicy
{
    /**
     * @throws \DomainException when the account still has posted ledger entries.
     */
    public function ensureCanBeDeleted(ChartOfAccount $account, bool $hasPostedLedgerEntries): void
    {
        if ($hasPostedLedgerEntries) {
            throw new \DomainException(
                "Chart of Account '{$account->name}' cannot be deleted because it has posted journal entries."
            );
        }
    }
}
