<?php

use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\CaseStudyController as AdminCaseStudyController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\CropController as AdminCropController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DealerController as AdminDealerController;
use App\Http\Controllers\Admin\DisplaySettingController as AdminDisplaySettingController;
use App\Http\Controllers\Admin\HeroSlideController as AdminHeroSlideController;
use App\Http\Controllers\Admin\InquiryController as AdminInquiryController;
use App\Http\Controllers\Admin\MediaAssetController as AdminMediaAssetController;
use App\Http\Controllers\Admin\PostController as AdminPostController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\ProfileController as AdminProfileController;
use App\Http\Controllers\Admin\RoleController as AdminRoleController;
use App\Http\Controllers\Admin\SiteConfigController as AdminSiteConfigController;
use App\Http\Controllers\Admin\SitePageController as AdminSitePageController;
use App\Http\Controllers\Admin\SocialLinkController as AdminSocialLinkController;
use App\Http\Controllers\Admin\SponsorController as AdminSponsorController;
use App\Http\Controllers\Admin\ThemeController as AdminThemeController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\TwoFactorChallengeController;
use App\Http\Controllers\PublicSite\CaseStudyController;
use App\Http\Controllers\PublicSite\ContactController;
use App\Http\Controllers\PublicSite\DealerController;
use App\Http\Controllers\PublicSite\HomeController;
use App\Http\Controllers\PublicSite\NewsController;
use App\Http\Controllers\PublicSite\PageController;
use App\Http\Controllers\PublicSite\ProductCatalogController;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function (Request $request): RedirectResponse {
    $sessionLocale = $request->hasSession() ? $request->session()->get('locale') : null;
    $locale = in_array($sessionLocale, ['km', 'en'], true) ? $sessionLocale : 'km';

    return redirect()->route('public.home', ['locale' => $locale]);
})->name('home');

// Locale switcher helper for Admin/Shared UI
Route::post('/locale/{locale}', function (Request $request, string $locale): RedirectResponse {
    if (in_array($locale, ['km', 'en'], true) && $request->hasSession()) {
        $request->session()->put('locale', $locale);
    }

    return back();
})->whereIn('locale', ['km', 'en'])->name('locale.switch');

// Authentication Routes
Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->middleware('throttle:login')->name('login.store');
    Route::get('/two-factor-challenge', [TwoFactorChallengeController::class, 'create'])->name('two-factor.login');
    Route::post('/two-factor-challenge', [TwoFactorChallengeController::class, 'store'])->middleware('throttle:login')->name('two-factor.login.store');
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->middleware('auth')->name('logout');

// Public Bilingual Routes
Route::prefix('{locale}')
    ->whereIn('locale', ['km', 'en'])
    ->middleware(['locale'])
    ->name('public.')
    ->group(function (): void {
        Route::get('/', [HomeController::class, 'index'])->name('home');
        Route::get('/about', [PageController::class, 'about'])->name('about');
        Route::get('/products', [ProductCatalogController::class, 'index'])->name('products.index');
        Route::get('/products/{slug}', [ProductCatalogController::class, 'show'])->name('products.show');
        Route::get('/news', [NewsController::class, 'index'])->name('news.index');
        Route::get('/news/{slug}', [NewsController::class, 'show'])->name('news.show');
        Route::get('/case-studies', [CaseStudyController::class, 'index'])->name('case_studies.index');
        Route::get('/case-studies/{slug}', [CaseStudyController::class, 'show'])->name('case_studies.show');
        Route::get('/dealers', [DealerController::class, 'index'])->name('dealers.index');
        Route::get('/contact', [ContactController::class, 'create'])->name('contact.create');
        Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:inquiries')->name('contact.store');
        Route::get('/privacy', [PageController::class, 'privacy'])->name('privacy');
        Route::get('/terms', [PageController::class, 'terms'])->name('terms');
    });

