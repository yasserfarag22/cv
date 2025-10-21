<?php

use App\Http\Controllers\Auth\GoogleAuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ResumeController;
use App\Http\Controllers\ResumeSectionController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\TemplateController;
use App\Http\Controllers\ExportController;
use Illuminate\Support\Facades\Route;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use Livewire\Livewire;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::group([
    'prefix' => LaravelLocalization::setLocale(),
    'middleware' => ['localeSessionRedirect', 'localizationRedirect', 'localeViewPath']
], function() {
    Livewire::setUpdateRoute(function ($handle) {
        return Route::post('/livewire/update', $handle);
    });
    // Home Page
    Route::get('/', function () {
        return view('welcome');
    })->name('home');

    // Google OAuth Routes
    Route::prefix('auth/google')->name('auth.google.')->group(function () {
        Route::get('/', [GoogleAuthController::class, 'redirect'])->name('redirect');
        Route::get('/callback', [GoogleAuthController::class, 'callback'])->name('callback');
    });

    // Public Templates
    Route::get('/templates', [TemplateController::class, 'index'])->name('templates.index');
    Route::get('/templates/{template}', [TemplateController::class, 'show'])->name('templates.show');
    Route::get('/templates/{template}/preview', [TemplateController::class, 'preview'])->name('templates.preview');

    // Subscription Plans (Public)
    Route::get('/pricing', [SubscriptionController::class, 'plans'])->name('subscription.plans');

    // Public Resume View (by slug)
    Route::get('/r/{slug}', function ($slug) {
        $resume = \App\Models\Resume::where('slug', $slug)
            ->where('is_public', true)
            ->firstOrFail();

        $resume->incrementViews();

        return view('resumes.public', compact('resume'));
    })->name('resume.public');

    // Protected Routes (Requires Authentication)
    Route::middleware(['auth', 'verified'])->group(function () {

        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/dashboard/resumes', [DashboardController::class, 'myResumes'])->name('dashboard.resumes');
        Route::get('/dashboard/settings', [DashboardController::class, 'settings'])->name('dashboard.settings');
        Route::put('/dashboard/settings', [DashboardController::class, 'updateSettings'])->name('dashboard.settings.update');

        // Resumes Routes (Manual order to avoid conflicts)
        // Create routes FIRST (before {resume} parameter routes)
        Route::get('/resumes/create', [ResumeController::class, 'create'])
            ->name('resumes.create')
            ->middleware('check.resume.limit');

        Route::post('/resumes', [ResumeController::class, 'store'])
            ->name('resumes.store')
            ->middleware('check.resume.limit');

        // List
        Route::get('/resumes', [ResumeController::class, 'index'])->name('resumes.index');

        // Resume specific routes (with {resume} parameter)
        Route::get('/resumes/{resume}', [ResumeController::class, 'show'])->name('resumes.show');
        Route::get('/resumes/{resume}/edit', [ResumeController::class, 'edit'])->name('resumes.edit');
        Route::put('/resumes/{resume}', [ResumeController::class, 'update'])->name('resumes.update');
        Route::delete('/resumes/{resume}', [ResumeController::class, 'destroy'])->name('resumes.destroy');

        // Resume Actions
        Route::get('/resumes/{resume}/preview', [ResumeController::class, 'preview'])->name('resumes.preview');
        Route::get('/resumes/{resume}/data', [ResumeController::class, 'downloadData'])->name('resumes.download-data');
        Route::post('/resumes/{resume}/duplicate', [ResumeController::class, 'duplicate'])
            ->name('resumes.duplicate')
            ->middleware('check.resume.limit');
        Route::patch('/resumes/{resume}/toggle-public', [ResumeController::class, 'togglePublic'])
            ->name('resumes.toggle-public');
        Route::patch('/resumes/{resume}/change-template', [ResumeController::class, 'changeTemplate'])
            ->name('resumes.change-template');

        // Resume Sections
        Route::prefix('resumes/{resume}/sections')->name('sections.')->group(function () {
            Route::post('/', [ResumeSectionController::class, 'store'])->name('store');
            Route::put('/{section}', [ResumeSectionController::class, 'update'])->name('update');
            Route::delete('/{section}', [ResumeSectionController::class, 'destroy'])->name('destroy');
            Route::post('/reorder', [ResumeSectionController::class, 'reorder'])->name('reorder');
            Route::patch('/{section}/toggle-visibility', [ResumeSectionController::class, 'toggleVisibility'])
                ->name('toggle-visibility');
            Route::post('/{section}/move-up', [ResumeSectionController::class, 'moveUp'])
                ->name('move-up');
            Route::post('/{section}/move-down', [ResumeSectionController::class, 'moveDown'])
                ->name('move-down');
        });

        // Export Routes
        Route::prefix('export')->name('export.')->group(function () {
            Route::get('/resumes/{resume}/pdf', [ExportController::class, 'exportPdf'])->name('pdf');
            Route::get('/resumes/{resume}/word', [ExportController::class, 'exportWord'])->name('word');
            Route::get('/resumes/{resume}/image', [ExportController::class, 'exportImage'])->name('image');
            Route::get('/resumes/{resume}/html', [ExportController::class, 'exportHtml'])->name('html');
            Route::get('/resumes/{resume}/print', [ExportController::class, 'print'])->name('print');
            Route::post('/resumes/{resume}/email', [ExportController::class, 'email'])->name('email');
            Route::get('/resumes/all', [ExportController::class, 'downloadAll'])->name('all');
        });

        // Templates (Protected Routes)
        Route::post('/templates/{template}/apply', [TemplateController::class, 'apply'])
            ->name('templates.apply');

        // Subscriptions
        Route::prefix('subscription')->name('subscription.')->group(function () {
            Route::get('/current', [SubscriptionController::class, 'current'])->name('current');
            Route::get('/checkout/{plan}', [SubscriptionController::class, 'checkout'])->name('checkout');
            Route::post('/subscribe/{plan}', [SubscriptionController::class, 'subscribe'])->name('subscribe');
            Route::get('/success', [SubscriptionController::class, 'success'])->name('success');
            Route::post('/cancel', [SubscriptionController::class, 'cancel'])->name('cancel');
            Route::post('/resume', [SubscriptionController::class, 'resume'])->name('resume');
            Route::post('/swap/{plan}', [SubscriptionController::class, 'swap'])->name('swap');
            Route::post('/apply-coupon', [SubscriptionController::class, 'applyCoupon'])->name('apply-coupon');
            Route::get('/payments/{payment}/invoice', [SubscriptionController::class, 'downloadInvoice'])
                ->name('download-invoice');
        });
    });

    // Webhook (Outside Auth)
    Route::post('/webhooks/subscription', [SubscriptionController::class, 'webhook'])
        ->name('subscription.webhook');

    // Auth Routes
    require __DIR__ . '/auth.php';
});
