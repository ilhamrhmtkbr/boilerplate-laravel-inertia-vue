<?php

declare(strict_types=1);

namespace App\Infrastructure\Accounting\Persistence\Eloquent;

use App\Application\Accounting\ChartOfAccount\Queries\Contracts\ChartOfAccountQueryRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class ChartOfAccountQueryRepository implements ChartOfAccountQueryRepositoryInterface
{
    public function __construct(
        private readonly ChartOfAccountModel $model,
    ) {}

    public function paginate(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = $this->model->newQuery();

        if (!empty($filters['search'])) {
            $query->where('name', 'like', '%' . $filters['search'] . '%');
        }

        if (!empty($filters['sort']) && !empty($filters['order'])) {
            $allowed = ['id', 'name', 'created_at'];
            $sort    = in_array($filters['sort'], $allowed, true) ? $filters['sort'] : 'created_at';
            $order   = strtolower($filters['order']) === 'asc' ? 'asc' : 'desc';
            $query->orderBy($sort, $order);
        } else {
            $query->latest();
        }

        return $query->paginate(
            perPage:  $perPage,
            columns:  ['*'],
            pageName: 'page',
            page:     $filters['page'] ?? null,
        );
    }

    public function findById(int $id): ?array
    {
        return $this->model->find($id)?->toArray();
    }
}
