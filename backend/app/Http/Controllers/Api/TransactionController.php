<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\Wallet;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index(): JsonResponse
    {
        $transactions = Transaction::where('user_id', auth()->id())
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->get()
            ->map(function ($transaction) {
                return [
                    'id' => $transaction->id,
                    'wallet_id' => $transaction->wallet_id,
                    'date' => $transaction->transaction_date->format('Y-m-d'),
                    'description' => $transaction->description,
                    'category' => $transaction->category,
                    'type' => $transaction->type === 'expense'
                        ? 'outcome'
                        : 'income',
                    'amount' => (float) $transaction->amount,
                ];
            });

        return response()->json($transactions);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'wallet_id' => 'required|integer',
            'date' => 'nullable|date',
            'description' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'type' => 'required|in:income,outcome',
            'amount' => 'required|numeric|gt:0',
        ]);

        $wallet = Wallet::where('user_id', auth()->id())
            ->findOrFail($validated['wallet_id']);

        $transaction = Transaction::create([
            'user_id' => auth()->id(),
            'wallet_id' => $wallet->id,
            'transaction_date' => $validated['date'] ?? now()->toDateString(),
            'description' => $validated['description'],
            'category' => $validated['category'],
            'type' => $validated['type'] === 'outcome'
                ? 'expense'
                : 'income',
            'amount' => $validated['amount'],
        ]);

        return response()->json([
            'message' => 'Transaksi berhasil ditambahkan.',
            'data' => [
                'id' => $transaction->id,
                'wallet_id' => $transaction->wallet_id,
                'date' => $transaction->transaction_date->format('Y-m-d'),
                'description' => $transaction->description,
                'category' => $transaction->category,
                'type' => $transaction->type === 'expense'
                    ? 'outcome'
                    : 'income',
                'amount' => (float) $transaction->amount,
            ],
        ], 201);
    }

    public function update(Request $request, $id): JsonResponse
    {
        $transaction = Transaction::where('user_id', auth()->id())
            ->findOrFail($id);

        $validated = $request->validate([
            'date' => 'required|date',
            'description' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'type' => 'required|in:income,outcome',
            'amount' => 'required|numeric|gt:0',
        ]);

        $transaction->transaction_date = $validated['date'];
        $transaction->description = $validated['description'];
        $transaction->category = $validated['category'];
        $transaction->type = $validated['type'] === 'outcome'
            ? 'expense'
            : 'income';
        $transaction->amount = $validated['amount'];

        $transaction->save();

        return response()->json([
            'message' => 'Transaksi berhasil diperbarui.',
            'data' => [
                'id' => $transaction->id,
                'wallet_id' => $transaction->wallet_id,
                'date' => $transaction->transaction_date->format('Y-m-d'),
                'description' => $transaction->description,
                'category' => $transaction->category,
                'type' => $transaction->type === 'expense'
                    ? 'outcome'
                    : 'income',
                'amount' => (float) $transaction->amount,
            ],
        ]);
    }

    public function destroy($id): JsonResponse
    {
        $transaction = Transaction::where('user_id', auth()->id())
            ->findOrFail($id);

        $transaction->delete();

        return response()->json([
            'message' => 'Transaksi berhasil dihapus.',
        ]);
    }
}
