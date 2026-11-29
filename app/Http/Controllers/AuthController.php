<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

/**
 * Login hanya untuk admin. Tamu memesan villa tanpa akun.
 */
class AuthController extends Controller
{
    // Show Login Form
    public function showLogin()
    {
        // Admin yang sudah masuk tidak perlu mengisi form lagi
        if (Auth::user()?->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        return view('auth.login');
    }

    // Handle Login
    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ], [
            'email.required' => 'Email harus diisi',
            'email.email' => 'Format email tidak valid',
            'password.required' => 'Password harus diisi',
        ]);

        // Akun selain admin (termasuk akun pelanggan lama) tidak bisa masuk
        if (Auth::attempt([...$validated, 'role' => 'admin'], $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect()->route('admin.dashboard')
                ->with('success', 'Selamat datang Admin '.Auth::user()->name);
        }

        return back()->withErrors([
            'email' => 'Email atau password salah',
        ])->onlyInput('email');
    }

    // Handle Logout
    public function logout(Request $request)
    {
        Log::info('User logout', ['user_id' => Auth::id()]);

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah logout');
    }
}
