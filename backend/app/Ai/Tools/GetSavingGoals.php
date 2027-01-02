<?php

namespace App\Ai\Tools;

use App\Models\SavingGoal;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\Support\Facades\Auth;
use Laravel\Ai\Contracts\Tool;
use Laravel\Ai\Tools\Request;
use Stringable;

class GetSavingGoals implements Tool
{
    public function description(): Stringable|string
    {
        return 'Menampilkan target tabungan pengguna beserta nominal target, dana terkumpul, progres, sisa target, dan tanggal pencapaian.';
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

        $goals = SavingGoal::query()
            ->where('user_id', $userId)
            ->latest()
            ->get()
            ->map(function ($goal) {
                return [
                    'id' => $goal->id,
                    'name' => $goal->name,
                    'description' => $goal->description,
                    'target_amount' => (float) $goal->target_amount,
                    'saved_amount' => (float) $goal->saved_amount,
                    'remaining_amount' => $goal->remaining_amount,
                    'progress_percentage' => $goal->progress,
                    'target_date' => $goal->target_date?->format('Y-m-d'),
                    'is_completed' => (float) $goal->saved_amount >=
                        (float) $goal->target_amount,
                ];
            });

        return json_encode([
            'success' => true,
            'total_goals' => $goals->count(),
            'goals' => $goals,
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }

    public function schema(JsonSchema $schema): array
    {
        return [];
    }
}