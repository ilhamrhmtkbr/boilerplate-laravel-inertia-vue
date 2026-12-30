<?php

declare(strict_types=1);

namespace Tests\Feature\Accounting;

use App\Infrastructure\Accounting\ChartOfAccount\Models\ChartOfAccountModel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\InteractsWithUsers;
use Tests\TestCase;

final class ChartOfAccountPdfTest extends TestCase
{
    use InteractsWithUsers, RefreshDatabase;

    private const ROUTE = 'accounting.chart-of-accounts.';

    protected function setUp(): void
    {
        parent::setUp();

        if (config('ddd-modules.modules.Accounting.ChartOfAccount') === null
            || ! in_array('pdf', config('ddd-modules.features', []), true)) {
            $this->markTestSkipped('PDF ChartOfAccount tidak aktif.');
        }
    }

    public function test_guests_cannot_download(): void
    {
        $this->getJson(route(self::ROUTE.'export.pdf'))->assertUnauthorized();
    }

    public function test_list_and_detail_are_rendered_as_pdf(): void
    {
        $this->actingAsUser(['accounting.chart-of-accounts.view', 'accounting.chart-of-accounts.export']);
        $id = ChartOfAccountModel::query()->create(['name' => 'Alpha'])->getKey();

        foreach ([route(self::ROUTE.'export.pdf'), route(self::ROUTE.'pdf', $id)] as $url) {
            $this->assertStringStartsWith('%PDF', (string) $this->get($url)->assertOk()->getContent());
        }
    }
}
