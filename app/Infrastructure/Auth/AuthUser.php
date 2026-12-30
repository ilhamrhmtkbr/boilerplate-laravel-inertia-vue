<?php

declare(strict_types=1);

namespace App\Infrastructure\Auth;

use App\Models\User;
use Spatie\Permission\Traits\HasRoles;

/**
 * User yang dipakai guard "web". Mewarisi App\Models\User milik Anda (file itu
 * tidak diubah generator), menambahkan role/izin Spatie.
 */
class AuthUser extends User
{
    use HasRoles;

    /** Role dan izin Spatie disimpan dengan guard 'web' (bawaan Spatie). */
    protected $guard_name = 'web';

    public function getTable(): string
    {
        return $this->table ?? (new User)->getTable();
    }

    /** Foreign key dan relasi polymorphic tetap sama seperti App\Models\User. */
    public function getForeignKey(): string
    {
        return (new User)->getForeignKey();
    }

    public function getMorphClass(): string
    {
        return (new User)->getMorphClass();
    }

    public function getHidden(): array
    {
        return array_values(array_unique([...parent::getHidden(), 'password', 'remember_token', 'google_sub']));
    }
}
