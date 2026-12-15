<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\Wallet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class TransactionController extends Controller
{
    public function index()
    {
        return Transaction::with('wallet:id,name')
            ->latest('transaction_date')
            ->get();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'wallet_id' => ['required', 'exists:wallets,id'],
            'type' => ['required', Rule::in(['income', 'expense'])],
            'amount' => ['required', 'numeric', 'gt:0'],
            'category' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'transaction_date' => ['required', 'date'],
        ]);

        return DB::transaction(function () use ($validated) {
            $wallet = Wallet::whereKey($validated['wallet_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $balance = (float) $wallet->budget;
            $amount = (float) $validated['amount'];

            if ($validated['type'] === 'expense' && $balance < $amount) {
                return response()->json([
                    'success' => false,
                    'message' => 'Saldo dompet tidak mencukupi.',
                ], 422);
            }

            $transaction = Transaction::create($validated);

            $wallet->budget = $validated['type'] === 'income'
                ? $balance + $amount
                : $balance - $amount;

            $wallet->save();

            return response()->json([
                'success' => true,
                'message' => 'Transaksi berhasil dicatat.',
                'transaction' => $transaction->load('wallet'),
                'new_balance' => $wallet->budget,
            ], 201);
        });
    }

    public function show(Transaction $transaction)
    {
        return $transaction->load('wallet');
    }

    public function destroy(Transaction $transaction)
    {
        return response()->json([
            'message' => 'Fitur penghapusan transaksi belum diaktifkan.',
        ], 501);
    }
}
