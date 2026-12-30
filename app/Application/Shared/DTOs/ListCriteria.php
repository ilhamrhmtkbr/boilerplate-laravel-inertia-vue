<?php

declare(strict_types=1);

namespace App\Application\Shared\DTOs;

/** Filter, urutan dan halaman untuk daftar data. */
final class ListCriteria
{
    public function __construct(
        public readonly ?string $search = null,
        public readonly string $sortBy = 'created_at',
        public readonly string $sortDirection = 'desc',
        public readonly int $perPage = 15,
        public readonly int $page = 1,
        public readonly ?string $startDate = null,
        public readonly ?string $endDate = null,
    ) {}
}
