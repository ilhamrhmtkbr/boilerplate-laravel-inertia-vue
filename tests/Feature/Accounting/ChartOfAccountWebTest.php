<?php

declare(strict_types=1);

namespace Tests\Feature\Accounting;

use App\Infrastructure\Accounting\ChartOfAccount\Models\ChartOfAccountModel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\Concerns\InteractsWithUsers;
use Tests\TestCase;

final class ChartOfAccountWebTest extends TestCase
{
    use InteractsWithUsers, RefreshDatabase;

    private const ROUTE = 'accounting.chart-of-accounts.';

    protected function setUp(): void
    {
        parent::setUp();

        if (config('ddd-modules.modules.Accounting.ChartOfAccount') === null) {
            $this->markTestSkipped('ChartOfAccount tidak lagi dideklarasikan di MODULES.');
        }
    }

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get(route(self::ROUTE.'index'))->assertRedirect(route('login'));
        $this->get(route(self::ROUTE.'show', 999))->assertRedirect(route('login'));
    }

    public function test_users_without_permission_are_forbidden(): void
    {
        $this->actingAsUser([]);

        $this->get(route(self::ROUTE.'index'))->assertForbidden();
        $this->post(route(self::ROUTE.'store'), ['name' => 'Alpha'])->assertForbidden();
    }

    public function test_it_lists_searches_and_paginates(): void
    {
        $this->actingAsUser(['accounting.chart-of-accounts.view']);
        ChartOfAccountModel::query()->create(['name' => 'Alpha']);
        ChartOfAccountModel::query()->create(['name' => 'Beta']);

        $this->get(route(self::ROUTE.'index', ['per_page' => 1, 'sort' => 'name:desc']))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Accounting/ChartOfAccount/Index')
                ->where('items.meta.total', 2)
                ->has('items.data', 1)
                ->where('items.data.0.name', 'Beta')
                ->where('filters.sort', 'name:desc'));

        $this->get(route(self::ROUTE.'index', ['search' => 'alp']))
            ->assertInertia(fn (Assert $page) => $page->where('items.meta.total', 1));
    }

    public function test_it_filters_by_date_range(): void
    {
        $this->actingAsUser(['accounting.chart-of-accounts.view']);
        ChartOfAccountModel::query()->create(['name' => 'Alpha']);

        $this->get(route(self::ROUTE.'index', ['end_date' => now()->subDay()->format('Y-m-d')]))
            ->assertInertia(fn (Assert $page) => $page->where('items.meta.total', 0));
    }

    public function test_it_renders_every_page(): void
    {
        $this->actingAsUser(['*']);
        $id = ChartOfAccountModel::query()->create(['name' => 'Alpha'])->getKey();

        $pages = [
            'Index' => ['index', 'items.data.0.name'],
            'Show' => ['show', 'record.name'],
            'Edit' => ['edit', 'record.name'],
        ];

        foreach ($pages as $component => [$route, $prop]) {
            $this->get(route(self::ROUTE.$route, $route === 'index' ? [] : $id))
                ->assertOk()
                ->assertInertia(fn (Assert $page) => $page
                    ->component('Accounting/ChartOfAccount/'.$component)
                    ->where($prop, 'Alpha'));
        }

        $this->get(route(self::ROUTE.'create'))
            ->assertInertia(fn (Assert $page) => $page->component('Accounting/ChartOfAccount/Create'));
    }

    public function test_it_creates_a_record(): void
    {
        $this->actingAsUser(['accounting.chart-of-accounts.create']);

        $this->post(route(self::ROUTE.'store'), ['name' => '  Gamma  '])
            ->assertRedirect(route(self::ROUTE.'index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('chart_of_accounts', ['name' => 'Gamma']);
    }

    public function test_it_validates_input(): void
    {
        $this->actingAsUser(['accounting.chart-of-accounts.create']);

        $this->post(route(self::ROUTE.'store'), ['name' => ''])->assertSessionHasErrors('name');

        $this->assertDatabaseCount('chart_of_accounts', 0);
    }

    public function test_it_updates_and_soft_deletes_a_record(): void
    {
        $this->actingAsUser([
            'accounting.chart-of-accounts.view',
            'accounting.chart-of-accounts.update',
            'accounting.chart-of-accounts.delete',
        ]);
        $id = ChartOfAccountModel::query()->create(['name' => 'Delta'])->getKey();

        $this->put(route(self::ROUTE.'update', $id), ['name' => 'Epsilon'])
            ->assertRedirect(route(self::ROUTE.'show', $id));

        $this->assertDatabaseHas('chart_of_accounts', ['id' => $id, 'name' => 'Epsilon']);

        $this->delete(route(self::ROUTE.'destroy', $id))->assertRedirect(route(self::ROUTE.'index'));

        $this->assertSoftDeleted('chart_of_accounts', ['id' => $id]);
        $this->get(route(self::ROUTE.'show', $id))->assertNotFound();
    }
}
