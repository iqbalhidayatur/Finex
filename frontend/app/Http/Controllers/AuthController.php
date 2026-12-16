<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    private function backendUrl(): string
    {
        return rtrim(config('services.backend.url'), '/');
    }

    public function showLogin()
    {
        return view('login');
    }

    public function showRegister()
    {
        return view('register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        try {
            $response = Http::timeout(10)
                ->acceptJson()
                ->post($this->backendUrl() . '/register', [
                    ...$validated,
                    'password_confirmation' => $request->input('password_confirmation'),
                ]);

            if (!$response->successful()) {
                return back()
                    ->withErrors(
                        $response->json('errors') ?? [
                            'email' => [$response->json('message', 'Registration failed.')]
                        ]
                    )
                    ->withInput($request->only('name', 'email'));
            }

            $data = $response->json();

            $request->session()->regenerate();

            session([
                'api_token' => $data['token'],
                'api_user' => $data['user'],
            ]);

            return redirect()->route('dashboard');
        } catch (\Throwable $e) {
            return back()
                ->withErrors(['email' => 'Backend API tidak dapat dihubungi.'])
                ->withInput($request->only('name', 'email'));
        }
    }

    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        try {
            $response = Http::timeout(10)
                ->acceptJson()
                ->post($this->backendUrl() . '/login', $validated);

            if (!$response->successful()) {
                return back()
                    ->withErrors([
                        'email' => $response->json('message', 'Email atau password salah.')
                    ])
                    ->withInput($request->only('email'));
            }

            $data = $response->json();

            $request->session()->regenerate();

            session([
                'api_token' => $data['token'],
                'api_user' => $data['user'],
            ]);

            return redirect()->route('dashboard');
        } catch (\Throwable $e) {
            return back()
                ->withErrors(['email' => 'Backend API tidak dapat dihubungi.'])
                ->withInput($request->only('email'));
        }
    }

    public function logout(Request $request)
    {
        try {
            Http::timeout(10)
                ->acceptJson()
                ->withToken(session('api_token'))
                ->post($this->backendUrl() . '/logout');
        } catch (\Throwable $e) {
            // Session lokal tetap dihapus jika backend tidak tersedia.
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
