<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AIProxyController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SavingGoalController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\WalletController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RawMaterialProxyController;
use App\Http\Controllers\ProductProxyController;
use App\Http\Controllers\ResellProxyController;
use App\Http\Controllers\CustomCalculationProxyController;
use App\Http\Controllers\OtherExpenseProxyController;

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
| Protected Routes
|--------------------------------------------------------------------------
*/

Route::middleware('api.auth')->group(function () {

    // Authentication
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard & Analytics
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/analytics', [DashboardController::class, 'analytics'])->name('analytics');

    // Cost Calculator
    Route::view('/costcalculator', 'costcalculator')->name('costcalculator');

    // Report
    Route::get('/report', [ReportController::class, 'index'])->name('report');
    Route::get('/report/export', [ReportController::class, 'export'])->name('report.export');
    Route::put('/report/{id}', [ReportController::class, 'update'])->name('report.update');
    Route::delete('/report/{id}', [ReportController::class, 'destroy'])->name('report.destroy');

    // Management (Wallets)
    Route::get('/management', [WalletController::class, 'index'])->name('wallets.index');
    Route::post('/wallets', [WalletController::class, 'store'])->name('wallets.store');
    Route::put('/wallets/{id}', [WalletController::class, 'update'])->name('wallets.update');
    Route::delete('/wallets/{id}', [WalletController::class, 'destroy'])->name('wallets.destroy');

    // Saving Goals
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

    // FINEX AI
    Route::post('/ai/chat', [AIProxyController::class, 'chat'])->name('ai.chat');

    Route::get('/raw-materials', [RawMaterialProxyController::class, 'index'])
    ->name('raw-materials.index');

    // Products & Recipes
    Route::get('/products', [ProductProxyController::class, 'index']);
    Route::post('/products', [ProductProxyController::class, 'store']);
    Route::get('/products/{id}', [ProductProxyController::class, 'show']);
    Route::put('/products/{id}', [ProductProxyController::class, 'update']);
    Route::delete('/products/{id}', [ProductProxyController::class, 'destroy']);

    // Resell Products
    Route::get('/resells', [ResellProxyController::class, 'index']);
    Route::post('/resells', [ResellProxyController::class, 'store']);
    Route::get('/resells/{id}', [ResellProxyController::class, 'show']);
    Route::put('/resells/{id}', [ResellProxyController::class, 'update']);
    Route::delete('/resells/{id}', [ResellProxyController::class, 'destroy']);

    // Custom Calculations
    Route::get('/custom-calculations', [CustomCalculationProxyController::class, 'index']);
    Route::post('/custom-calculations', [CustomCalculationProxyController::class, 'store']);
    Route::get('/custom-calculations/{id}', [CustomCalculationProxyController::class, 'show']);
    Route::put('/custom-calculations/{id}', [CustomCalculationProxyController::class, 'update']);
    Route::delete('/custom-calculations/{id}', [CustomCalculationProxyController::class, 'destroy']);

    // Other Expenses
    Route::get('/other-expenses', [OtherExpenseProxyController::class, 'index']);
    Route::post('/other-expenses', [OtherExpenseProxyController::class, 'store']);
    Route::get('/other-expenses/{id}', [OtherExpenseProxyController::class, 'show']);
    Route::put('/other-expenses/{id}', [OtherExpenseProxyController::class, 'update']);
    Route::delete('/other-expenses/{id}', [OtherExpenseProxyController::class, 'destroy']);
});