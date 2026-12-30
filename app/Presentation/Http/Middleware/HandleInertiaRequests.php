<?php

declare(strict_types=1);

namespace App\Presentation\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

/** Data yang tersedia di semua halaman Vue lewat usePage().props. */
final class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'app';

    /** @return array<string, mixed> */
    public function share(Request $request): array
    {
        $user = $request->user();

        return [
            ...parent::share($request),
            'app' => ['name' => config('app.name')],
            // Dipakai untuk menyembunyikan tombol. Penjagaan sebenarnya tetap di server.
            'auth' => fn () => [
                'user' => $user?->only('id', 'name', 'email', 'avatar'),
                'roles' => $user?->getRoleNames() ?? [],
                'permissions' => $user?->getAllPermissions()->pluck('name') ?? [],
            ],
            'flash' => [
                'success' => fn () => $request->session()->get('success'),
                'error' => fn () => $request->session()->get('error'),
            ],
            'status' => fn () => $request->session()->get('status'),
        ];
    }
}
