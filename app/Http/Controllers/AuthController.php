<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{
    // Show Register Form
    public function showRegister()
    {
        return view('auth.register');
    }

    // Handle Register
    public function register(Request $request)
{
    try {
        // Validate input
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'phone' => 'required|string|max:15',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'name.required' => 'Nama lengkap harus diisi',
            'email.required' => 'Email harus diisi',
            'email.unique' => 'Email sudah terdaftar',
            'phone.required' => 'Nomor telepon harus diisi',
            'password.required' => 'Password harus diisi',
            'password.min' => 'Password minimal 8 karakter',
            'password.confirmed' => 'Konfirmasi password tidak cocok',
        ]);

        // Determine role (hardcode admin emails)
        $adminEmails = ['admin@balivilla.com', 'admin@example.com'];
        $role = in_array($validated['email'], $adminEmails) ? 'admin' : 'customer';

        // Create user
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'password' => Hash::make($validated['password']),
            'role' => $role,
            'email_verified_at' => now(),
        ]);

        Log::info('User created successfully', ['user_id' => $user->id, 'role' => $role]);

        return redirect('/login')->with('success', 'Pendaftaran berhasil! Silakan login dengan akun Anda.');

    } catch (\Illuminate\Validation\ValidationException $e) {
        Log::warning('Registration validation failed', ['errors' => $e->errors()]);
        return back()->withErrors($e->errors())->withInput();
    } catch (\Exception $e) {
        Log::error('Registration error', ['error' => $e->getMessage()]);
        return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage())->withInput();
    }
}
    // Show Login Form
    public function showLogin()
    {
        return view('auth.login');
    }

    // Handle Login
    public function login(Request $request)
{
    try {
        // Validate input
        $validated = $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ], [
            'email.required' => 'Email harus diisi',
            'password.required' => 'Password harus diisi',
        ]);

        // Attempt login
        if (Auth::attempt($validated, $request->boolean('remember'))) {
            // Login successful
            $request->session()->regenerate();
            
            $user = Auth::user();
            
            // Redirect berdasarkan role
            if ($user->role === 'admin') {
                return redirect('/admin/dashboard')->with('success', 'Selamat datang Admin ' . $user->name);
            } else {
                return redirect('/')->with('success', 'Selamat datang ' . $user->name);
            }
        }

        // Login failed
        return back()->withErrors([
            'email' => 'Email atau password salah',
        ])->onlyInput('email');

    } catch (\Exception $e) {
        Log::error('Login error', ['error' => $e->getMessage()]);
        return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
    }
}

    // Handle Logout
    public function logout(Request $request)
    {
        try {
            Log::info('User logout', ['user_id' => Auth::id()]);
            
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            
            return redirect('/')->with('success', 'Anda telah logout');
        } catch (\Exception $e) {
            Log::error('Logout error', ['error' => $e->getMessage()]);
            return redirect('/')->with('error', 'Terjadi kesalahan saat logout');
        }
    }
}