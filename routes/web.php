<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\BarangayUpdateController as AdminBarangayUpdateController;
use App\Http\Controllers\Admin\StaffAccessController;
use App\Http\Controllers\BarangayUpdateController;
use App\Http\Controllers\DocumentRequestController;
use App\Http\Controllers\Office\DocumentRequestController as OfficeDocumentRequestController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/staff/dashboard', [DashboardController::class, 'staff'])
        ->middleware('can:view-staff-dashboard')->name('staff.dashboard');
    Route::get('/admin/dashboard', [DashboardController::class, 'admin'])
        ->middleware('can:manage-staff-access')->name('admin.dashboard');

    Route::get('/requests', [DocumentRequestController::class, 'index'])->name('requests.index');
    Route::post('/requests', [DocumentRequestController::class, 'store'])->name('requests.store');
    Route::get('/barangay-updates', [BarangayUpdateController::class, 'index'])->name('barangay-updates.index');

    Route::prefix('office')->name('office.')->middleware('can:process-document-requests')->group(function () {
        Route::get('/requests', [OfficeDocumentRequestController::class, 'index'])->name('requests.index');
        Route::patch('/requests/{documentRequest}', [OfficeDocumentRequestController::class, 'update'])->name('requests.update');
    });

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::middleware('can:manage-staff-access')->group(function () {
            Route::get('/staff', [StaffAccessController::class, 'index'])->name('staff.index');
            Route::patch('/staff/{user}', [StaffAccessController::class, 'update'])->name('staff.update');
            Route::post('/staff', [StaffAccessController::class, 'store'])->name('staff.store');
            Route::patch('/staff/{user}/active', [StaffAccessController::class, 'active'])->name('staff.active');
            Route::post('/staff/{user}/reset', [StaffAccessController::class, 'reset'])->name('staff.reset');
        });

        Route::middleware('can:publish-barangay-updates')->group(function () {
            Route::get('/barangay-updates', [AdminBarangayUpdateController::class, 'index'])->name('barangay-updates.index');
            Route::post('/barangay-updates', [AdminBarangayUpdateController::class, 'store'])->name('barangay-updates.store');
        });
    });
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

require __DIR__.'/capstone.php';
