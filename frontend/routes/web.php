<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SavingGoalController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\WalletController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public (login & register)
|--------------------------------------------------------------------------
*/

Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');

Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');

/*
|--------------------------------------------------------------------------
| Protected: wajib punya api_token di session (lihat EnsureApiAuthenticated)
|--------------------------------------------------------------------------
*/

Route::middleware('api.auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard & Analytics
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/analytics', [DashboardController::class, 'analytics'])->name('analytics');

    // Cost Calculator
    Route::view('/costcalculator', 'costcalculator')->name('costcalculator');

    // Report (export sebelum route ber-{id})
    Route::get('/report', [ReportController::class, 'index'])->name('report');
    Route::get('/report/export', [ReportController::class, 'export'])->name('report.export');
    Route::put('/report/{id}', [ReportController::class, 'update'])->name('report.update');
    Route::delete('/report/{id}', [ReportController::class, 'destroy'])->name('report.destroy');

    // Management (wallets)
    Route::get('/management', [WalletController::class, 'index'])->name('wallets.index');
    Route::post('/wallets', [WalletController::class, 'store'])->name('wallets.store');
    Route::put('/wallets/{id}', [WalletController::class, 'update'])->name('wallets.update');
    Route::delete('/wallets/{id}', [WalletController::class, 'destroy'])->name('wallets.destroy');

    // Saving goals
    Route::post('/saving-goals', [SavingGoalController::class, 'store'])->name('saving-goals.store');
    Route::put('/saving-goals/{savingGoal}', [SavingGoalController::class, 'update'])->name('saving-goals.update');
    Route::delete('/saving-goals/{savingGoal}', [SavingGoalController::class, 'destroy'])->name('saving-goals.destroy');
    Route::post('/saving-goals/{savingGoal}/add', [SavingGoalController::class, 'addSavings'])->name('saving-goals.add');

    // Settings
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings');
    Route::put('/settings/profile', [SettingsController::class, 'updateProfile'])->name('settings.profile');
    Route::put('/settings/password', [SettingsController::class, 'updatePassword'])->name('settings.password');

    // Help
    Route::view('/help', 'help')->name('help');
});
