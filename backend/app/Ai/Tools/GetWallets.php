<?php

namespace App\Ai\Tools;

use App\Models\Wallet;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Ai\Contracts\Tool;
use Laravel\Ai\Tools\Request;
use Stringable;

class GetWallets implements Tool
{
    public function description(): Stringable|string
    {
        return 'Mengambil daftar seluruh dompet beserta saldo realtime, kategori, dan deskripsinya dari database FINEX.';
    }

    public function handle(Request $request): Stringable|string
    {
        $wallets = Wallet::query()
            ->latest()
            ->get([
                'id',
                'name',
                'description',
                'budget',
                'category',
            ]);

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
