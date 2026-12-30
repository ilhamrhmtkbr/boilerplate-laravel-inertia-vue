<?php

declare(strict_types=1);

namespace Tests\Concerns;

use App\Infrastructure\Auth\AuthUser;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

trait InteractsWithUsers
{
    /** Dipanggil otomatis oleh Laravel saat TestCase disiapkan. */
    protected function setUpInteractsWithUsers(): void
    {
        $this->withoutVite(); // test tidak butuh hasil npm run build

        // Hasil test tidak bergantung pada isi .env.
        config()->set('ddd.recaptcha.enabled', false);
        config()->set('ddd.google.client_id', null);
        config()->set('ddd.google.auto_register', false);
    }

    /**
     * @param  list<string>  $permissions  '*' = role admin
     * @param  array<string, mixed>  $attributes
     */
    protected function createUser(array $permissions = [], array $attributes = []): AuthUser
    {
        $user = AuthUser::query()->forceCreate([
            'name' => 'Tester',
            'email' => Str::lower(Str::random(12)).'@example.test',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
            ...$attributes,
        ]);

        foreach ($permissions as $permission) {
            $permission === '*'
                ? $user->assignRole(Role::findOrCreate('admin', 'web'))
                : $user->givePermissionTo(Permission::findOrCreate($permission, 'web'));
        }

        return $user;
    }

    /**
     * Request selanjutnya dikirim sebagai user baru dengan permission tersebut.
     *
     * @param  list<string>  $permissions
     */
    protected function actingAsUser(array $permissions = ['*']): AuthUser
    {
        $user = $this->createUser($permissions);
        $this->actingAs($user);

        return $user;
    }
}
