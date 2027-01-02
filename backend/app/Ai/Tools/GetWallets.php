<?php

namespace App\Ai\Tools;

use App\Models\Wallet;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\Support\Facades\Auth;
use Laravel\Ai\Contracts\Tool;
use Laravel\Ai\Tools\Request;
use Stringable;

class GetWallets implements Tool
{
    public function description(): Stringable|string
    {
        return 'Mengambil daftar dompet milik pengguna beserta saldo aktual, total pemasukan, total pengeluaran, limit, dan sisa limit.';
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

        $wallets = Wallet::query()
            ->where('user_id', $userId)
            ->withSum([
                'transactions as total_income' => fn ($query) =>
                    $query->where('type', 'income'),
            ], 'amount')
            ->withSum([
                'transactions as total_outcome' => fn ($query) =>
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
                    'balance' => $income - $outcome,
                    'total_income' => $income,
                    'total_outcome' => $outcome,
                    'limit' => $limit,
                    'remaining_limit' => $limit !== null
                        ? max($limit - $outcome, 0)
                        : null,
                    'usage_percentage' => $limit !== null && $limit > 0
                        ? min(($outcome / $limit) * 100, 100)
                        : null,
                ];
            });

        return json_encode([
            'success' => true,
            'total_wallets' => $wallets->count(),
            'wallets' => $wallets,
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }

    public function schema(JsonSchema $schema): array
    {
        return [];
    }
}