<?php

declare(strict_types=1);

namespace App\Infrastructure\Accounting\ChartOfAccount\Persistence;

use App\Application\Accounting\ChartOfAccount\Contracts\ChartOfAccountQueryRepositoryInterface;
use App\Infrastructure\Accounting\ChartOfAccount\Models\ChartOfAccountModel;
use App\Infrastructure\Shared\Persistence\EloquentQueryRepository;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Model as EloquentModel;

/**
 * Query baca Chart Of Account. Daftar, export Excel dan PDF memakai filtered() yang sama.
 * Atur kolom pencarian/pengurutan lewat $searchable dan $sortable.
 */
class ChartOfAccountQueryRepository extends EloquentQueryRepository implements ChartOfAccountQueryRepositoryInterface
{
    protected function newQuery(): EloquentBuilder
    {
        return ChartOfAccountModel::query();
    }

    /** @param ChartOfAccountModel $record */
    protected function toEntity(EloquentModel $record): object
    {
        return ChartOfAccountMapper::toEntity($record);
    }
}
