<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BannedDeviceController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\ReplyController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\ThreadController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('admin.')->group(function () {
    // Auth Routes
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Protected Admin Routes
    Route::middleware(['admin'])->group(function () {
        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Threads Management
        Route::get('/threads', [ThreadController::class, 'index'])->name('threads.index');
        Route::post('/threads/bulk-pin', [ThreadController::class, 'bulkPin'])->name('threads.bulk-pin');
        Route::post('/threads/bulk-delete', [ThreadController::class, 'bulkDelete'])->name('threads.bulk-delete');
        Route::post('/threads/{thread}/pin', [ThreadController::class, 'pin'])->name('threads.pin');
        Route::post('/threads/{thread}/unpin', [ThreadController::class, 'unpin'])->name('threads.unpin');
        Route::delete('/threads/{thread}', [ThreadController::class, 'destroy'])->name('threads.destroy');

        // Replies Management
        Route::get('/replies', [ReplyController::class, 'index'])->name('replies.index');
        Route::delete('/replies/{reply}', [ReplyController::class, 'destroy'])->name('replies.destroy');

        // Categories Management
        Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
        Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
        Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
        Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');
        Route::post('/categories/reorder', [CategoryController::class, 'reorder'])->name('categories.reorder');

        // Reports Management
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::post('/reports/resolve-all', [ReportController::class, 'resolveAll'])->name('reports.resolve-all');
        Route::post('/reports/{report}/resolve', [ReportController::class, 'resolve'])->name('reports.resolve');
        Route::post('/reports/{report}/dismiss', [ReportController::class, 'dismiss'])->name('reports.dismiss');

        // Banned Devices Management
        Route::get('/banned-devices', [BannedDeviceController::class, 'index'])->name('banned-devices.index');
        Route::post('/banned-devices', [BannedDeviceController::class, 'store'])->name('banned-devices.store');
        Route::delete('/banned-devices/{bannedDevice}', [BannedDeviceController::class, 'destroy'])->name('banned-devices.destroy');
        Route::post('/threads/{thread}/ban', [BannedDeviceController::class, 'banFromThread'])->name('threads.ban');
        Route::post('/replies/{reply}/ban', [BannedDeviceController::class, 'banFromReply'])->name('replies.ban');

        // Settings
        Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
        Route::post('/settings/site-identity', [SettingsController::class, 'updateSiteIdentity'])->name('settings.site-identity');
        Route::post('/settings/posting-rules', [SettingsController::class, 'updatePostingRules'])->name('settings.posting-rules');
        Route::post('/settings/credentials', [SettingsController::class, 'updateCredentials'])->name('settings.credentials');
        Route::post('/settings/clear-bans', [SettingsController::class, 'clearAllBans'])->name('settings.clear-bans');
        Route::post('/settings/delete-content', [SettingsController::class, 'deleteAllContent'])->name('settings.delete-content');

        // Announcements
        Route::get('/announcements/create', [SettingsController::class, 'createAnnouncement'])->name('announcements.create');
        Route::post('/announcements', [SettingsController::class, 'storeAnnouncement'])->name('announcements.store');
    });
});
