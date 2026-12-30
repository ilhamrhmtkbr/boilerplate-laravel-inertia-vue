<?php

declare(strict_types=1);

namespace App\Application\Shared\DTOs;

/** @template T of object */
final class PaginatedResult
{
    /** @param list<T> $items */
    public function __construct(
        public readonly array $items,
        public readonly int $total,
        public readonly int $perPage,
        public readonly int $currentPage,
        public readonly int $lastPage,
    ) {}
}
