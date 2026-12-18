
<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;

// Proxy Wallet
Route::get('/wallets', function (Request $request) {
    $response = Http::withToken($request->bearerToken())
        ->acceptJson()
        ->get('http://127.0.0.1:8001/api/wallets');

    return response($response->body(), $response->status())
        ->header('Content-Type', 'application/json');
});

// Proxy OCR
Route::post('/ocr/scan', function (Request $request) {
    $request->validate([
        'file' => 'required|file|mimes:jpg,jpeg,png,webp|max:10240',
    ]);

    $file = $request->file('file');

    $response = Http::withToken($request->bearerToken())
        ->acceptJson()
        ->attach(
            'file',
            file_get_contents($file->getRealPath()),
            $file->getClientOriginalName()
        )
        ->timeout(120)
        ->post('http://127.0.0.1:8001/api/ocr/scan');

    return response($response->body(), $response->status())
        ->header('Content-Type', 'application/json');
});

// Proxy Transactions
Route::post('/transactions', function (Request $request) {
    $response = Http::withToken($request->bearerToken())
        ->acceptJson()
        ->post('http://127.0.0.1:8001/api/transactions', $request->all());

    return response($response->body(), $response->status())
        ->header('Content-Type', 'application/json');
});
