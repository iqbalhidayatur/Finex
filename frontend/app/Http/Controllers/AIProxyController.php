<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AIProxyController extends Controller
{
    public function chat(Request $request)
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:10000'],
            'conversation_id' => ['nullable', 'string', 'max:36'],
        ]);

        $token = $request->session()->get('api_token');

        if (!$token) {
            return response()->json([
                'success' => false,
                'message' => 'Sesi login berakhir. Silakan login kembali.',
            ], 401);
        }

        try {
            $response = Http::timeout(120)
                ->withToken($token)
                ->acceptJson()
                ->post(
                    rtrim(config('services.backend.url'), '/') . '/ai/chat',
                    $validated
                );

            return response($response->body(), $response->status())
                ->header('Content-Type', 'application/json');
        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            return response()->json([
                'success' => false,
                'message' => 'FINEX AI tidak dapat terhubung ke backend.',
            ], 503);
        }
    }
}