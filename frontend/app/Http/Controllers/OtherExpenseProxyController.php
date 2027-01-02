<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\ConnectionException;

class OtherExpenseProxyController extends Controller
{
    private function backend(Request $request)
    {
        $token = $request->session()->get('api_token');

        if (!$token) {
            return null;
        }

        return Http::timeout(30)
            ->withToken($token)
            ->acceptJson();
    }

    public function index(Request $request)
    {
        return $this->forward($request, 'GET', '/other-expenses');
    }

    public function store(Request $request)
    {
        return $this->forward($request, 'POST', '/other-expenses', $request->all());
    }

    public function show(Request $request, $id)
    {
        return $this->forward($request, 'GET', "/other-expenses/{$id}");
    }

    public function update(Request $request, $id)
    {
        return $this->forward($request, 'PUT', "/other-expenses/{$id}", $request->all());
    }

    public function destroy(Request $request, $id)
    {
        return $this->forward($request, 'DELETE', "/other-expenses/{$id}");
    }

    private function forward(Request $request, string $method, string $endpoint, array $data = [])
    {
        $http = $this->backend($request);

        if (!$http) {
            return response()->json([
                'success' => false,
                'message' => 'Sesi login berakhir. Silakan login kembali.',
            ], 401);
        }

        try {
            $url = rtrim(config('services.backend.url'), '/') . $endpoint;

            $response = $http->send($method, $url, [
                'json' => $data,
            ]);

            return response($response->body(), $response->status())
                ->header('Content-Type', 'application/json');

        } catch (ConnectionException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak dapat terhubung ke backend.',
            ], 503);
        }
    }
}