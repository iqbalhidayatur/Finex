<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Wallet;
use Illuminate\Http\Request;

class WalletController extends Controller
{
    public function index()
    {
        return response()->json([
            'success' => true,
            'data' => Wallet::latest()->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'budget' => 'required|numeric|min:0',
            'category' => 'nullable|string|max:255',
        ]);

        $wallet = Wallet::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Wallet created successfully',
            'data' => $wallet,
        ], 201);
    }

    public function show(Wallet $wallet)
    {
        return response()->json([
            'success' => true,
            'data' => $wallet,
        ]);
    }

    public function update(Request $request, Wallet $wallet)
    {
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'budget' => 'sometimes|required|numeric|min:0',
            'category' => 'sometimes|string|max:255',
        ]);

        $wallet->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Wallet updated successfully',
            'data' => $wallet,
        ]);
    }

    public function destroy(Wallet $wallet)
    {
        $wallet->delete();

        return response()->json([
            'success' => true,
            'message' => 'Wallet deleted successfully',
        ]);
    }
}
