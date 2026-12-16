<?php

namespace App\Ai\Tools;

use App\Models\Transaction;
use App\Models\Wallet;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Laravel\Ai\Contracts\Tool;
use Laravel\Ai\Tools\Request;
use Stringable;

class CreateTransaction implements Tool
{
    public function description(): Stringable|string
    {
        return 'Mencatat transaksi pemasukan atau pengeluaran ke dompet FINEX dan memperbarui saldo secara otomatis.';
    }

    public function handle(Request $request): Stringable|string
    {
        $validated = $request->validate([
            'wallet_id' => ['required', 'integer', 'exists:wallets,id'],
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
                return json_encode([
                    'success' => false,
                    'message' => 'Saldo dompet tidak mencukupi.',
                    'current_balance' => $balance,
                ]);
            }

            $transaction = Transaction::create($validated);

            $wallet->budget = $validated['type'] === 'income'
                ? $balance + $amount
                : $balance - $amount;

            $wallet->save();

            return json_encode([
                'success' => true,
                'message' => 'Transaksi berhasil dicatat.',
                'transaction' => [
                    'id' => $transaction->id,
                    'wallet' => $wallet->name,
                    'type' => $transaction->type,
                    'amount' => $transaction->amount,
                    'category' => $transaction->category,
                    'description' => $transaction->description,
                    'transaction_date' => $transaction->transaction_date,
                ],
                'new_balance' => $wallet->budget,
            ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        });
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'wallet_id' => $schema->integer()->required(),
            'type' => $schema->string()->enum(['income', 'expense'])->required(),
            'amount' => $schema->number()->required(),
            'category' => $schema->string(),
            'description' => $schema->string(),
            'transaction_date' => $schema->string()->required(),
        ];
    }
}