// Protected Admin CMS Routes
Route::prefix('admin')
    ->middleware(['auth', 'active', 'locale'])
    ->name('admin.')
    ->group(function (): void {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // Form-page resources
        foreach ([
            'products' => AdminProductController::class,
            'posts' => AdminPostController::class,
            'case-studies' => AdminCaseStudyController::class,
            'pages' => AdminSitePageController::class,
            'slides' => AdminHeroSlideController::class,
        ] as $prefix => $controller) {
            Route::get($prefix, [$controller, 'index'])->name($prefix.'.index');
            Route::get($prefix.'/create', [$controller, 'create'])->name($prefix.'.create');
            Route::post($prefix, [$controller, 'store'])->name($prefix.'.store');
            Route::get($prefix.'/{id}/edit', [$controller, 'edit'])->name($prefix.'.edit');
            Route::put($prefix.'/{id}', [$controller, 'update'])->name($prefix.'.update');
            Route::delete($prefix.'/{id}', [$controller, 'delete'])->name($prefix.'.delete');
            Route::post($prefix.'/{id}/restore', [$controller, 'restore'])->name($prefix.'.restore');
            Route::delete($prefix.'/{id}/destroy', [$controller, 'destroy'])->name($prefix.'.destroy');
            Route::post($prefix.'/bulk-delete', [$controller, 'bulkDelete'])->name($prefix.'.bulk-delete');
            Route::post($prefix.'/bulk-destroy', [$controller, 'bulkDestroy'])->name($prefix.'.bulk-destroy');
            Route::post($prefix.'/reorder', [$controller, 'reorder'])->name($prefix.'.reorder');
        }

        // Inline / modal-drawer resources
        foreach ([
            'categories' => AdminCategoryController::class,
            'crops' => AdminCropController::class,
            'dealers' => AdminDealerController::class,
            'sponsors' => AdminSponsorController::class,
            'social-links' => AdminSocialLinkController::class,
            'inquiries' => AdminInquiryController::class,
            'media' => AdminMediaAssetController::class,
            'users' => AdminUserController::class,
            'roles' => AdminRoleController::class,
        ] as $prefix => $controller) {
            Route::get($prefix, [$controller, 'index'])->name($prefix.'.index');
            Route::post($prefix, [$controller, 'store'])->name($prefix.'.store');
            Route::put($prefix.'/{id}', [$controller, 'update'])->name($prefix.'.update');
            Route::delete($prefix.'/{id}', [$controller, 'delete'])->name($prefix.'.delete');
            Route::post($prefix.'/{id}/restore', [$controller, 'restore'])->name($prefix.'.restore');
            Route::delete($prefix.'/{id}/destroy', [$controller, 'destroy'])->name($prefix.'.destroy');
            Route::post($prefix.'/bulk-delete', [$controller, 'bulkDelete'])->name($prefix.'.bulk-delete');
            Route::post($prefix.'/bulk-destroy', [$controller, 'bulkDestroy'])->name($prefix.'.bulk-destroy');
            Route::post($prefix.'/reorder', [$controller, 'reorder'])->name($prefix.'.reorder');
        }

        // Activity Logs
        Route::get('activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index');
        Route::delete('activity-logs/{id}', [ActivityLogController::class, 'delete'])->name('activity-logs.delete');
        Route::post('activity-logs/{id}/restore', [ActivityLogController::class, 'restore'])->name('activity-logs.restore');
        Route::delete('activity-logs/{id}/destroy', [ActivityLogController::class, 'destroy'])->name('activity-logs.destroy');
        Route::post('activity-logs/bulk-delete', [ActivityLogController::class, 'bulkDelete'])->name('activity-logs.bulk-delete');
        Route::post('activity-logs/bulk-destroy', [ActivityLogController::class, 'bulkDestroy'])->name('activity-logs.bulk-destroy');

        // Global Website Theme & Colors
        Route::get('theme', [AdminThemeController::class, 'index'])->name('theme.index');
        Route::put('theme', [AdminThemeController::class, 'update'])->name('theme.update');
        Route::post('theme/reset', [AdminThemeController::class, 'reset'])->name('theme.reset');

        // Self Profile, Change Password & 2FA
        Route::get('profile', [AdminProfileController::class, 'show'])->name('profile.show');
        Route::put('profile', [AdminProfileController::class, 'updateProfile'])->name('profile.update');
        Route::put('profile/password', [AdminProfileController::class, 'updatePassword'])->name('profile.password');
        Route::post('profile/two-factor/enable', [AdminProfileController::class, 'enableTwoFactor'])->name('profile.two-factor.enable');
        Route::post('profile/two-factor/confirm', [AdminProfileController::class, 'confirmTwoFactor'])->name('profile.two-factor.confirm');
        Route::post('profile/two-factor/recovery-codes', [AdminProfileController::class, 'regenerateRecoveryCodes'])->name('profile.two-factor.recovery-codes');
        Route::delete('profile/two-factor', [AdminProfileController::class, 'disableTwoFactor'])->name('profile.two-factor.disable');

        // Super Admin reset user 2FA
        Route::post('users/{id}/reset-two-factor', [AdminUserController::class, 'resetTwoFactor'])->name('users.reset-two-factor');

        // Super Admin Display & Slideshow Controls
        Route::get('display-settings', [AdminDisplaySettingController::class, 'index'])->name('display-settings.index');
        Route::put('display-settings', [AdminDisplaySettingController::class, 'update'])->name('display-settings.update');
        Route::post('display-settings/reset', [AdminDisplaySettingController::class, 'reset'])->name('display-settings.reset');

        // Site Config (Header, Menu, Footer, Page Info, SEO Meta)
        Route::get('site-config', [AdminSiteConfigController::class, 'index'])->name('site-config.index');
        Route::put('site-config', [AdminSiteConfigController::class, 'update'])->name('site-config.update');
        Route::post('site-config/reset', [AdminSiteConfigController::class, 'reset'])->name('site-config.reset');
    });
