<?php

namespace App\Services;

use thiagoalessio\TesseractOCR\TesseractOCR;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class OcrService
{
    public function extractText(string $imagePath): string
    {
        if (!file_exists($imagePath)) {
            throw new RuntimeException('File gambar tidak ditemukan.');
        }

        $processedPath = null;

        try {
            $processedPath = $this->preprocessImage($imagePath);

            $ocr = new TesseractOCR($processedPath);

            $tesseractPath = config('services.tesseract.path');
            $tessdataPath = config('services.tesseract.data_path');

            if ($tesseractPath) {
                $ocr->executable($tesseractPath);
            }

            if ($tessdataPath) {
                $ocr->tessdataDir($tessdataPath);
            }

            $text = $ocr
                ->lang('ind', 'eng')
                ->psm(6)
                ->run();

            $text = trim($text);

            if ($text === '') {
                throw new RuntimeException(
                    'Tidak ada teks yang berhasil dibaca.'
                );
            }

            return $text;

        } catch (\Throwable $e) {
            Log::error('FINEX OCR Error', [
                'message' => $e->getMessage(),
            ]);

            throw new RuntimeException(
                'Gagal membaca dokumen: ' . $e->getMessage(),
                0,
                $e
            );

        } finally {
            if ($processedPath && file_exists($processedPath)) {
                @unlink($processedPath);
            }
        }
    }

    private function preprocessImage(string $imagePath): string
    {
        $imageInfo = getimagesize($imagePath);

        if (!$imageInfo) {
            throw new RuntimeException('Format gambar tidak valid.');
        }

        $image = match ($imageInfo['mime']) {
            'image/jpeg' => imagecreatefromjpeg($imagePath),
            'image/png' => imagecreatefrompng($imagePath),
            'image/webp' => imagecreatefromwebp($imagePath),
            default => throw new RuntimeException(
                'Format gambar belum didukung.'
            ),
        };

        if (!$image) {
            throw new RuntimeException('Gagal memproses gambar.');
        }

        try {
            // Perbesar gambar kecil agar teks lebih mudah dibaca.
            $width = imagesx($image);
            $height = imagesy($image);

            if ($width < 1600) {
                $scale = 1600 / $width;

                $newImage = imagecreatetruecolor(
                    1600,
                    (int) ($height * $scale)
                );

                imagecopyresampled(
                    $newImage,
                    $image,
                    0, 0, 0, 0,
                    imagesx($newImage),
                    imagesy($newImage),
                    $width,
                    $height
                );

                imagedestroy($image);
                $image = $newImage;
            }

            // Grayscale.
            imagefilter($image, IMG_FILTER_GRAYSCALE);

            // Tingkatkan kontras.
            imagefilter($image, IMG_FILTER_CONTRAST, -30);

            // Simpan gambar sementara.
            $processedPath = tempnam(
                sys_get_temp_dir(),
                'finex_ocr_'
            ) . '.png';

            imagepng($image, $processedPath);

            return $processedPath;

        } finally {
            imagedestroy($image);
        }
    }
}
