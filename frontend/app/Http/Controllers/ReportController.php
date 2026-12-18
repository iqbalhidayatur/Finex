<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;
use App\Support\DummyTransactions;
use App\Exports\TransactionsExport;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{


    public function index()
    {
        try {
            $response = Http::timeout(10)
                ->acceptJson()
                ->withToken(session('api_token'))
                ->get(rtrim(config('services.backend.url'), '/') . '/transactions');

            $response->throw();

            $transactions = collect($response->json());
            $apiError = null;
        } catch (\Throwable $e) {
            $transactions = collect();
            $apiError = 'Gagal mengambil data transaksi dari backend.';
        }

        // Filter berdasarkan jenis transaksi
        if (request()->filled('type')) {
            $transactions = $transactions->where('type', request('type'));
        }

        // Filter berdasarkan tanggal
        if (request()->filled('start_date')) {
            $transactions = $transactions->where(
                'date',
                '>=',
                request('start_date')
            );
        }

        if (request()->filled('end_date')) {
            $transactions = $transactions->where(
                'date',
                '<=',
                request('end_date')
            );
        }

        // Filter berdasarkan nominal
        if (request()->filled('min_amount')) {
            $transactions = $transactions->where(
                'amount',
                '>=',
                (float) request('min_amount')
            );
        }

        if (request()->filled('max_amount')) {
            $transactions = $transactions->where(
                'amount',
                '<=',
                (float) request('max_amount')
            );
        }

        // Urutkan transaksi dari terbaru ke terlama
        $transactions = $transactions
            ->sortByDesc('date')
            ->sortByDesc('id')
            ->values();

        return view('report', [
            'transactions' => $transactions->all(),
            'apiError' => $apiError,
        ]);
    }



    public function update(\Illuminate\Http\Request $request, $id)
    {
        $validated = $request->validate([
            'date' => 'required|date',
            'description' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'type' => 'required|in:income,outcome',
            'amount' => 'required|numeric|min:0',
        ]);

        try {
            $response = Http::timeout(10)
                ->acceptJson()
                ->withToken(session('api_token'))
                ->put(
                    rtrim(config('services.backend.url'), '/') . '/transactions/' . $id,
                    $validated
                );

            $response->throw();

            return redirect('/report')
                ->with('success', 'Transaksi berhasil diperbarui.');
        } catch (\Throwable $e) {
            return redirect('/report')
                ->with('error', 'Gagal memperbarui transaksi.');
        }
    }

    public function destroy($id)
    {
        try {
            $response = Http::timeout(10)
                ->acceptJson()
                ->withToken(session('api_token'))
                ->delete(
                    rtrim(config('services.backend.url'), '/') . '/transactions/' . $id
                );

            $response->throw();

            return redirect('/report')
                ->with('success', 'Transaksi berhasil dihapus.');
        } catch (\Throwable $e) {
            return redirect('/report')
                ->with('error', 'Gagal menghapus transaksi.');
        }
    }


    public function export()
    {
        try {
            $response = Http::timeout(10)
                ->acceptJson()
                ->withToken(session('api_token'))
                ->get(rtrim(config('services.backend.url'), '/') . '/transactions');

            $response->throw();

            $transactions = collect($response->json());

            // Filter berdasarkan jenis transaksi
            if (request()->filled('type')) {
                $transactions = $transactions->where('type', request('type'));
            }

            // Filter berdasarkan tanggal
            if (request()->filled('start_date')) {
                $transactions = $transactions->where(
                    'date',
                    '>=',
                    request('start_date')
                );
            }

            if (request()->filled('end_date')) {
                $transactions = $transactions->where(
                    'date',
                    '<=',
                    request('end_date')
                );
            }

            // Filter berdasarkan nominal
            if (request()->filled('min_amount')) {
                $transactions = $transactions->where(
                    'amount',
                    '>=',
                    (float) request('min_amount')
                );
            }

            if (request()->filled('max_amount')) {
                $transactions = $transactions->where(
                    'amount',
                    '<=',
                    (float) request('max_amount')
                );
            }

            $transactions = $transactions
                ->sortByDesc('date')
                ->sortByDesc('id')
                ->values();

            return Excel::download(
                new TransactionsExport($transactions),
                'Finex-Report-' . now()->format('Y-m-d') . '.xlsx'
            );
        } catch (\Throwable $e) {
            \Log::error('FINEX REPORT EXPORT FAILED', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            return redirect('/report')
                ->with('error', 'Gagal mengekspor data transaksi.');
        }
    }
}
