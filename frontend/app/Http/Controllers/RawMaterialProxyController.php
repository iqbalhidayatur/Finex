<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class RawMaterialProxyController extends Controller
{
    public function index(Request $request)
    {
        $token = $request->session()->get('api_token');

        if (!$token) {
            return response()->json([
                'success' => false,
                'message' => 'Sesi login berakhir. Silakan login kembali.',
            ], 401);
        }

        try {
            $response = Http::timeout(30)
                ->withToken($token)
                ->acceptJson()
                ->get(
                    rtrim(config('services.backend.url'), '/') . '/raw-materials'
                );

            return response($response->body(), $response->status())
                ->header('Content-Type', 'application/json');
        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak dapat terhubung ke backend.',
            ], 503);
        }
    }
}