<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\EventController;
use App\Http\Controllers\Api\GalleryController;
use App\Http\Controllers\Api\NewsController;
use App\Http\Controllers\Api\PageController;
use App\Http\Controllers\Api\ProgramController;
use App\Http\Controllers\Api\SettingController;
use App\Http\Controllers\Api\SiteIntegrationController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public API Routes (Published CMS Content & Site Integrations)
|--------------------------------------------------------------------------
*/
Route::get('/health', [SiteIntegrationController::class, 'health']);
Route::post('/contact', [SiteIntegrationController::class, 'contact']);
Route::post('/create-payment-intent', [SiteIntegrationController::class, 'createPaymentIntent']);

Route::post('/login', [AuthController::class, 'login']);

Route::get('/pages', [PageController::class, 'index']);
Route::get('/pages/{slug}', [PageController::class, 'show']);

Route::get('/news', [NewsController::class, 'index']);
Route::get('/news/{slug}', [NewsController::class, 'show']);

Route::get('/events', [EventController::class, 'index']);
Route::get('/events/{id}', [EventController::class, 'show'])->whereNumber('id');

Route::get('/programs', [ProgramController::class, 'index']);
Route::get('/programs/{id}', [ProgramController::class, 'show'])->whereNumber('id');

Route::get('/gallery', [GalleryController::class, 'index']);
Route::get('/settings', [SettingController::class, 'index']);

/*
|--------------------------------------------------------------------------
| Protected CMS API Routes (Sanctum + Active User + Role Permissions)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth:sanctum', 'active'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);

    Route::get('/admin/dashboard', [DashboardController::class, 'index']);

    // Pages
    Route::middleware('permission:pages.manage')->group(function () {
        Route::get('/admin/pages', [PageController::class, 'adminIndex']);
        Route::post('/pages', [PageController::class, 'store']);
        Route::match(['put', 'patch', 'post'], '/pages/{id}', [PageController::class, 'update'])->whereNumber('id');
        Route::delete('/pages/{id}', [PageController::class, 'destroy'])->whereNumber('id');
    });

    // News
    Route::middleware('permission:news.manage')->group(function () {
        Route::get('/admin/news', [NewsController::class, 'adminIndex']);
        Route::post('/news', [NewsController::class, 'store']);
        Route::match(['put', 'patch', 'post'], '/news/{id}', [NewsController::class, 'update'])->whereNumber('id');
        Route::delete('/news/{id}', [NewsController::class, 'destroy'])->whereNumber('id');
    });

    // Events
    Route::middleware('permission:events.manage')->group(function () {
        Route::get('/admin/events', [EventController::class, 'adminIndex']);
        Route::post('/events', [EventController::class, 'store']);
        Route::match(['put', 'patch', 'post'], '/events/{id}', [EventController::class, 'update'])->whereNumber('id');
        Route::delete('/events/{id}', [EventController::class, 'destroy'])->whereNumber('id');
    });

    // Programs
    Route::middleware('permission:programs.manage')->group(function () {
        Route::get('/admin/programs', [ProgramController::class, 'adminIndex']);
        Route::post('/programs', [ProgramController::class, 'store']);
        Route::match(['put', 'patch', 'post'], '/programs/{id}', [ProgramController::class, 'update'])->whereNumber('id');
        Route::delete('/programs/{id}', [ProgramController::class, 'destroy'])->whereNumber('id');
    });

    // Gallery
    Route::middleware('permission:gallery.manage')->group(function () {
        Route::get('/admin/gallery', [GalleryController::class, 'adminIndex']);
        Route::post('/gallery', [GalleryController::class, 'store']);
        Route::match(['put', 'patch', 'post'], '/gallery/{id}', [GalleryController::class, 'update'])->whereNumber('id');
        Route::delete('/gallery/{id}', [GalleryController::class, 'destroy'])->whereNumber('id');
    });

    // Website Settings
    Route::middleware('permission:settings.manage')->group(function () {
        Route::match(['put', 'patch', 'post'], '/settings', [SettingController::class, 'update']);
    });

    // Users & Roles
    Route::middleware('permission:users.manage')->group(function () {
        Route::get('/admin/users', [UserController::class, 'index']);
        Route::post('/admin/users', [UserController::class, 'store']);
        Route::match(['put', 'patch'], '/admin/users/{id}', [UserController::class, 'update'])->whereNumber('id');
        Route::delete('/admin/users/{id}', [UserController::class, 'destroy'])->whereNumber('id');
    });

    Route::middleware('permission:roles.manage')->group(function () {
        Route::get('/admin/roles', [UserController::class, 'roles']);
        Route::get('/admin/permissions', [UserController::class, 'permissions']);
        Route::match(['put', 'patch'], '/admin/roles/{id}', [UserController::class, 'updateRolePermissions'])->whereNumber('id');
    });
});
