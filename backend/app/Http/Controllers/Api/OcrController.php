<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\OcrService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Throwable;

class OcrController extends Controller
{
    public function scan(Request $request, OcrService $ocrService)
    {
        $validated = $request->validate([
            'file' => [
                'required',
                'file',
                'mimes:jpg,jpeg,png,webp',
                'max:10240',
            ],
        ]);

        try {
            $filePath = $validated['file']->getRealPath();

            $text = $ocrService->extractText($filePath);

            return response()->json([
                'success' => true,
                'message' => 'OCR berhasil membaca dokumen.',
                'text' => $text,
            ]);

        } catch (Throwable $e) {
            Log::error('FINEX OCR API Error', [
                'message' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal memproses dokumen.',
            ], 500);
        }
    }
}
