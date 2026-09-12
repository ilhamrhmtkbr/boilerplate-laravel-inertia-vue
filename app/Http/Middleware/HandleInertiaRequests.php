<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

/**
 * HandleInertiaRequests
 *
 * Shares global props to every Vue page via usePage().props:
 *   auth.user  — current authenticated user (or null)
 *   flash      — session flash messages
 *   app        — app name + version
 */
class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'app';

    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    public function share(Request $request): array
    {
        return array_merge(parent::share($request), [
            'auth'  => ['user' => $request->user()],
            'flash' => [
                'success' => fn () => $request->session()->get('success'),
                'error'   => fn () => $request->session()->get('error'),
                'warning' => fn () => $request->session()->get('warning'),
            ],
            'app'   => [
                'name'    => config('app.name', 'ERP'),
                'version' => config('app.version', '1.0.0'),
            ],
        ]);
    }
}
