<?php

declare(strict_types=1);

namespace App\Domain\Accounting\ChartOfAccount\Exceptions;

use App\Domain\Shared\Exceptions\EntityNotFoundException;

final class ChartOfAccountNotFoundException extends EntityNotFoundException
{
    public static function withId(int $id): self
    {
        return new self("Chart Of Account {$id} was not found.");
    }
}
