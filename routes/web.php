<?php

declare(strict_types=1);

use App\Presentation\Http\Controllers\Blade\Auth\AuthController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes — Blade + Laravel Session Auth (web guard)
|--------------------------------------------------------------------------
|
| Auth strategy: Laravel Session (web guard, standard).
|   - No Sanctum, no tokens — pure session cookies.
|   - CSRF handled automatically via @csrf in Blade forms.
|   - Google One Tap: ID token validated server-side → Auth::login().
|   - reCAPTCHA v3: validated in AuthController before Auth::attempt().
|
| bootstrap/app.php (Laravel 11):
|   ->withMiddleware(function (Middleware $mw) {
|       $mw->alias(['guest' => \App\Http\Middleware\RedirectIfAuthenticated::class]);
|   })
|--------------------------------------------------------------------------
*/

// ── Guest-only pages ──────────────────────────────────────────────────────
Route::middleware(['guest'])->group(function () {
    Route::get('/login',                  [AuthController::class, 'loginPage'])->name('login');
    Route::get('/register',               [AuthController::class, 'registerPage'])->name('auth.register');
    Route::get('/forgot-password',        [AuthController::class, 'forgotPasswordPage'])->name('auth.forgot-password');
    Route::get('/reset-password/{token}', [AuthController::class, 'resetPasswordPage'])->name('auth.reset-password');
});

// ── Auth actions (public POST) ────────────────────────────────────────────
Route::prefix('auth')->name('auth.')->group(function () {
    Route::post('/login',          [AuthController::class, 'login'])->name('login');
    Route::post('/login/google',   [AuthController::class, 'loginWithGoogle'])->name('login.google');
    Route::post('/register',       [AuthController::class, 'register'])->name('register');
    Route::post('/forgot-password',[AuthController::class, 'sendResetLink'])->name('forgot-password');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('reset-password');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout')
        ->middleware('auth');
});

// ── Protected pages (auth middleware) ─────────────────────────────────────
Route::middleware(['auth'])->group(function () {

    Route::get('/', fn () => view('dashboard'))->name('dashboard');

    require __DIR__ . '/web/finance.php';
    require __DIR__ . '/web/hrm.php';
    require __DIR__ . '/web/inventory.php';
    require __DIR__ . '/web/sales.php';
    require __DIR__ . '/web/procurement.php';
    require __DIR__ . '/web/asset.php';
    require __DIR__ . '/web/crm.php';
    require __DIR__ . '/web/project.php';
    require __DIR__ . '/web/accounting.php';

});
