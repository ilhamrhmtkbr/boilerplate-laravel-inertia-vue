<?php

declare(strict_types=1);

namespace Tests\Unit\Domain\Accounting;

use App\Domain\Accounting\Entities\ChartOfAccount;
use PHPUnit\Framework\TestCase;

/**
 * Pure unit test — extends PHPUnit's TestCase directly, NOT Laravel's.
 * No database, no service container, no HTTP kernel gets booted. This
 * is the payoff of keeping the Domain layer framework-free: behavior
 * can be verified in isolation, in milliseconds.
 */
final class ChartOfAccountEntityTest extends TestCase
{
    public function test_reconstitute_maps_array_data_to_entity(): void
    {
        $entity = ChartOfAccount::reconstitute([
            'id'         => 1,
            'name'       => 'Sample ChartOfAccount',
            'created_at' => '2024-01-15 10:00:00',
            'updated_at' => '2024-01-16 11:30:00',
        ]);

        $this->assertSame(1, $entity->id);
        $this->assertSame('Sample ChartOfAccount', $entity->name);
        $this->assertSame('2024-01-15 10:00:00', $entity->createdAt->format('Y-m-d H:i:s'));
        $this->assertSame('2024-01-16 11:30:00', $entity->updatedAt->format('Y-m-d H:i:s'));
    }

    public function test_reconstitute_handles_missing_timestamps(): void
    {
        $entity = ChartOfAccount::reconstitute(['id' => null, 'name' => 'Draft']);

        $this->assertNull($entity->id);
        $this->assertNull($entity->createdAt);
        $this->assertNull($entity->updatedAt);
    }

    public function test_to_array_round_trips_back_to_the_same_shape(): void
    {
        $original = [
            'id'         => 5,
            'name'       => 'Round Trip',
            'created_at' => '2024-02-01 08:00:00',
            'updated_at' => '2024-02-01 08:00:00',
        ];

        $entity = ChartOfAccount::reconstitute($original);

        $this->assertSame($original, $entity->toArray());
    }
}
