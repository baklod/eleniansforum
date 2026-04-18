<?php

use App\Http\Controllers\ReportController;
use App\Http\Controllers\ReplyController;
use App\Http\Controllers\ThreadController;
use App\Http\Controllers\ThreadReactionController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// Verification Routes
Route::get('/verify-location', [\App\Http\Controllers\LocationController::class, 'show'])->name('verify.location');
Route::post('/verify-location', [\App\Http\Controllers\LocationController::class, 'verify']);

// Forum Routes (Protected by Location Gate)
Route::middleware('location')->group(function () {
    Route::get('/about', function () {
        return Inertia::render('Forum/About');
    })->name('about');

    Route::get('/', [ThreadController::class, 'index'])->name('forum.index');
    Route::get('/threads/create', [ThreadController::class, 'create'])->name('forum.create');
    Route::post('/threads', [ThreadController::class, 'store'])
        ->name('forum.store')
        ->middleware('not.banned');
    Route::get('/threads/{thread}', [ThreadController::class, 'show'])->name('forum.show');

    // Reply Routes
    Route::post('/threads/{thread}/replies', [ReplyController::class, 'store'])
        ->name('replies.store')
        ->middleware('not.banned');

    // Reaction Routes
    Route::post('/threads/{thread}/react', [ThreadReactionController::class, 'toggle'])
        ->name('threads.react')
        ->middleware('not.banned');

    // Report Routes
    Route::post('/reports', [ReportController::class, 'store'])->name('reports.store');
});

// Admin Routes
require __DIR__.'/admin.php';
