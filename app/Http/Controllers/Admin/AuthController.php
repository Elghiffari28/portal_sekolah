<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Http; // ← tambah ini

class AuthController extends Controller
{
    public function loginForm()
    {
        if (Auth::check()) return redirect()->route('admin.dashboard');
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        // ── Validasi Turnstile ────────────────────────────────────────────
        $turnstileResponse = $request->input('cf-turnstile-response');

        $verify = Http::asForm()->post('https://challenges.cloudflare.com/turnstile/v0/siteverify', [
            'secret'   => env('TURNSTILE_SECRET_KEY'),
            'response' => $turnstileResponse,
            'remoteip' => $request->ip(),
        ]);

        if (! $verify->json('success')) {
            return back()
                ->withErrors(['cf-turnstile-response' => 'Verifikasi Cloudflare gagal, coba lagi.'])
                ->withInput();
        }
        // ─────────────────────────────────────────────────────────────────

        // Cek rate limit
        $key = 'admin-login:' . strtolower($request->email) . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $menit = ceil(RateLimiter::availableIn($key) / 60);
            return back()
                ->withErrors(['email' => "Akun dikunci. Coba lagi dalam {$menit} menit."])
                ->withInput();
        }

        if (Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))) {
            $request->session()->regenerate();
            RateLimiter::clear($key);
            return redirect()->route('admin.dashboard');
        }

        RateLimiter::hit($key, 5 * 60);
        $sisa = 5 - RateLimiter::attempts($key);
        $pesanSisa = $sisa > 0 ? " Sisa percobaan: {$sisa}." : " Akun telah dikunci.";

        return back()
            ->withErrors(['email' => 'Email atau password salah.' . $pesanSisa])
            ->withInput();
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('admin.login');
    }
}
