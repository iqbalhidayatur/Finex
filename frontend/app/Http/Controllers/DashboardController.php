<?php

namespace App\Http\Controllers;

use App\Models\SavingGoal;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class DashboardController extends Controller
{
    private function getTransactions()
    {
        try {
            $response = Http::timeout(10)
                ->acceptJson()
                ->withToken(session('api_token'))
                ->get(rtrim(config('services.backend.url'), '/') . '/transactions');

            $response->throw();

            return collect($response->json());
        } catch (\Throwable $e) {
            Log::error('Gagal mengambil transaksi dashboard', [
                'message' => $e->getMessage(),
                'user_id' => session('api_user.id'),
            ]);

            return collect();
        }
    }

    private function getWallets()
    {
        try {
            $response = Http::timeout(10)
                ->acceptJson()
                ->withToken(session('api_token'))
                ->get(rtrim(config('services.backend.url'), '/') . '/wallets');

            $response->throw();

            return collect($response->json());
        } catch (\Throwable $e) {
            return collect();
        }
    }

    public function index()
    {
        $transactions = $this->getTransactions();
        $wallets = $this->getWallets();

        $totalBalance = $wallets->sum(function ($wallet) {
            return (float) ($wallet['balance'] ?? 0);
        });

        $activities = $transactions->take(5);

        $savingGoals = SavingGoal::where('user_id', session('api_user.id'))
            ->latest()
            ->get();

        return view('dashboard', compact(
            'activities',
            'transactions',
            'savingGoals',
            'wallets',
            'totalBalance'
        ));
    }

    public function analytics()
    {
        $transactions = $this->getTransactions();

        return view('analytics', compact('transactions'));
    }
}
