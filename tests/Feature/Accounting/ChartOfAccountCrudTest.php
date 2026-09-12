<?php

declare(strict_types=1);

namespace Tests\Feature\Accounting;

use App\Infrastructure\Accounting\Persistence\Eloquent\ChartOfAccount as ChartOfAccountModel;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

/**
 * Feature test — full HTTP flow through routes, controller, Command/Query,
 * down to the database. Pairs with the pure Domain unit test in
 * tests/Unit/Domain/Accounting/ChartOfAccountEntityTest.php, which tests Entity behavior
 * in isolation without booting Laravel at all.
 *
 * Note on assertions: a JsonResource passed as an Inertia prop is resolved
 * through Laravel's normal Resource response pipeline, so it keeps the
 * default 'data' wrapper (hence 'chartOfAccount.data.name' below, not
 * 'chartOfAccount.name'). If \Illuminate\Http\Resources\Json\JsonResource::withoutWrapping()
 * is ever added to this project, update these assertions accordingly.
 */
final class ChartOfAccountCrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    public function test_index_renders_the_list_page(): void
    {
        ChartOfAccountModel::factory()->count(3)->create();

        $this->get(route('accounting.chart-of-accounts.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Accounting/ChartOfAccount/Index')
                ->has('items.data', 3)
            );
    }

    public function test_store_creates_a_record(): void
    {
        $response = $this->post(route('accounting.chart-of-accounts.store'), [
            'name' => 'Test Chart Of Accounts',
        ]);

        $response->assertRedirect(route('accounting.chart-of-accounts.index'));
        $this->assertDatabaseHas('chart_of_accounts', ['name' => 'Test Chart Of Accounts']);
    }

    public function test_store_fails_validation_without_a_name(): void
    {
        $this->post(route('accounting.chart-of-accounts.store'), ['name' => ''])
            ->assertSessionHasErrors('name');

        $this->assertDatabaseCount('chart_of_accounts', 0);
    }

    public function test_show_renders_the_detail_page(): void
    {
        $record = ChartOfAccountModel::factory()->create(['name' => 'Contoh Chart Of Accounts']);

        $this->get(route('accounting.chart-of-accounts.show', $record->id))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Accounting/ChartOfAccount/Show')
                ->where('chartOfAccount.data.name', 'Contoh Chart Of Accounts')
            );
    }

    public function test_show_returns_404_when_the_record_does_not_exist(): void
    {
        $this->get(route('accounting.chart-of-accounts.show', 999999))->assertNotFound();
    }

    public function test_update_modifies_the_record(): void
    {
        $record = ChartOfAccountModel::factory()->create(['name' => 'Old Name']);

        $response = $this->put(route('accounting.chart-of-accounts.update', $record->id), [
            'name' => 'New Name',
        ]);

        $response->assertRedirect(route('accounting.chart-of-accounts.show', $record->id));
        $this->assertDatabaseHas('chart_of_accounts', ['id' => $record->id, 'name' => 'New Name']);
    }

    public function test_update_returns_404_when_the_record_does_not_exist(): void
    {
        $this->put(route('accounting.chart-of-accounts.update', 999999), ['name' => 'X'])
            ->assertNotFound();
    }

    public function test_destroy_soft_deletes_the_record(): void
    {
        $record = ChartOfAccountModel::factory()->create();

        $response = $this->delete(route('accounting.chart-of-accounts.destroy', $record->id));

        $response->assertRedirect(route('accounting.chart-of-accounts.index'));
        $this->assertSoftDeleted('chart_of_accounts', ['id' => $record->id]);
    }

    public function test_destroy_returns_404_when_the_record_does_not_exist(): void
    {
        $this->delete(route('accounting.chart-of-accounts.destroy', 999999))->assertNotFound();
    }
}
