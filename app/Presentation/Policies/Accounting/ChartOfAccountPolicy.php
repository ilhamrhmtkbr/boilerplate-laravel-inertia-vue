<?php

declare(strict_types=1);

namespace App\Presentation\Policies\Accounting;

use App\Infrastructure\Auth\AuthUser;
use Illuminate\Database\Eloquent\Model;

/**
 * Siapa boleh melakukan apa pada Chart Of Account (izin Spatie). Role 'admin' selalu boleh.
 * Aturan per data (mis. hanya cabang atau pemilik yang sama) ditambahkan di method
 * yang menerima $record.
 */
final class ChartOfAccountPolicy
{
    private const PERMISSION = 'accounting.chart-of-accounts';

    public function viewAny(AuthUser $user): bool
    {
        return $this->allows($user, 'view');
    }

    public function view(AuthUser $user, Model $record): bool
    {
        return $this->allows($user, 'view');
    }

    public function create(AuthUser $user): bool
    {
        return $this->allows($user, 'create');
    }

    public function update(AuthUser $user, Model $record): bool
    {
        return $this->allows($user, 'update');
    }

    public function delete(AuthUser $user, Model $record): bool
    {
        return $this->allows($user, 'delete');
    }

    public function export(AuthUser $user): bool
    {
        return $this->allows($user, 'export');
    }

    private function allows(AuthUser $user, string $action): bool
    {
        // checkPermissionTo: false (bukan error) bila izinnya belum didaftarkan.
        return $user->checkPermissionTo(self::PERMISSION.'.'.$action, 'web');
    }
}
