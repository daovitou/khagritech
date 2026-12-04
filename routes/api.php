<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\Manage\ManageActivityLogController;
use App\Http\Controllers\Api\V1\Manage\ManageCaseStudyController;
use App\Http\Controllers\Api\V1\Manage\ManageCategoryController;
use App\Http\Controllers\Api\V1\Manage\ManageCropController;
use App\Http\Controllers\Api\V1\Manage\ManageDealerController;
use App\Http\Controllers\Api\V1\Manage\ManageDisplaySettingController;
use App\Http\Controllers\Api\V1\Manage\ManageHeroSlideController;
use App\Http\Controllers\Api\V1\Manage\ManageInquiryController;
use App\Http\Controllers\Api\V1\Manage\ManageMediaAssetController;
use App\Http\Controllers\Api\V1\Manage\ManagePostController;
use App\Http\Controllers\Api\V1\Manage\ManageProductController;
use App\Http\Controllers\Api\V1\Manage\ManageRoleController;
use App\Http\Controllers\Api\V1\Manage\ManageSiteConfigController;
use App\Http\Controllers\Api\V1\Manage\ManageSitePageController;
use App\Http\Controllers\Api\V1\Manage\ManageSocialLinkController;
use App\Http\Controllers\Api\V1\Manage\ManageSponsorController;
use App\Http\Controllers\Api\V1\Manage\ManageThemeController;
use App\Http\Controllers\Api\V1\Manage\ManageUserController;
use App\Http\Controllers\Api\V1\PublicCatalogController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->middleware(['api.locale'])->group(function (): void {
    // Authentication (Sanctum)
    Route::prefix('auth')->group(function (): void {
        Route::post('login', [AuthController::class, 'login'])->middleware('throttle:login');
        Route::post('register', [AuthController::class, 'register'])->middleware('throttle:login');

        Route::middleware(['auth:sanctum', 'active'])->group(function (): void {
            Route::get('me', [AuthController::class, 'me']);
            Route::post('logout', [AuthController::class, 'logout']);
            Route::post('logout-all', [AuthController::class, 'logoutAll']);
        });
    });

    // Public Bilingual Read Endpoints
    Route::get('products', [PublicCatalogController::class, 'products']);
    Route::get('products/{identifier}', [PublicCatalogController::class, 'showProduct']);
    Route::get('categories', [PublicCatalogController::class, 'categories']);
    Route::get('categories/{identifier}', [PublicCatalogController::class, 'showCategory']);
    Route::get('crops', [PublicCatalogController::class, 'crops']);
    Route::get('crops/{identifier}', [PublicCatalogController::class, 'showCrop']);
    Route::get('posts', [PublicCatalogController::class, 'posts']);
    Route::get('posts/{identifier}', [PublicCatalogController::class, 'showPost']);
    Route::get('case-studies', [PublicCatalogController::class, 'caseStudies']);
    Route::get('case-studies/{identifier}', [PublicCatalogController::class, 'showCaseStudy']);
    Route::get('dealers', [PublicCatalogController::class, 'dealers']);
    Route::get('pages/{key}', [PublicCatalogController::class, 'showPage']);
    Route::get('slides', [PublicCatalogController::class, 'slides']);
    Route::get('sponsors', [PublicCatalogController::class, 'sponsors']);
    Route::get('social-links', [PublicCatalogController::class, 'socialLinks']);
    Route::get('display-settings', [PublicCatalogController::class, 'displaySettings']);
    Route::get('site-config', [PublicCatalogController::class, 'siteConfig']);
    Route::get('theme', [PublicCatalogController::class, 'theme']);
    Route::post('inquiries', [PublicCatalogController::class, 'storeInquiry'])->middleware('throttle:inquiries');

    // Protected Management Endpoints (auth:sanctum + RBAC + token ability)
    Route::prefix('manage')->middleware(['auth:sanctum', 'active'])->group(function (): void {
        $resources = [
            'products' => ManageProductController::class,
            'categories' => ManageCategoryController::class,
            'crops' => ManageCropController::class,
            'posts' => ManagePostController::class,
            'case-studies' => ManageCaseStudyController::class,
            'dealers' => ManageDealerController::class,
            'inquiries' => ManageInquiryController::class,
            'media' => ManageMediaAssetController::class,
            'users' => ManageUserController::class,
            'roles' => ManageRoleController::class,
            'pages' => ManageSitePageController::class,
            'slides' => ManageHeroSlideController::class,
            'sponsors' => ManageSponsorController::class,
            'social-links' => ManageSocialLinkController::class,
        ];

        foreach ($resources as $prefix => $controller) {
            Route::get($prefix, [$controller, 'index']);
            Route::post($prefix, [$controller, 'store']);
            Route::post($prefix.'/bulk-delete', [$controller, 'bulkDelete']);
            Route::post($prefix.'/bulk-destroy', [$controller, 'bulkDestroy']);
            Route::post($prefix.'/reorder', [$controller, 'reorder']);
            Route::get($prefix.'/{id}', [$controller, 'show']);
            Route::match(['put', 'patch'], $prefix.'/{id}', [$controller, 'update']);
            Route::delete($prefix.'/{id}', [$controller, 'delete']);
            Route::post($prefix.'/{id}/restore', [$controller, 'restore']);
            Route::delete($prefix.'/{id}/destroy', [$controller, 'destroy']);
        }

        Route::get('activity-logs', [ManageActivityLogController::class, 'index']);
        Route::post('activity-logs/bulk-delete', [ManageActivityLogController::class, 'bulkDelete']);
        Route::post('activity-logs/bulk-destroy', [ManageActivityLogController::class, 'bulkDestroy']);
        Route::get('activity-logs/{id}', [ManageActivityLogController::class, 'show']);
        Route::delete('activity-logs/{id}', [ManageActivityLogController::class, 'delete']);
        Route::post('activity-logs/{id}/restore', [ManageActivityLogController::class, 'restore']);
        Route::delete('activity-logs/{id}/destroy', [ManageActivityLogController::class, 'destroy']);

        Route::get('theme', [ManageThemeController::class, 'show']);
        Route::match(['put', 'patch'], 'theme', [ManageThemeController::class, 'update']);

        Route::get('display-settings', [ManageDisplaySettingController::class, 'show']);
        Route::match(['put', 'patch'], 'display-settings', [ManageDisplaySettingController::class, 'update']);

        Route::get('site-config', [ManageSiteConfigController::class, 'show']);
        Route::match(['post', 'put', 'patch'], 'site-config', [ManageSiteConfigController::class, 'update']);
    });
});
