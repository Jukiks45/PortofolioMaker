<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\TemplateController;
use Illuminate\Support\Facades\Route;

/* --- Landing Page --- */

Route::get('/', [HomeController::class, 'index'])->name('home');

/* --- File publik dari storage/app/public ---
 * Di Wasmer Edge tidak ada symlink public/storage (volume tidak bisa di-hardlink),
 * jadi /storage/... dilayani langsung dari disk dengan proteksi path traversal.
 */
Route::get('/storage/{path}', function (string $path) {
    $root = realpath(storage_path('app/public'));
    $file = realpath(storage_path('app/public/'.$path));

    if ($root === false || $file === false) {
        abort(404);
    }

    if (! str_starts_with($file, $root.DIRECTORY_SEPARATOR) || ! is_file($file)) {
        abort(404);
    }

    return response()->file($file);
})->where('path', '.*')->name('storage.public');

/* --- Authentication --- */
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
});

Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:6,1');
Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

/* --- Portfolio Flow (Public/Guest) --- */
Route::get('/create-portfolio', [PortfolioController::class, 'create'])->name('guest.portfolio.create');
Route::post('/portfolio', [PortfolioController::class, 'store'])->middleware('throttle:20,1')->name('portfolio.store');
Route::get('/portfolio-template/{id}', [PortfolioController::class, 'showTemplate'])->whereNumber('id')->name('guest.portfolio.template');
Route::get('/portfolio-preview/{id}', [PortfolioController::class, 'preview'])->whereNumber('id')->name('guest.portfolio.preview');
Route::get('/portfolio-download/{id}', [PortfolioController::class, 'download'])->whereNumber('id')->name('guest.portfolio.download');
Route::get('/{id}/edit', [PortfolioController::class, 'edit'])->whereNumber('id')->name('guest.portfolio.edit');
Route::put('/{id}', [PortfolioController::class, 'update'])->whereNumber('id')->name('guest.portfolio.update');

/* --- Protected Routes (Auth Required) --- */
Route::middleware('auth')->group(function () {

    // Dashboard Core
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [DashboardController::class, 'profile'])->name('profile');
    Route::post('/profile', [DashboardController::class, 'updateProfile'])->name('profile.update');
    Route::get('/settings', [DashboardController::class, 'settings'])->name('settings');
    Route::post('/settings/password', [DashboardController::class, 'updatePassword'])->name('settings.password');
    Route::post('/settings/delete', [DashboardController::class, 'deleteAccount'])->name('settings.delete');
    Route::get('/portfolio-templates', [DashboardController::class, 'templatesIndex'])->name('portfolio.templates'); // RECOVERED

    // Portfolio Management
    Route::prefix('portfolio')->group(function () {
        Route::get('/', [DashboardController::class, 'portfolioIndex'])->name('portfolio.index');
        Route::get('/create', [PortfolioController::class, 'create'])->name('portfolio.create');
        Route::get('/{id}/edit', [PortfolioController::class, 'edit'])->name('portfolio.edit'); // RECOVERED
        Route::put('/{id}', [PortfolioController::class, 'update'])->name('portfolio.update');
        Route::delete('/{id}', [PortfolioController::class, 'destroy'])->name('portfolio.destroy');
        Route::get('/{id}/template', [PortfolioController::class, 'showTemplate'])->name('portfolio.template');
        Route::get('/{id}/preview', [PortfolioController::class, 'preview'])->name('portfolio.preview');
        Route::get('/{id}/download', [PortfolioController::class, 'download'])->name('portfolio.download.page');
        Route::get('/{id}/edit-partial', [PortfolioController::class, 'editPartial'])->name('portfolio.edit.partial');
    });
});

/* --- Admin Routes --- */
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/', [DashboardController::class, 'adminIndex'])->name('admin.index');
    Route::get('/templates', [DashboardController::class, 'adminTemplates'])->name('admin.templates');
    Route::post('/templates', [TemplateController::class, 'store'])->name('admin.templates.store');
    Route::get('/users', [DashboardController::class, 'adminUsers'])->name('admin.users'); // RECOVERED
    Route::get('/users/{id}', [DashboardController::class, 'getUserData'])->name('api.admin.user.data');
    Route::put('/users/{id}', [DashboardController::class, 'updateUser'])->name('admin.users.update');
    Route::delete('/users/{id}', [DashboardController::class, 'deleteUser'])->name('admin.users.delete');
    Route::put('/templates/{id}', [TemplateController::class, 'update']);
    Route::delete('/templates/{id}', [TemplateController::class, 'destroy'])->name('admin.templates.delete');
    Route::get('/portfolios', [DashboardController::class, 'adminPortfolios'])->name('admin.portfolios'); // RECOVERED
    Route::get('/portfolios/{id}', [DashboardController::class, 'getPortfolio'])->name('api.admin.portfolio.data');
    Route::delete('/portfolios/{id}', [DashboardController::class, 'deletePortfolio'])->name('admin.portfolios.delete');
});

// // Test Route
// Route::get('/test-template/{id}', [TemplateController::class, 'previewTemplate']);

// Public Portfolio Website dengan Slug
Route::get('/portfolio/{slug}', [PortfolioController::class, 'website'])
    ->name('portfolio.website');

// Render endpoint
Route::get('/portfolio/{id}/render', [PortfolioController::class, 'render'])
    ->name('portfolio.render');

// Download routes
Route::get('/portfolio/{id}/print', [PortfolioController::class, 'print'])
    ->whereNumber('id')
    ->name('portfolio.print');

Route::get('/portfolio/{id}/download-html', [PortfolioController::class, 'downloadHtml'])
    ->whereNumber('id')
    ->name('portfolio.download.html');

// Snap Token endpoint
Route::get('/portfolio/{id}/snap-token', [PortfolioController::class, 'getSnapToken'])
    ->whereNumber('id')
    ->middleware('throttle:10,1')
    ->name('portfolio.snap-token');

// Verifikasi pembayaran ke Midtrans (bukan lagi "mark paid" tanpa bukti)
Route::post('/portfolio/{id}/verify-payment', [PortfolioController::class, 'verifyPayment'])
    ->whereNumber('id')
    ->middleware('throttle:10,1')
    ->name('portfolio.verify-payment');

// Midtrans Callback (for payment notification)
Route::post('/midtrans/callback', [PortfolioController::class, 'midtransCallback'])
    ->name('midtrans.callback');
