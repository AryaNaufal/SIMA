<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LoanController;

Route::get('/', fn() => redirect()->route('dashboard'));

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');

    // User
    Route::get('/loans', [LoanController::class, 'index'])->name('loans.index');
    Route::get('/loans/create', [LoanController::class, 'create'])->name('loans.create');
    Route::post('/loans', [LoanController::class, 'store'])->name('loans.store');
    Route::get('/loans/{loan}', [LoanController::class, 'show'])->name('loans.show');
    Route::post('/loans/{loan}/cancel', [LoanController::class, 'cancel'])->name('loans.cancel');

    // Admin
    Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
        Route::get('/loans', [\App\Http\Controllers\Admin\LoanApprovalController::class, 'index'])->name('loans.index');
        Route::post('/loans/{loan}/approve', [\App\Http\Controllers\Admin\LoanApprovalController::class, 'approve'])->name('loans.approve');
        Route::post('/loans/{loan}/reject', [\App\Http\Controllers\Admin\LoanApprovalController::class, 'reject'])->name('loans.reject');
        Route::post('/loans/{loan}/handover', [\App\Http\Controllers\Admin\LoanApprovalController::class, 'handover'])->name('loans.handover');
        Route::post('/loans/{loan}/returned', [\App\Http\Controllers\Admin\LoanApprovalController::class, 'markReturned'])->name('loans.returned');

        Route::resource('asset-categories', App\Http\Controllers\Admin\AssetCategoryController::class)->except(['show']);
        Route::resource('locations', App\Http\Controllers\Admin\LocationController::class)->except(['show']);
        Route::resource('assets', App\Http\Controllers\Admin\AssetController::class)->except(['show']);
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
