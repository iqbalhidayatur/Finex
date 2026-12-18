<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\TransactionController;
use App\Http\Controllers\WalletController;
use App\Http\Controllers\Api\SavingGoalController;
use App\Http\Controllers\Api\OcrController;
use App\Ai\Agents\FinanceAssistant;

// Health Check
Route::get('/health', function () {
    return response()->json([
        'success' => true,
        'message' => 'FINEX Backend API is running',
        'version' => '1.0.0',
    ]);
});

// Transactions
Route::get('/transactions', [TransactionController::class, 'index']);
Route::post('/transactions', [TransactionController::class, 'store']);
Route::put('/transactions/{id}', [TransactionController::class, 'update']);
Route::delete('/transactions/{id}', [TransactionController::class, 'destroy']);

// Wallets
Route::get('/wallets', [WalletController::class, 'index']);
Route::post('/wallets', [WalletController::class, 'store']);
Route::put('/wallets/{wallet}', [WalletController::class, 'update']);
Route::delete('/wallets/{wallet}', [WalletController::class, 'destroy']);

// Saving Goals
Route::apiResource('saving-goals', SavingGoalController::class);

// AI Assistant
Route::post('/ai/test', function (Request $request) {
    $prompt = $request->input(
        'message',
        'Perkenalkan dirimu sebagai FINEX AI.'
    );

    return (new FinanceAssistant)->prompt($prompt);
});

// OCR
Route::post('/ocr/scan', [OcrController::class, 'scan']);