<?php

declare(strict_types=1);

namespace Tests\Feature\Ddd;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\Concerns\InteractsWithUsers;
use Tests\TestCase;

final class AccessControlTest extends TestCase
{
    use InteractsWithUsers, RefreshDatabase;

    private string $resource;

    protected function setUp(): void
    {
        parent::setUp();

        $modules = array_values(config('ddd-modules.modules', []));

        if ($modules === []) {
            $this->markTestSkipped('Belum ada module yang dideklarasikan.');
        }

        $meta = array_values($modules[0])[0];
        $this->resource = "{$meta['module_slug']}.{$meta['slug']}";
    }

    public function test_admin_may_do_everything(): void
    {
        $this->actingAsUser(['*']);

        $this->get(route("{$this->resource}.index"))->assertOk();
        $this->post(route("{$this->resource}.store"), ['name' => 'X'])->assertRedirect();
    }

    public function test_view_permission_does_not_allow_writing(): void
    {
        $this->actingAsUser(["{$this->resource}.view"]);

        $this->get(route("{$this->resource}.index"))->assertOk();
        $this->get(route("{$this->resource}.create"))->assertForbidden();
        $this->post(route("{$this->resource}.store"), ['name' => 'X'])->assertForbidden();
    }

    public function test_a_role_grants_its_permissions(): void
    {
        $this->artisan('app:sync-permissions')->assertSuccessful();
        $this->assertTrue(Permission::query()->where('name', "{$this->resource}.create")->exists());

        $role = Role::findOrCreate('staf', 'web');
        $role->givePermissionTo("{$this->resource}.create");

        $user = $this->actingAsUser([]);
        $user->assignRole($role);

        $this->post(route("{$this->resource}.store"), ['name' => 'X'])->assertRedirect();
        $this->get(route("{$this->resource}.index"))->assertForbidden();
    }
}
