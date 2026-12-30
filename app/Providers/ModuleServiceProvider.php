<?php

declare(strict_types=1);

namespace App\Providers;

use App\Infrastructure\Auth\AuthUser;
use App\Presentation\Http\Middleware\HandleInertiaRequests;
use App\Presentation\Http\Support\WebExceptionRenderer;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

/**
 * Menyambungkan seluruh module ke Laravel berdasarkan config/ddd-modules.php,
 * yang diturunkan generator dari deklarasi MODULES.
 *
 * Tidak ada nama module/entity di file ini: binding repository, policy, route
 * dan provider module semuanya mengikuti registry tersebut.
 */
final class ModuleServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Guard "web" bawaan Laravel, hanya model-nya yang ditambah role Spatie.
        config(['auth.providers.users.model' => AuthUser::class]);

        // Halaman Vue ada di resources/js/Pages (bawaan Inertia: huruf kecil).
        config(['inertia.pages.paths' => [resource_path('js/Pages')]]);

        foreach ($this->entities() as [$module, $entity]) {
            $domain = "App\\Domain\\{$module}\\{$entity}";
            $application = "App\\Application\\{$module}\\{$entity}";
            $persistence = "App\\Infrastructure\\{$module}\\{$entity}\\Persistence";

            // bindIf: binding yang sudah Anda daftarkan sendiri tidak ditimpa.
            $this->app->bindIf(
                "{$domain}\\Repositories\\{$entity}RepositoryInterface",
                "{$persistence}\\Eloquent{$entity}Repository",
            );
            $this->app->bindIf(
                "{$application}\\Contracts\\{$entity}QueryRepositoryInterface",
                "{$persistence}\\{$entity}QueryRepository",
            );
        }

        // Provider milik tiap module (opsional), untuk binding khusus Anda.
        foreach (array_keys(config('ddd-modules.modules', [])) as $module) {
            $provider = "App\\Providers\\Modules\\{$module}ServiceProvider";

            if (class_exists($provider)) {
                $this->app->register($provider);
            }
        }
    }

    public function boot(): void
    {
        RateLimiter::for('ddd-login', function (Request $request): array {
            $email = $request->input('email'); // belum divalidasi, bisa berupa array
            $tooMany = fn () => back()->withErrors(['email' => __('Too many attempts. Please try again in a minute.')]);

            $limits = [Limit::perMinute(30)->by('ddd-login-ip|'.$request->ip())->response($tooMany)];

            // Login Google tidak mengirim email: hanya batas per IP (kantor satu NAT).
            if (is_string($email)) {
                $limits[] = Limit::perMinute(5)
                    ->by('ddd-login|'.$request->path().'|'.mb_strtolower($email).'|'.$request->ip())
                    ->response($tooMany);
            }

            return $limits;
        });

        foreach ($this->entities() as [$module, $entity]) {
            Gate::policy(
                "App\\Infrastructure\\{$module}\\{$entity}\\Models\\{$entity}Model",
                "App\\Presentation\\Policies\\{$module}\\{$entity}Policy",
            );
        }

        // Role 'admin' boleh semuanya, termasuk module yang ditambahkan nanti.
        Gate::before(fn ($user): ?bool => $user instanceof AuthUser && $user->hasRole('admin', 'web') ? true : null);

        WebExceptionRenderer::register($this->app);

        if (! $this->app->routesAreCached()) {
            $this->mapRoutes();
        }
    }

    private function mapRoutes(): void
    {
        Route::middleware(['web', HandleInertiaRequests::class])->group(function (): void {
            require base_path('routes/ddd/auth.php');

            Route::middleware('auth')->group(function (): void {
                foreach ($this->entities() as [, , $meta]) {
                    Route::prefix($meta['module_slug'])
                        ->name($meta['module_slug'].'.')
                        ->group(fn () => $this->loadEntityRoutes($meta['module_slug'], $meta['slug']));
                }
            });
        });
    }

    /** routes/modules/<module>/<resource>.php plus <resource>.<fitur>.php. */
    private function loadEntityRoutes(string $module, string $resource): void
    {
        $base = base_path("routes/modules/{$module}/{$resource}");
        $files = [$base.'.php'];

        foreach (config('ddd-modules.features', []) as $feature) {
            $files[] = "{$base}.{$feature}.php";
        }

        foreach ($files as $file) {
            if (is_file($file)) {
                require $file;
            }
        }
    }

    /** @return iterable<array{0: string, 1: string, 2: array{table: string, module_slug: string, slug: string}}> */
    private function entities(): iterable
    {
        foreach (config('ddd-modules.modules', []) as $module => $entities) {
            foreach ($entities as $entity => $meta) {
                yield [$module, $entity, $meta];
            }
        }
    }
}
