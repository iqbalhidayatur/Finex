<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\TransactionController;
use App\Http\Controllers\WalletController;
use App\Http\Controllers\Api\SavingGoalController;
use App\Http\Controllers\Api\OcrController;
use App\Ai\Agents\FinanceAssistant;
use App\Http\Controllers\Api\AIChatController;
use App\Http\Controllers\Api\RawMaterialController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\ResellController;
use App\Http\Controllers\Api\CustomCalculationController;
use App\Http\Controllers\Api\OtherExpenseController;

// Health Check
Route::get('/health', function () {
    return response()->json([
        'success' => true,
        'message' => 'FINEX Backend API is running',
        'version' => '1.0.0',
    ]);
});

// Public Authentication
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Protected Routes
Route::middleware('auth:sanctum')->group(function () {

    // Authentication
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);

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
    Route::post('/ai/chat', [AIChatController::class, 'chat']);

    // OCR
    Route::post('/ocr/scan', [OcrController::class, 'scan']);

    // Raw Materials
    Route::apiResource('raw-materials', RawMaterialController::class);

    Route::post(
        '/raw-materials/{rawMaterial}/prices',
        [RawMaterialController::class, 'storePrice']
    );

    Route::get(
        '/raw-materials/{rawMaterial}/prices',
        [RawMaterialController::class, 'priceHistory']
    );

    // Products & Recipes
    Route::apiResource('products', ProductController::class);

    // Resell Products
    Route::apiResource('resells', ResellController::class);

    // Custom Calculations
    Route::apiResource('custom-calculations', CustomCalculationController::class);

    // OTHER
    Route::apiResource('other-expenses', OtherExpenseController::class);
});
