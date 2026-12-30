<?php

declare(strict_types=1);

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

/** Mendaftarkan izin <module>.<resource>.<aksi> untuk semua entity. Aman diulang. */
class SyncPermissionsCommand extends Command
{
    private const ACTIONS = ['view', 'create', 'update', 'delete', 'export'];

    protected $signature = 'app:sync-permissions';

    protected $description = 'Daftarkan izin Spatie untuk semua module/entity';

    public function handle(PermissionRegistrar $registrar): int
    {
        $total = 0;

        foreach (config('ddd-modules.modules', []) as $entities) {
            foreach ($entities as $meta) {
                foreach (self::ACTIONS as $action) {
                    Permission::query()->firstOrCreate([
                        'name' => "{$meta['module_slug']}.{$meta['slug']}.{$action}",
                        'guard_name' => 'web',
                    ]);
                    $total++;
                }
            }
        }

        $registrar->forgetCachedPermissions();

        $this->info("{$total} izin siap dipakai.");

        return self::SUCCESS;
    }
}
