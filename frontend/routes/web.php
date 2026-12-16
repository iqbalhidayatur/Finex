<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SettingsController;


Route::middleware('auth')->group(function () {
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings');
    Route::put('/settings/profile', [SettingsController::class, 'updateProfile'])->name('settings.profile');
    Route::put('/settings/password', [SettingsController::class, 'updatePassword'])->name('settings.password');

    Route::view('/help', 'help')->name('help');
});

Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');

Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

Route::get('/report', function () {
    return view('report');
})->name('report');

Route::get('/management', function () {
    return view('management');
})->name('management');

Route::get('/costcalculator', function () {
    return view('costcalculator');
})->name('costcalculator');

Route::get('/analytics', [
    \App\Http\Controllers\DashboardController::class,
    'analytics'
])->name('analytics');


use App\Http\Controllers\ReportController;

Route::get('/report', [ReportController::class, 'index'])
    ->name('report');

Route::put('/report/{id}', [ReportController::class, 'update'])
    ->name('report.update');

use App\Http\Controllers\DashboardController;

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard');

use App\Http\Controllers\WalletController;

Route::get('/management', [WalletController::class, 'index'])
    ->name('management');

Route::resource('wallets', WalletController::class);

use App\Http\Controllers\SavingGoalController;

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard');

Route::post('/saving-goals', [SavingGoalController::class, 'store'])
    ->name('saving-goals.store');

Route::put('/saving-goals/{savingGoal}', [SavingGoalController::class, 'update'])
    ->name('saving-goals.update');

Route::delete('/saving-goals/{savingGoal}', [SavingGoalController::class, 'destroy'])
    ->name('saving-goals.destroy');

Route::post('/saving-goals/{savingGoal}/add', [SavingGoalController::class, 'addSavings'])
    ->name('saving-goals.add');

Route::put('/report/{id}', [ReportController::class, 'update']);
Route::delete('/report/{id}', [ReportController::class, 'destroy']);

Route::get('/report/export', [ReportController::class, 'export'])
    ->name('report.export');

Route::get('/management', [WalletController::class, 'index'])
    ->name('wallets.index');

Route::post('/wallets', [WalletController::class, 'store'])
    ->name('wallets.store');

Route::put('/wallets/{id}', [WalletController::class, 'update'])
    ->name('wallets.update');

Route::delete('/wallets/{id}', [WalletController::class, 'destroy'])
    ->name('wallets.destroy');