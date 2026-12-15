
<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

//backend
use App\Http\Controllers\Api\WalletController;
use App\Http\Controllers\Api\SavingGoalController;
use App\Ai\Agents\FinanceAssistant;
use App\Http\Controllers\Api\TransactionController;
use App\Http\Controllers\Api\OcrController;

Route::get('/health', function () {
    return response()->json([
        'success' => true,
        'message' => 'FINEX Backend API is running',
        'version' => '1.0.0',
    ]);
});

Route::apiResource('wallets', WalletController::class);
Route::apiResource('saving-goals', SavingGoalController::class);

Route::post('/ai/test', function (Request $request) {
    $prompt = $request->input('message', 'Perkenalkan dirimu sebagai FINEX AI.');

    return (new FinanceAssistant)->prompt($prompt);
});

Route::apiResource('transactions', TransactionController::class)
    ->only(['index', 'store', 'show', 'destroy']);

Route::post('/ocr/scan', [OcrController::class, 'scan']);