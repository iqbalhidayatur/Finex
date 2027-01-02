<?php

namespace App\Ai\Tools;

use App\Models\Transaction;
use App\Models\Wallet;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Laravel\Ai\Contracts\Tool;
use Laravel\Ai\Tools\Request;
use Stringable;

class GetTransactions implements Tool
{
    public function description(): Stringable|string
    {
        return 'Menampilkan riwayat transaksi pengguna FINEX berdasarkan dompet, jenis transaksi, kategori, dan periode tanggal.';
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
                'nullable',
                'integer',
                Rule::exists('wallets', 'id')
                    ->where('user_id', $userId),
            ],
            'type' => [
                'nullable',
                Rule::in(['income', 'expense']),
            ],
            'category' => ['nullable', 'string', 'max:255'],
            'date_from' => ['nullable', 'date'],
            'date_to' => [
                'nullable',
                'date',
                'after_or_equal:date_from',
            ],
            'limit' => ['nullable', 'integer', 'min:1', 'max:50'],
        ]);

        $query = Transaction::query()
            ->where('user_id', $userId)
            ->with('wallet:id,name');

        if (!empty($validated['wallet_id'])) {
            $query->where('wallet_id', $validated['wallet_id']);
        }

        if (!empty($validated['type'])) {
            $query->where('type', $validated['type']);
        }

        if (!empty($validated['category'])) {
            $query->where(
                'category',
                'like',
                '%' . $validated['category'] . '%'
            );
        }

        if (!empty($validated['date_from'])) {
            $query->whereDate(
                'transaction_date',
                '>=',
                $validated['date_from']
            );
        }

        if (!empty($validated['date_to'])) {
            $query->whereDate(
                'transaction_date',
                '<=',
                $validated['date_to']
            );
        }

        $summary = (clone $query)
            ->selectRaw("
                COUNT(*) as total_transactions,
                COALESCE(SUM(CASE WHEN type = 'income' THEN amount ELSE 0 END), 0) as total_income,
                COALESCE(SUM(CASE WHEN type = 'expense' THEN amount ELSE 0 END), 0) as total_expense
            ")
            ->first();

        $transactions = (clone $query)
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->limit($validated['limit'] ?? 20)
            ->get()
            ->map(function ($transaction) {
                return [
                    'id' => $transaction->id,
                    'wallet_id' => $transaction->wallet_id,
                    'wallet_name' => $transaction->wallet?->name,
                    'type' => $transaction->type,
                    'amount' => (float) $transaction->amount,
                    'category' => $transaction->category,
                    'description' => $transaction->description,
                    'transaction_date' => $transaction->transaction_date
                        ->format('Y-m-d H:i:s'),
                ];
            });

        return json_encode([
            'success' => true,
            'filters' => [
                'wallet_id' => $validated['wallet_id'] ?? null,
                'type' => $validated['type'] ?? null,
                'category' => $validated['category'] ?? null,
                'date_from' => $validated['date_from'] ?? null,
                'date_to' => $validated['date_to'] ?? null,
            ],
            'summary' => [
                'total_transactions' => (int) $summary->total_transactions,
                'total_income' => (float) $summary->total_income,
                'total_expense' => (float) $summary->total_expense,
            ],
            'displayed_transactions' => $transactions->count(),
            'transactions' => $transactions,
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'wallet_id' => $schema->integer()->nullable(),
            'type' => $schema->string()
                ->enum(['income', 'expense'])
                ->nullable(),
            'category' => $schema->string()->nullable(),
            'date_from' => $schema->string()->nullable(),
            'date_to' => $schema->string()->nullable(),
            'limit' => $schema->integer()->nullable(),
        ];
    }
}