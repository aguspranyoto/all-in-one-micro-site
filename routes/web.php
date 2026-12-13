<?php

use App\Http\Controllers\Dashboard\BillingController;
use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Dashboard\MediaUploadController;
use App\Http\Controllers\Dashboard\PageController;
use App\Http\Controllers\Dashboard\SubmissionManagementController;
use App\Http\Controllers\MarketingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicPageController;
use App\Http\Controllers\WebhookController;
use Illuminate\Support\Facades\Route;

// 1. Rute Pemasaran & Publik Platform
Route::get('/', [MarketingController::class, 'home'])->name('home');
Route::get('/pricing', [MarketingController::class, 'pricing'])->name('marketing.pricing');
Route::get('/templates', [MarketingController::class, 'templates'])->name('marketing.templates');
Route::get('/templates/preview/{type}/{theme}', [MarketingController::class, 'previewTemplate'])->name('marketing.templates.preview');
Route::get('/terms', [MarketingController::class, 'terms'])->name('marketing.terms');
Route::get('/privacy', [MarketingController::class, 'privacy'])->name('marketing.privacy');

// 2. Autentikasi (Breeze + Google OAuth)
require __DIR__.'/auth.php';

// 3. Dashboard Pengguna & Reseller (Privat, Non-Cache)
Route::middleware(['auth', 'not_suspended', 'litespeed.nocache'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::prefix('dashboard')->name('dashboard.')->group(function () {
        Route::get('/pages/check-slug', [PageController::class, 'checkSlug'])
            ->middleware('throttle:slug-check')
            ->name('pages.check-slug');

        Route::get('/pages/create', [PageController::class, 'create'])->name('pages.create');
        Route::post('/pages', [PageController::class, 'store'])->name('pages.store');
        Route::get('/pages/{page}/edit', [PageController::class, 'edit'])->name('pages.edit');
        Route::put('/pages/{page}', [PageController::class, 'update'])->name('pages.update');
        Route::patch('/pages/{page}/toggle', [PageController::class, 'toggleActive'])->name('pages.toggle');
        Route::delete('/pages/{page}', [PageController::class, 'destroy'])->name('pages.destroy');
        Route::get('/pages/{page}/analytics', [PageController::class, 'analytics'])->name('pages.analytics');

        Route::post('/media/upload', [MediaUploadController::class, 'store'])
            ->middleware('throttle:media-upload')
            ->name('media.upload');
        Route::delete('/media/{media}', [MediaUploadController::class, 'destroy'])->name('media.destroy');

        Route::get('/pages/{page}/submissions', [SubmissionManagementController::class, 'index'])->name('pages.submissions.index');
        Route::get('/pages/{page}/submissions/export', [SubmissionManagementController::class, 'exportCsv'])->name('pages.submissions.export');
        Route::patch('/submissions/{submission}/toggle', [SubmissionManagementController::class, 'toggleApproval'])->name('submissions.toggle');
        Route::delete('/submissions/{submission}', [SubmissionManagementController::class, 'destroy'])->name('submissions.destroy');

        Route::get('/billing', [BillingController::class, 'index'])->name('billing.index');
        Route::post('/billing/checkout', [BillingController::class, 'checkout'])->name('billing.checkout');
        Route::get('/billing/invoice/{transaction}', [BillingController::class, 'invoice'])->name('billing.invoice');
        Route::post('/billing/invoice/{transaction}/simulate-paid', [BillingController::class, 'simulateSandboxPaid'])->name('billing.simulate-paid');
        Route::post('/billing/redeem-credit', [BillingController::class, 'redeemResellerCredit'])->name('billing.redeem');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// 4. Panel Admin
require __DIR__.'/admin.php';

// 5. Webhook Payment Gateway (CSRF dikecualikan di bootstrap/app.php)
Route::post('/webhooks/payment/{provider}', [WebhookController::class, 'handle'])
    ->middleware('throttle:120,1')
    ->name('webhooks.payment');

// 6. Endpoint Utilitas Publik (LSCache-compatible CSRF & Analytics Beacon)
Route::get('/csrf-token', function () {
    return response()->json(['token' => csrf_token()])
        ->header('Cache-Control', 'no-store, private')
        ->header('X-LiteSpeed-Cache-Control', 'no-cache');
})->middleware('throttle:60,1')->name('public.csrf-token');

Route::post('/api/track/{slug}/view', [PublicPageController::class, 'trackView'])
    ->middleware('throttle:public-track')
    ->where('slug', '[a-z0-9]+(?:-[a-z0-9]+)*')
    ->name('public.track.view');

Route::post('/api/track/{slug}/wa-click', [PublicPageController::class, 'trackWaClick'])
    ->middleware('throttle:public-track')
    ->where('slug', '[a-z0-9]+(?:-[a-z0-9]+)*')
    ->name('public.track.wa');

// 7. Sub-Rute Publik Micro-Site
Route::get('/{slug}/vcard', [PublicPageController::class, 'vcard'])
    ->middleware('throttle:60,1')
    ->where('slug', '[a-z0-9]+(?:-[a-z0-9]+)*')
    ->name('public.vcard');

Route::get('/{slug}/cv', [PublicPageController::class, 'downloadCv'])
    ->middleware('throttle:30,1')
    ->where('slug', '[a-z0-9]+(?:-[a-z0-9]+)*')
    ->name('public.cv');

Route::post('/{slug}/submit', [PublicPageController::class, 'submit'])
    ->middleware('throttle:public-submit')
    ->where('slug', '[a-z0-9]+(?:-[a-z0-9]+)*')
    ->name('public.submit');

// 8. WILDCARD PUBLIK MICRO-SITE — WAJIB DI POSISI PALING BAWAH!
Route::get('/{slug}', [PublicPageController::class, 'show'])
    ->middleware('litespeed.public')
    ->where('slug', '[a-z0-9]+(?:-[a-z0-9]+)*')
    ->name('public.show');
