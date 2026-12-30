<?php

declare(strict_types=1);

namespace App\Infrastructure\Accounting\ChartOfAccount\Persistence;

use App\Domain\Accounting\ChartOfAccount\Entities\ChartOfAccount;
use App\Domain\Accounting\ChartOfAccount\Exceptions\ChartOfAccountNotFoundException;
use App\Domain\Accounting\ChartOfAccount\Repositories\ChartOfAccountRepositoryInterface;
use App\Infrastructure\Accounting\ChartOfAccount\Models\ChartOfAccountModel;

class EloquentChartOfAccountRepository implements ChartOfAccountRepositoryInterface
{
    public function findById(int $id): ?ChartOfAccount
    {
        $record = ChartOfAccountModel::query()->find($id);

        return $record === null ? null : ChartOfAccountMapper::toEntity($record);
    }

    public function findOrFail(int $id): ChartOfAccount
    {
        return $this->findById($id) ?? throw ChartOfAccountNotFoundException::withId($id);
    }

    public function save(ChartOfAccount $entity): ChartOfAccount
    {
        $record = $entity->id() === null
            ? new ChartOfAccountModel
            : ChartOfAccountModel::query()->find($entity->id())
                ?? throw ChartOfAccountNotFoundException::withId($entity->id());

        $record->fill(ChartOfAccountMapper::toAttributes($entity))->save();

        return ChartOfAccountMapper::toEntity($record->refresh());
    }

    public function delete(ChartOfAccount $entity): void
    {
        if ($entity->id() !== null) {
            ChartOfAccountModel::query()->find($entity->id())?->delete();
        }
    }
}
