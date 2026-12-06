<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AuthController extends Controller
{
    private const MAX_ATTEMPTS = 5;

    private const DECAY_SECONDS = 60;

    /**
     * Display the login page.
     */
    public function showLoginForm(): View
    {
        return view('auth.login');
    }

    /**
     * Handle a login attempt using full name and 4-digit PIN.
     */
    public function login(LoginRequest $request): RedirectResponse
    {
        $throttleKey = $request->throttleKey();

        if (RateLimiter::tooManyAttempts($throttleKey, self::MAX_ATTEMPTS)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            return back()
                ->withInput($request->only('nama_lengkap'))
                ->withErrors([
                    'auth' => "Terlalu banyak percobaan login. Silakan coba lagi dalam {$seconds} detik.",
                ]);
        }

        $namaLengkap = $request->normalizedNamaLengkap();
        $pin = $request->pinValue();

        $user = User::query()
            ->whereRaw('LOWER(nama_lengkap) = ?', [Str::lower($namaLengkap)])
            ->first();

        if (! $user || ! Hash::check($pin, $user->pin)) {
            RateLimiter::hit($throttleKey, self::DECAY_SECONDS);

            return back()
                ->withInput($request->only('nama_lengkap'))
                ->withErrors([
                    'auth' => 'Nama lengkap atau PIN yang Anda masukkan tidak sesuai.',
                ]);
        }

        RateLimiter::clear($throttleKey);

        Auth::login($user);
        $request->session()->regenerate();
        $request->session()->put('authenticated_user_id', $user->id);

        return redirect()
            ->intended(route('dashboard'))
            ->with('login_success', 'Login berhasil. Selamat datang kembali!');
    }

    /**
     * Log the user out and invalidate the current session.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('status', 'Anda berhasil keluar dari sistem.');
    }
}
