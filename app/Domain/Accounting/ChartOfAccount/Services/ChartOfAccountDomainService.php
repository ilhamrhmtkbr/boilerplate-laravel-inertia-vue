<?php

declare(strict_types=1);

namespace App\Domain\Accounting\ChartOfAccount\Services;

use App\Domain\Accounting\ChartOfAccount\Entities\ChartOfAccount;
use App\Domain\Accounting\ChartOfAccount\Repositories\ChartOfAccountRepositoryInterface;

/**
 * Aturan bisnis Chart Of Account yang butuh data lain (keunikan, status, relasi).
 * Dipanggil oleh Action sebelum data disimpan atau dihapus. Untuk menolak,
 * lempar BusinessRuleException (422) atau ConflictException (409).
 */
class ChartOfAccountDomainService
{
    public function __construct(
        protected readonly ChartOfAccountRepositoryInterface $repository,
    ) {}

    public function ensureCanCreate(ChartOfAccount $entity): void {}

    public function ensureCanUpdate(ChartOfAccount $entity): void {}

    public function ensureCanDelete(ChartOfAccount $entity): void {}
}
