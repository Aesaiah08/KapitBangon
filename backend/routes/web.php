<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\ProgramController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\UserRoleController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('admin.dashboard'));

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

    Route::middleware(['auth', 'active'])->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::middleware('permission:pages.manage')->resource('pages', PageController::class)->except(['show']);
        Route::middleware('permission:news.manage')->resource('news', NewsController::class)->except(['show']);
        Route::middleware('permission:events.manage')->resource('events', EventController::class)->except(['show']);
        Route::middleware('permission:programs.manage')->resource('programs', ProgramController::class)->except(['show']);
        Route::middleware('permission:gallery.manage')->resource('gallery', GalleryController::class)->except(['show']);

        Route::middleware('permission:settings.manage')->group(function () {
            Route::get('/settings', [SettingController::class, 'edit'])->name('settings.edit');
            Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');
        });

        Route::middleware('permission:users.manage')->resource('users', UserRoleController::class)->except(['show']);

        Route::middleware('permission:roles.manage')->group(function () {
            Route::get('/roles', [UserRoleController::class, 'roles'])->name('roles.index');
            Route::put('/roles/{role}', [UserRoleController::class, 'updateRole'])->name('roles.update');
        });
    });
});
