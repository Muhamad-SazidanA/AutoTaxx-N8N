<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FakturController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected Routes - Require Authentication
Route::middleware('auth')->group(function () {
    Route::get('/', function () {
        return redirect()->route('faktur_in.index');
    });

    // Faktur Pajak Masukan Routes (renamed from invoices)
    Route::get('/upload', [FakturController::class, 'uploadForm'])->name('faktur_in.upload');
    Route::get('/faktur-in', [FakturController::class, 'index'])->name('faktur_in.index');
    Route::post('/faktur-in/upload', [FakturController::class, 'upload'])->name('faktur_in.upload.process');
    Route::post('/faktur-in/store', [FakturController::class, 'store'])->name('faktur_in.store');
    Route::get('/faktur-in/{id}/file', [FakturController::class, 'previewFile'])->name('faktur_in.file');
    Route::get('/faktur-in/{id}', [FakturController::class, 'show'])->name('faktur_in.show');
    Route::post('/faktur-in/{id}/change-status', [FakturController::class, 'changeStatus'])->name('faktur_in.changeStatus');
    Route::post('/faktur-in/{id}/recompare', [FakturController::class, 'recompare'])->name('faktur_in.recompare');
    Route::delete('/faktur-in/{id}', [FakturController::class, 'destroy'])->name('faktur_in.destroy');

    // Admin Routes - Only Admin Can Access
    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/users', [AdminController::class, 'users'])->name('users');
        Route::post('/users', [AdminController::class, 'createUser'])->name('users.create');
        Route::get('/users/{id}/edit', [AdminController::class, 'editUser'])->name('users.edit');
        Route::put('/users/{id}', [AdminController::class, 'updateUser'])->name('users.update');
        Route::delete('/users/{id}', [AdminController::class, 'deleteUser'])->name('users.delete');
        Route::get('/users/{id}/fakturs', [AdminController::class, 'getUserFakturs'])->name('users.fakturs');
        Route::get('/users/{id}/activity-logs', [AdminController::class, 'getUserActivityLogs'])->name('users.activityLogs');
    });
});
