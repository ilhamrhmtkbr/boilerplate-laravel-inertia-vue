<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Infrastructure\Auth\AuthUser;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class MakeAdminCommand extends Command
{
    protected $signature = 'app:make-admin
        {email : Email admin}
        {--name=Administrator : Nama, bila user baru}
        {--password= : Password user baru; bila kosong akan ditanyakan}';

    protected $description = 'Buat user baru (atau promosikan user lama) dengan akses penuh';

    public function handle(): int
    {
        $email = mb_strtolower((string) $this->argument('email'));

        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('Email tidak valid.');

            return self::FAILURE;
        }

        $user = AuthUser::query()->whereRaw('LOWER(email) = ?', [$email])->first();

        if ($user === null) {
            $password = (string) ($this->option('password') ?: $this->secret('Password (minimal 8 karakter)'));

            if (mb_strlen($password) < 8) {
                $this->error('Password minimal 8 karakter.');

                return self::FAILURE;
            }

            $user = AuthUser::query()->forceCreate([
                'name' => (string) $this->option('name'),
                'email' => $email,
                'password' => Hash::make($password),
                'email_verified_at' => now(),
            ]);
        }

        $this->call('app:sync-permissions');
        $user->assignRole(Role::findOrCreate('admin', 'web'));

        $this->info("{$email} sekarang memiliki role admin.");

        return self::SUCCESS;
    }
}
