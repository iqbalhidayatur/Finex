<?php

namespace App\Http\Controllers;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class SettingsController extends Controller
{
    private const PROFILE_PATH = '/profile';
    private const PASSWORD_PATH = '/password';

    private function api(): PendingRequest
    {
        return Http::timeout(10)->acceptJson()->withToken(session('api_token'));
    }

    private function url(string $path): string
    {
        return rtrim(config('services.backend.url'), '/') . $path;
    }

    private function failed(Response $response, string $field)
    {
        if ($response->status() === 401) {
            session()->invalidate();

            return redirect()->route('login')
                ->withErrors(['email' => 'Sesi berakhir, silakan login lagi.']);
        }

        if (in_array($response->status(), [404, 405], true)) {
            return back()->withErrors([
                $field => 'Endpoint ini belum tersedia di backend API.',
            ]);
        }

        return back()->withErrors(
            $response->json('errors') ?? [$field => [$response->json('message', 'Permintaan gagal.')]]
        )->withInput($field === 'password' ? [] : request()->only('name', 'email'));
    }

    public function index()
    {
        return view('settings');
    }

    public function updateProfile(Request $request)
    {
        $data = $request->validate([
            'name'  => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
        ]);

        try {
            $response = $this->api()->put($this->url(self::PROFILE_PATH), $data);
        } catch (\Throwable $e) {
            return back()->withErrors(['email' => 'Backend API tidak dapat dihubungi.']);
        }

        if (!$response->successful()) {
            return $this->failed($response, 'email');
        }

        // Perbarui data user di session agar sidebar langsung ikut berubah.
        session(['api_user' => array_merge(
            session('api_user', []),
            $response->json('user') ?? $data
        )]);

        return back()->with('success', 'Profile berhasil diperbarui.');
    }

    public function updatePassword(Request $request)
    {
        $data = $request->validate([
            'current_password' => ['required', 'string'],
            'password'         => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        try {
            $response = $this->api()->put($this->url(self::PASSWORD_PATH), [
                ...$data,
                'password_confirmation' => $request->input('password_confirmation'),
            ]);
        } catch (\Throwable $e) {
            return back()->withErrors(['password' => 'Backend API tidak dapat dihubungi.']);
        }

        if (!$response->successful()) {
            return $this->failed($response, 'password');
        }

        return back()->with('success', 'Password berhasil diganti.');
    }
}
