# Required .env Additions — Inertia + Sanctum Session Auth

```dotenv
# App
APP_URL=http://localhost:8000

# Session (stateful for Sanctum)
SESSION_DRIVER=database        # or 'file' in dev
SESSION_LIFETIME=120
SESSION_SECURE_COOKIE=false    # true in production (HTTPS)
SESSION_SAME_SITE=lax

# Sanctum stateful domains (comma-separated, no https://)
SANCTUM_STATEFUL_DOMAINS=localhost,127.0.0.1,localhost:3000

# Google OAuth (Sign In With Google)
GOOGLE_CLIENT_ID=your_client_id.apps.googleusercontent.com
VITE_GOOGLE_CLIENT_ID="${GOOGLE_CLIENT_ID}"

# reCAPTCHA v3
RECAPTCHA_SITE_KEY=your_site_key
RECAPTCHA_SECRET_KEY=your_secret_key
RECAPTCHA_MIN_SCORE=0.5
VITE_RECAPTCHA_SITE_KEY="${RECAPTCHA_SITE_KEY}"
```

## config/services.php
```php
'google'    => ['client_id'  => env('GOOGLE_CLIENT_ID')],
'recaptcha' => [
    'secret_key' => env('RECAPTCHA_SECRET_KEY'),
    'min_score'  => env('RECAPTCHA_MIN_SCORE', 0.5),
],
```

## config/auth.php — no changes needed
Sanctum uses the default 'web' guard with session driver.

## bootstrap/app.php (Laravel 11)
```php
->withMiddleware(function (Middleware $mw) {
    // Inertia middleware (share props to all Vue pages)
    $mw->web(append: [\App\Http\Middleware\HandleInertiaRequests::class]);

    // Guest alias
    $mw->alias(['guest' => \App\Http\Middleware\RedirectIfAuthenticated::class]);
})
```

## Migration — add google columns to users
```bash
php artisan make:migration add_google_fields_to_users_table
```
```php
$table->string('google_sub')->nullable()->unique()->after('email');
$table->string('avatar')->nullable()->after('google_sub');
```

## Install commands
```bash
# PHP packages
composer require laravel/sanctum maatwebsite/excel \
                 barryvdh/laravel-dompdf inertiajs/inertia-laravel

# Publish Sanctum config
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"

# Publish Inertia middleware
php artisan vendor:publish --provider="Inertia\ServiceProvider"

# Run migrations
php artisan migrate

# JS packages
npm install @inertiajs/vue3
npm run build
```

## Register ServiceProviders in bootstrap/providers.php
```php
App\Providers\FinanceServiceProvider::class,
App\Providers\HRMServiceProvider::class,
App\Providers\InventoryServiceProvider::class,
App\Providers\SalesServiceProvider::class,
App\Providers\ProcurementServiceProvider::class,
App\Providers\AssetServiceProvider::class,
App\Providers\CRMServiceProvider::class,
App\Providers\ProjectServiceProvider::class,
App\Providers\AccountingServiceProvider::class,
```
