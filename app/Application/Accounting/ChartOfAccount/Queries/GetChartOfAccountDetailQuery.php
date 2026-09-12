<?php

declare(strict_types=1);

namespace App\Application\Accounting\ChartOfAccount\Queries;

use App\Application\Accounting\ChartOfAccount\Queries\Contracts\ChartOfAccountQueryRepositoryInterface;

/**
 * Read-only detail query for display (Show/Edit pages). Returns a plain
 * array, not the Domain Entity — this is deliberate: rendering a page
 * does not require domain behavior. Returns null when not found; the
 * controller decides how to respond (see Presentation layer).
 */
final class GetChartOfAccountDetailQuery
{
    public function __construct(private readonly ChartOfAccountQueryRepositoryInterface $queryRepository) {}

    public function __invoke(int $id): ?array
    {
        return $this->queryRepository->findById($id);
    }
}
