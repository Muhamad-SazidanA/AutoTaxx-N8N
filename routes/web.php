<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FakturController;
use App\Http\Controllers\FakturOutController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\VendorController;

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected Routes - Require Authentication
Route::middleware('auth')->group(function () {
    Route::get('/', function () {
        return redirect()->route('faktur_in.index');
    });
    // Faktur Pajak Masukan Routes
    Route::get('/upload', [FakturController::class, 'uploadForm'])->name('faktur_in.upload');
    Route::get('/faktur-in', [FakturController::class, 'index'])->name('faktur_in.index');
    Route::post('/faktur-in/upload', [FakturController::class, 'upload'])->name('faktur_in.upload.process');
    Route::post('/faktur-in/store', [FakturController::class, 'store'])->name('faktur_in.store');
    Route::get('/faktur-in/{id}/file', [FakturController::class, 'previewFile'])->name('faktur_in.file');
    Route::get('/faktur-in/{id}', [FakturController::class, 'show'])->name('faktur_in.show');
    Route::post('/faktur-in/{id}/change-status', [FakturController::class, 'changeStatus'])->name('faktur_in.changeStatus');
    Route::post('/faktur-in/{id}/recompare', [FakturController::class, 'recompare'])->name('faktur_in.recompare');
    Route::delete('/faktur-in/{id}', [FakturController::class, 'destroy'])->name('faktur_in.destroy');

    // Faktur Pajak Keluaran Routes
    Route::get('/faktur-out', [FakturOutController::class, 'index'])->name('faktur_out.index');
    Route::get('/faktur-out/upload', [FakturOutController::class, 'uploadForm'])->name('faktur_out.upload');
    Route::post('/faktur-out/upload', [FakturOutController::class, 'upload'])->name('faktur_out.upload.process');
    Route::post('/faktur-out/store', [FakturOutController::class, 'store'])->name('faktur_out.store');
    Route::get('/faktur-out/{id}', [FakturOutController::class, 'show'])->name('faktur_out.show');
    Route::put('/faktur-out/{id}', [FakturOutController::class, 'update'])->name('faktur_out.update');
    Route::post('/faktur-out/{id}/change-status', [FakturOutController::class, 'changeStatus'])->name('faktur_out.changeStatus');
    Route::delete('/faktur-out/{id}', [FakturOutController::class, 'destroy'])->name('faktur_out.destroy');

    // Admin Routes - Only Admin Can Access
    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/users', [AdminController::class, 'users'])->name('users');
        Route::post('/users', [AdminController::class, 'createUser'])->name('users.create');
        Route::get('/users/{id}/edit', [AdminController::class, 'editUser'])->name('users.edit');
        Route::get('/users/{id}/data', [AdminController::class, 'getUserData'])->name('users.data');
        Route::put('/users/{id}', [AdminController::class, 'updateUser'])->name('users.update');
        Route::delete('/users/{id}', [AdminController::class, 'deleteUser'])->name('users.delete');
        Route::get('/users/{id}/fakturs', [AdminController::class, 'getUserFakturs'])->name('users.fakturs');
        Route::get('/users/{id}/activity-logs', [AdminController::class, 'getUserActivityLogs'])->name('users.activityLogs');

        // Vendor Management Routes
        Route::get('/vendors', [VendorController::class, 'index'])->name('vendors');
        Route::post('/vendors', [VendorController::class, 'store'])->name('vendors.store');
        Route::put('/vendors', [VendorController::class, 'update'])->name('vendors.update');
        Route::delete('/vendors', [VendorController::class, 'destroy'])->name('vendors.destroy');
        Route::post('/vendors/change-status', [VendorController::class, 'changeStatus'])->name('vendors.changeStatus');
    });
});
