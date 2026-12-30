<?php

declare(strict_types=1);

namespace Tests\Feature\Accounting;

use App\Infrastructure\Accounting\ChartOfAccount\Models\ChartOfAccountModel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Tests\Concerns\InteractsWithUsers;
use Tests\TestCase;

final class ChartOfAccountExportTest extends TestCase
{
    use InteractsWithUsers, RefreshDatabase;

    private const ROUTE = 'accounting.chart-of-accounts.export.excel';

    protected function setUp(): void
    {
        parent::setUp();

        if (config('ddd-modules.modules.Accounting.ChartOfAccount') === null
            || ! in_array('excel', config('ddd-modules.features', []), true)) {
            $this->markTestSkipped('Export Excel ChartOfAccount tidak aktif.');
        }
    }

    public function test_export_requires_permission(): void
    {
        $this->actingAsUser(['accounting.chart-of-accounts.view']);

        $this->getJson(route(self::ROUTE))->assertForbidden();
    }

    public function test_download_is_a_spreadsheet_with_values_stored_as_text(): void
    {
        $this->actingAsUser(['accounting.chart-of-accounts.export']);
        ChartOfAccountModel::query()->create(['name' => '=1+1']);

        $file = $this->get(route(self::ROUTE))->assertOk()->baseResponse->getFile()->getPathname();
        $cell = IOFactory::load($file)->getActiveSheet()->getCell('B2');

        $this->assertSame('=1+1', $cell->getValue());
        $this->assertSame(DataType::TYPE_STRING, $cell->getDataType());

        unlink($file);
    }
}
