<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Public\PublicPageController;
use App\Http\Controllers\Api\Public\PublicConsultationController;
use App\Http\Controllers\Api\Public\PublicMediaController;
use App\Http\Controllers\Api\Public\PublicSettingController;
use App\Http\Controllers\Api\Admin\AdminAuthController;
use App\Http\Controllers\Api\Admin\AdminPageController;
use App\Http\Controllers\Api\Admin\AdminMediaController;
use App\Http\Controllers\Api\Admin\AdminConsultationController;
use App\Http\Controllers\Api\Admin\AdminSettingController;

/*
|--------------------------------------------------------------------------
| API Routes
| Single Laravel Backend for Frontend (Read-only) & CMS (Write/Manage)
|--------------------------------------------------------------------------
*/

Route::prefix('v1')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Category 1: Frontend Endpoints (Read-Only & Public Submissions)
    |--------------------------------------------------------------------------
    */
    Route::prefix('public')->group(function () {
        // Pages
        Route::get('/pages', [PublicPageController::class, 'index']);
        Route::get('/pages/{slug}', [PublicPageController::class, 'showBySlug']);
        Route::get('/pages/template/{template}', [PublicPageController::class, 'showByTemplate']);

        // Public Media & Settings
        Route::get('/media', [PublicMediaController::class, 'index']);
        Route::get('/settings', [PublicSettingController::class, 'index']);

        // Form Submissions
        Route::post('/consultations', [PublicConsultationController::class, 'store']);
    });

    /*
    |--------------------------------------------------------------------------
    | Category 2: CMS Endpoints (Write / Manage / Admin - Passport & Spatie Auth)
    |--------------------------------------------------------------------------
    */
    Route::prefix('admin')->group(function () {
        // Admin Auth Login
        Route::post('/auth/login', [AdminAuthController::class, 'login']);

        // Protected Admin Routes (Using Passport Authentication)
        Route::middleware(['auth:api'])->group(function () {
            // Auth Profile & Logout
            Route::get('/auth/me', [AdminAuthController::class, 'me']);
            Route::post('/auth/logout', [AdminAuthController::class, 'logout']);

            // Pages Management (CRUD)
            Route::get('/pages', [AdminPageController::class, 'index']);
            Route::post('/pages', [AdminPageController::class, 'store']);
            Route::get('/pages/{id}', [AdminPageController::class, 'show']);
            Route::put('/pages/{id}', [AdminPageController::class, 'update']);
            Route::delete('/pages/{id}', [AdminPageController::class, 'destroy']);
            Route::patch('/pages/{id}/status', [AdminPageController::class, 'updateStatus']);

            // Media Library Management
            Route::get('/media', [AdminMediaController::class, 'index']);
            Route::post('/media', [AdminMediaController::class, 'store']);
            Route::delete('/media/{id}', [AdminMediaController::class, 'destroy']);

            // Consultations & Leads
            Route::get('/consultations', [AdminConsultationController::class, 'index']);
            Route::patch('/consultations/{id}/status', [AdminConsultationController::class, 'updateStatus']);

            // Site Settings
            Route::get('/settings', [AdminSettingController::class, 'index']);
            Route::post('/settings', [AdminSettingController::class, 'store']);
        });
    });

});
