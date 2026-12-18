<?php

namespace App\Http\Controllers;

use App\Models\Wallet;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WalletController extends Controller
{
    private function ownedWallet(Wallet $wallet): Wallet
    {
        return Wallet::where('user_id', auth()->id())
            ->findOrFail($wallet->id);
    }

    public function index(): JsonResponse
    {
        $wallets = Wallet::where('user_id', auth()->id())
            ->withSum([
                'transactions as total_income' => fn($query) =>
                $query->where('type', 'income'),
            ], 'amount')
            ->withSum([
                'transactions as total_outcome' => fn($query) =>
                $query->where('type', 'expense'),
            ], 'amount')
            ->orderBy('id')
            ->get()
            ->map(function ($wallet) {
                $income = (float) ($wallet->total_income ?? 0);
                $outcome = (float) ($wallet->total_outcome ?? 0);
                $limit = $wallet->limit !== null
                    ? (float) $wallet->limit
                    : null;

                return [
                    'id' => $wallet->id,
                    'name' => $wallet->name,
                    'description' => $wallet->description,
                    'category' => $wallet->category,
                    'limit' => $limit,
                    'total_income' => $income,
                    'total_outcome' => $outcome,
                    'balance' => $income - $outcome,
                    'remaining_limit' => $limit !== null
                        ? max($limit - $outcome, 0)
                        : null,
                    'usage_percentage' => $limit !== null && $limit > 0
                        ? min(($outcome / $limit) * 100, 100)
                        : null,
                ];
            });

        return response()->json($wallets);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'category' => ['required', 'string', 'max:100'],
            'limit' => ['nullable', 'numeric', 'min:0'],
        ]);

        $wallet = Wallet::create([
            ...$validated,
            'user_id' => auth()->id(),
        ]);

        return response()->json([
            'message' => 'Wallet berhasil ditambahkan.',
            'data' => $wallet,
        ], 201);
    }

    public function update(Request $request, Wallet $wallet): JsonResponse
    {
        $wallet = $this->ownedWallet($wallet);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'category' => ['required', 'string', 'max:100'],
            'limit' => ['nullable', 'numeric', 'min:0'],
        ]);

        $wallet->update($validated);

        return response()->json([
            'message' => 'Wallet berhasil diperbarui.',
            'data' => $wallet->fresh(),
        ]);
    }

    public function destroy(Wallet $wallet): JsonResponse
    {
        $wallet = $this->ownedWallet($wallet);

        if ($wallet->transactions()->exists()) {
            return response()->json([
                'message' => 'Wallet tidak bisa dihapus karena masih memiliki transaksi.',
            ], 422);
        }

        $wallet->delete();

        return response()->json([
            'message' => 'Wallet berhasil dihapus.',
        ]);
    }
}
