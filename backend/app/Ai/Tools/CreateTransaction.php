<?php

namespace App\Ai\Tools;

use App\Models\Transaction;
use App\Models\Wallet;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Laravel\Ai\Contracts\Tool;
use Laravel\Ai\Tools\Request;
use Stringable;

class CreateTransaction implements Tool
{
    public function description(): Stringable|string
    {
        return 'Mencatat transaksi pemasukan atau pengeluaran ke dompet milik pengguna FINEX dan menghitung saldo terbaru berdasarkan riwayat transaksi.';
    }

    public function handle(Request $request): Stringable|string
    {
        $userId = Auth::id();

        if (!$userId) {
            return json_encode([
                'success' => false,
                'message' => 'Pengguna belum terautentikasi.',
            ]);
        }

        $validated = $request->validate([
            'wallet_id' => [
                'required',
                'integer',
                Rule::exists('wallets', 'id')
                    ->where('user_id', $userId),
            ],
            'type' => ['required', Rule::in(['income', 'expense'])],
            'amount' => ['required', 'numeric', 'gt:0'],
            'category' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'transaction_date' => ['required', 'date'],
        ]);

        return DB::transaction(function () use ($validated, $userId) {
            $wallet = Wallet::query()
                ->where('user_id', $userId)
                ->whereKey($validated['wallet_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $transaction = Transaction::create([
                ...$validated,
                'user_id' => $userId,
            ]);

            $income = (float) $wallet->transactions()
                ->where('type', 'income')
                ->sum('amount');

            $outcome = (float) $wallet->transactions()
                ->where('type', 'expense')
                ->sum('amount');

            $balance = $income - $outcome;

            return json_encode([
                'success' => true,
                'message' => 'Transaksi berhasil dicatat.',
                'transaction' => [
                    'id' => $transaction->id,
                    'wallet' => $wallet->name,
                    'type' => $transaction->type,
                    'amount' => (float) $transaction->amount,
                    'category' => $transaction->category,
                    'description' => $transaction->description,
                    'transaction_date' => $transaction->transaction_date,
                ],
                'new_balance' => $balance,
                'total_income' => $income,
                'total_outcome' => $outcome,
            ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        });
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'wallet_id' => $schema->integer()->required(),
            'type' => $schema->string()
                ->enum(['income', 'expense'])
                ->required(),
            'amount' => $schema->number()->required(),
            'category' => $schema->string(),
            'description' => $schema->string(),
            'transaction_date' => $schema->string()->required(),
        ];
    }
}