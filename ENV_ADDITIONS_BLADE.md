# Required .env Additions — Blade + Session Auth

```dotenv
# App
APP_URL=http://localhost:8000

# Session
SESSION_DRIVER=database        # atau 'file' untuk dev
SESSION_LIFETIME=120
SESSION_SECURE_COOKIE=false    # true di production (HTTPS)
SESSION_SAME_SITE=lax

# Google OAuth (Sign In With Google — One Tap)
GOOGLE_CLIENT_ID=your_client_id.apps.googleusercontent.com

# reCAPTCHA v3
RECAPTCHA_SITE_KEY=your_site_key
RECAPTCHA_SECRET_KEY=your_secret_key
RECAPTCHA_MIN_SCORE=0.5
```

## config/services.php
```php
'google'    => ['client_id'  => env('GOOGLE_CLIENT_ID')],
'recaptcha' => [
    'secret_key' => env('RECAPTCHA_SECRET_KEY'),
    'min_score'  => env('RECAPTCHA_MIN_SCORE', 0.5),
],
```

## bootstrap/app.php (Laravel 11)
```php
->withMiddleware(function (Middleware $mw) {
    // Guest alias untuk redirect user yang sudah login
    $mw->alias(['guest' => \App\Http\Middleware\RedirectIfAuthenticated::class]);
})
```

## Migration — tambahkan google columns ke users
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
composer require maatwebsite/excel barryvdh/laravel-dompdf

# Run migrations
php artisan migrate
```

## Register ServiceProviders di bootstrap/providers.php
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

## Perbedaan dari Inertia/Vue version
| Aspek               | Inertia + Vue                 | Blade (ini)                  |
|---------------------|-------------------------------|------------------------------|
| Frontend            | Vue 3 SPA                     | Blade templates              |
| Auth middleware     | auth:sanctum                  | auth (web guard)             |
| Controller base     | InertiaController             | Controller → view()          |
| Flash messages      | usePage().props.flash         | session('success')           |
| Form submission     | useForm() + router.post()     | HTML form + @csrf            |
| Charts              | vue-chartjs + Chart.js npm    | Chart.js CDN (auto lazy)     |
| Komponen UI         | Vue SFC (.vue)                | Blade components (<x-*>)     |
| npm dependencies    | @inertiajs/vue3 chart.js dll  | Tidak perlu npm              |
