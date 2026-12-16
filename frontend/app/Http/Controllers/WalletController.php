<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WalletController extends Controller
{
    private function apiUrl(): string
    {
        return rtrim(config('services.backend.url'), '/') . '/wallets';
    }

    private function getWallets()
    {
        try {
            $response = Http::timeout(10)
                ->acceptJson()
                ->withToken(session('api_token'))
                ->get($this->apiUrl());

            $response->throw();

            return collect($response->json());
        } catch (\Throwable $e) {
            Log::error('Gagal mengambil wallet dari backend', [
                'message' => $e->getMessage(),
                'user_id' => session('api_user.id'),
            ]);

            return collect();
        }
    }

    public function index(Request $request)
    {
        $allWallets = $this->getWallets();

        $wallets = $allWallets;

        if ($request->filled('search')) {
            $search = strtolower($request->search);

            $wallets = $wallets->filter(function ($wallet) use ($search) {
                return str_contains(strtolower($wallet['name'] ?? ''), $search)
                    || str_contains(strtolower($wallet['description'] ?? ''), $search);
            });
        }

        if ($request->filled('category') && $request->category !== 'All') {
            $wallets = $wallets->where('category', $request->category);
        }

        $categories = $allWallets
            ->pluck('category')
            ->filter()
            ->unique()
            ->sort()
            ->values();

        return view('management', compact('wallets', 'categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'limit' => ['nullable', 'numeric', 'min:0', 'max:9999999999999.99'],
            'category' => ['required', 'string', 'max:100'],
        ]);

        try {
            $response = Http::timeout(10)
                ->acceptJson()
                ->withToken(session('api_token'))
                ->post($this->apiUrl(), $validated);

            if ($response->failed()) {
                return back()
                    ->withInput()
                    ->withErrors($response->json('errors') ?? [
                        'wallet' => $response->json('message', 'Gagal menambahkan wallet.')
                    ]);
            }

            return redirect()
                ->route('wallets.index')
                ->with('success', 'Wallet berhasil ditambahkan.');
        } catch (\Throwable $e) {
            return back()
                ->withInput()
                ->withErrors(['wallet' => 'Tidak dapat terhubung ke server backend.']);
        }
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'limit' => ['nullable', 'numeric', 'min:0', 'max:9999999999999.99'],
            'category' => ['required', 'string', 'max:100'],
        ]);

        try {
            $response = Http::timeout(10)
                ->acceptJson()
                ->withToken(session('api_token'))
                ->put($this->apiUrl() . '/' . $id, $validated);

            if ($response->failed()) {
                return back()
                    ->withInput()
                    ->withErrors($response->json('errors') ?? [
                        'wallet' => $response->json('message', 'Gagal memperbarui wallet.')
                    ]);
            }

            return redirect()
                ->route('wallets.index')
                ->with('success', 'Wallet berhasil diperbarui.');
        } catch (\Throwable $e) {
            return back()
                ->withInput()
                ->withErrors(['wallet' => 'Tidak dapat terhubung ke server backend.']);
        }
    }

    public function destroy($id)
    {
        try {
            $response = Http::timeout(10)
                ->acceptJson()
                ->withToken(session('api_token'))
                ->delete($this->apiUrl() . '/' . $id);

            if ($response->failed()) {
                return back()->withErrors([
                    'wallet' => $response->json('message', 'Gagal menghapus wallet.')
                ]);
            }

            return redirect()
                ->route('wallets.index')
                ->with('success', 'Wallet berhasil dihapus.');
        } catch (\Throwable $e) {
            return back()->withErrors([
                'wallet' => 'Tidak dapat terhubung ke server backend.'
            ]);
        }
    }
}
