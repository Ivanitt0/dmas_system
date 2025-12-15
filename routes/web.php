<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\EnrollController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\AccountController;

// Public routes (login page)
Route::get('/', [LoginController::class, 'showLogin']);
Route::post('/login', [LoginController::class, 'login']);
// Registration routes (public)
Route::get('/register', [RegisterController::class, 'showRegistrationForm']);
Route::post('/register', [RegisterController::class, 'register']);

// Protected routes (only accessible after login)
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Students
    Route::get('/enrollees', [EnrollController::class, 'index'])->name('enroll');
    Route::post('/enrollees/import', [EnrollController::class, 'import'])->name('enrollees.import');
    Route::get('/enrollees/export', [EnrollController::class, 'export'])->name('enrollees.export');
    Route::get('/enroll/view', [EnrollController::class, 'viewEnrollees'])->name('enrollees.view');
    Route::get('/enrollees/cleanup-duplicates', [EnrollController::class, 'cleanDuplicates'])->name('enrollees.cleanup');
    // Accounts
    Route::get('/account', [AccountController::class, 'index'])->name('accounts');
    Route::post('/accounts', [AccountController::class, 'store'])->name('accounts.store');
    // Settings
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings');

    // Logout
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
});
