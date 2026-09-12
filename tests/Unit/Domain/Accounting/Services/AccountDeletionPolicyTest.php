<?php

declare(strict_types=1);

namespace Tests\Unit\Domain\Accounting\Services;

use App\Domain\Accounting\Entities\ChartOfAccount;
use App\Domain\Accounting\Services\AccountDeletionPolicy;
use PHPUnit\Framework\TestCase;

/**
 * Extends PHPUnit's TestCase directly — no database, no container, no
 * Laravel bootstrap. This is what a real domain service test looks
 * like: pure input -> pure decision -> pure output/exception.
 */
final class AccountDeletionPolicyTest extends TestCase
{
    public function test_allows_deletion_when_account_has_no_ledger_entries(): void
    {
        $account = ChartOfAccount::reconstitute(['id' => 1, 'name' => 'Kas Kecil']);

        (new AccountDeletionPolicy())->ensureCanBeDeleted($account, hasPostedLedgerEntries: false);

        $this->addToAssertionCount(1); // no exception thrown = pass
    }

    public function test_forbids_deletion_when_account_has_ledger_entries(): void
    {
        $account = ChartOfAccount::reconstitute(['id' => 1, 'name' => 'Kas Kecil']);

        $this->expectException(\DomainException::class);
        $this->expectExceptionMessage("Chart of Account 'Kas Kecil' cannot be deleted because it has posted journal entries.");

        (new AccountDeletionPolicy())->ensureCanBeDeleted($account, hasPostedLedgerEntries: true);
    }
}
