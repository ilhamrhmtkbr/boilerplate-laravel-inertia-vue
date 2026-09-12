<?php

declare(strict_types=1);

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

/** Accounting Module — DI Bindings */
class AccountingServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(
            \App\Domain\Accounting\Repositories\ChartOfAccountRepositoryInterface::class,
            \App\Infrastructure\Accounting\Persistence\Eloquent\ChartOfAccountRepository::class,
        );

        $this->app->bind(
            \App\Application\Accounting\ChartOfAccount\Queries\Contracts\ChartOfAccountQueryRepositoryInterface::class,
            \App\Infrastructure\Accounting\Persistence\Eloquent\ChartOfAccountQueryRepository::class,
        );

    }

    public function boot(): void {}
}
