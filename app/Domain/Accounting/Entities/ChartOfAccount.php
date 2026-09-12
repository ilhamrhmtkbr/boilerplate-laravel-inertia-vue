<?php

declare(strict_types=1);

namespace App\Domain\Accounting\Entities;

/**
 * Domain entity for ChartOfAccount.
 *
 * This is a skeleton: only identity + basic attributes are modeled here.
 * Add behavior methods (e.g. activate(), deactivate(), business invariant
 * checks) here once the real business rules for ChartOfAccount are known.
 * Do NOT add framework/Eloquent dependencies to this class.
 */
class ChartOfAccount
{
    public function __construct(
        public readonly ?int $id,
        public readonly string $name,
        public readonly ?\DateTimeImmutable $createdAt = null,
        public readonly ?\DateTimeImmutable $updatedAt = null,
    ) {}

    public static function reconstitute(array $data): self
    {
        return new self(
            id:        $data['id'],
            name:      $data['name'] ?? '',
            createdAt: isset($data['created_at']) ? new \DateTimeImmutable($data['created_at']) : null,
            updatedAt: isset($data['updated_at']) ? new \DateTimeImmutable($data['updated_at']) : null,
        );
    }

    public function toArray(): array
    {
        return [
            'id'         => $this->id,
            'name'       => $this->name,
            'created_at' => $this->createdAt?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updatedAt?->format('Y-m-d H:i:s'),
        ];
    }
}
