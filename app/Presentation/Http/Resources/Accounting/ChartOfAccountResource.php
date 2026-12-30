<?php

declare(strict_types=1);

namespace App\Presentation\Http\Resources\Accounting;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @property-read \App\Domain\Accounting\ChartOfAccount\Entities\ChartOfAccount $resource */
final class ChartOfAccountResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->resource->id(),
            'name' => $this->resource->name(),
            'created_at' => $this->resource->createdAt()?->format('d M Y H:i'),
            'updated_at' => $this->resource->updatedAt()?->format('d M Y H:i'),
        ];
    }
}
