<?php

declare(strict_types=1);

namespace App\Infrastructure\Accounting\ChartOfAccount\Persistence;

use App\Domain\Accounting\ChartOfAccount\Entities\ChartOfAccount;
use App\Infrastructure\Accounting\ChartOfAccount\Models\ChartOfAccountModel;

/** Satu-satunya tempat yang memetakan kolom tabel chart_of_accounts ke Domain Entity. */
final class ChartOfAccountMapper
{
    public static function toEntity(ChartOfAccountModel $record): ChartOfAccount
    {
        return ChartOfAccount::reconstitute(
            id: (int) $record->getKey(),
            name: (string) $record->getAttribute('name'),
            createdAt: $record->getAttribute('created_at')?->toDateTimeImmutable(),
            updatedAt: $record->getAttribute('updated_at')?->toDateTimeImmutable(),
        );
    }

    /** @return array<string, mixed> */
    public static function toAttributes(ChartOfAccount $entity): array
    {
        return [
            'name' => $entity->name(),
        ];
    }
}
