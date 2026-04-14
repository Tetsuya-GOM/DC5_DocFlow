<?php

use App\Http\Controllers\ApprovalController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Api\StatsController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return Inertia::render('Welcome');
})->name('home');

/*
|--------------------------------------------------------------------------
| Public API Routes (consumed by Axios on landing page)
|--------------------------------------------------------------------------
*/
Route::prefix('api')->group(function () {
    Route::get('/documents/stats', [StatsController::class, 'index'])->name('api.stats');
    Route::get('/documents/recent', [StatsController::class, 'recent'])->name('api.recent');
});

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Documents — full CRUD via Inertia pages
    Route::resource('documents', DocumentController::class);
    Route::post('/documents/{document}/submit', [DocumentController::class, 'submit'])->name('documents.submit');
    Route::post('/documents/{document}/recall', [DocumentController::class, 'recall'])->name('documents.recall');

    // Approvals — accessible to approvers and admins only
    Route::middleware('role:approver,admin')->group(function () {
        Route::get('/approvals', [ApprovalController::class, 'index'])->name('approvals.index');
        Route::post('/approvals/{document}/approve', [ApprovalController::class, 'approve'])->name('approvals.approve');
        Route::post('/approvals/{document}/reject', [ApprovalController::class, 'reject'])->name('approvals.reject');
    });

    // User management — admin only
    Route::middleware('role:admin')->group(function () {
        Route::resource('users', UserController::class)->except(['show']);
    });
});

require __DIR__.'/auth.php';
