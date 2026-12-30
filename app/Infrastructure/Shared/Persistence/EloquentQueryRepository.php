<?php

declare(strict_types=1);

namespace App\Infrastructure\Shared\Persistence;

use App\Application\Shared\DTOs\ListCriteria;
use App\Application\Shared\DTOs\PaginatedResult;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/** Dasar semua query repository: pencarian, pengurutan dan pagination. */
abstract class EloquentQueryRepository
{
    /** @var list<string> kolom yang ikut dicari oleh ?search= */
    protected array $searchable = ['name'];

    /** @var list<string> kolom yang boleh dipakai ?sort_by= */
    protected array $sortable = ['id', 'name', 'created_at', 'updated_at'];

    abstract protected function newQuery(): Builder;

    abstract protected function toEntity(Model $record): object;

    public function paginate(ListCriteria $criteria): PaginatedResult
    {
        $page = $this->filtered($criteria)->paginate(perPage: $criteria->perPage, page: $criteria->page);

        return new PaginatedResult(
            items: array_map(fn (Model $record): object => $this->toEntity($record), $page->items()),
            total: $page->total(),
            perPage: $page->perPage(),
            currentPage: $page->currentPage(),
            lastPage: $page->lastPage(),
        );
    }

    /** Filter dan urutan yang sama dipakai oleh daftar, PDF dan Excel. */
    public function filtered(ListCriteria $criteria): Builder
    {
        $query = $this->newQuery();

        if ($criteria->search !== null && $criteria->search !== '' && $this->searchable !== []) {
            // "!" sebagai karakter escape: % dan _ dari pengguna dicari apa adanya di semua database.
            $term = '%'.str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $criteria->search).'%';

            $query->where(function (Builder $where) use ($term): void {
                foreach ($this->searchable as $column) {
                    $wrapped = $where->getQuery()->getGrammar()->wrap($column);
                    $where->orWhereRaw("LOWER({$wrapped}) LIKE LOWER(?) ESCAPE '!'", [$term]);
                }
            });
        }

        $createdAt = $query->getModel()->getCreatedAtColumn();

        if ($criteria->startDate !== null) {
            $query->whereDate($createdAt, '>=', $criteria->startDate);
        }

        if ($criteria->endDate !== null) {
            $query->whereDate($createdAt, '<=', $criteria->endDate);
        }

        $sortBy = in_array($criteria->sortBy, $this->sortable, true) ? $criteria->sortBy : 'created_at';
        $direction = $criteria->sortDirection === 'asc' ? 'asc' : 'desc';

        return $query
            ->orderBy($sortBy, $direction)
            ->orderBy($query->getModel()->getKeyName(), $direction); // urutan stabil antar halaman
    }
}
