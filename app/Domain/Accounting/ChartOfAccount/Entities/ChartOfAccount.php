<?php

declare(strict_types=1);

namespace App\Domain\Accounting\ChartOfAccount\Entities;

use App\Domain\Shared\Exceptions\BusinessRuleException;
use DateTimeImmutable;

/**
 * Domain Entity Chart Of Account, bebas dari Laravel/Eloquent.
 * Tambahkan property, perilaku, dan invariant bisnis di sini.
 */
final class ChartOfAccount
{
    private function __construct(
        private readonly ?int $id,
        private string $name,
        private readonly ?DateTimeImmutable $createdAt,
        private readonly ?DateTimeImmutable $updatedAt,
    ) {}

    public static function create(string $name): self
    {
        return new self(null, self::validName($name), null, null);
    }

    /** Dipakai layer persistence untuk membangun ulang data yang tersimpan. */
    public static function reconstitute(
        int $id,
        string $name,
        ?DateTimeImmutable $createdAt,
        ?DateTimeImmutable $updatedAt,
    ): self {
        return new self($id, $name, $createdAt, $updatedAt);
    }

    public function rename(string $name): void
    {
        $this->name = self::validName($name);
    }

    public function id(): ?int
    {
        return $this->id;
    }

    public function name(): string
    {
        return $this->name;
    }

    public function createdAt(): ?DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function updatedAt(): ?DateTimeImmutable
    {
        return $this->updatedAt;
    }

    private static function validName(string $name): string
    {
        $name = trim($name);

        if ($name === '') {
            throw new BusinessRuleException('Name cannot be empty.');
        }

        return $name;
    }
}
