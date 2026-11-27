<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Menampilkan halaman login
    public function showLogin()
    {
        if (Auth::check()) {
            return Auth::user()->role === 'admin'
                ? redirect()->route('admin.dashboard')
                : redirect()->route('kasir.dashboard');
        }

        return view('auth.login');
    }

    // Proses login
    public function login(Request $request)
    {
        // Validasi input
        $credentials = $request->validate([
            'login' => 'required|string',
            'password' => 'required|string',
        ]);

        $loginInput = trim($credentials['login']);
        $password = $credentials['password'];

        // Tentukan apakah input berupa email atau name/username
        $isEmail = filter_var($loginInput, FILTER_VALIDATE_EMAIL);

        $attemptSuccess = false;

        if ($isEmail) {
            $attemptSuccess = Auth::attempt([
                'email' => $loginInput,
                'password' => $password,
            ], $request->filled('remember'));
        } else {
            // Bisa login menggunakan username / nama (contoh: admin, kasir, Alinda)
            $attemptSuccess = Auth::attempt([
                'name' => $loginInput,
                'password' => $password,
            ], $request->filled('remember'));

            // Jika gagal dengan exact name, coba jika admin memasukkan 'admin' padahal emailnya admin@laundryalinda.com
            if (!$attemptSuccess && in_array(strtolower($loginInput), ['admin', 'kasir'])) {
                $attemptSuccess = Auth::attempt([
                    'email' => strtolower($loginInput) . '@laundryalinda.com',
                    'password' => $password,
                ], $request->filled('remember'));
            }
        }

        if ($attemptSuccess) {
            $request->session()->regenerate();

            $user = Auth::user();

            if ($user->role === 'admin') {
                return redirect()->intended(route('admin.dashboard'));
            }

            if ($user->role === 'kasir') {
                return redirect()->intended(route('kasir.dashboard'));
            }

            // Jika role tidak sesuai
            Auth::logout();
            return redirect()->route('login')->withErrors([
                'login' => 'Role akun tidak memiliki hak akses.',
            ]);
        }

        // Jika login gagal
        return back()->withErrors([
            'login' => 'Username/Email atau password salah.',
        ])->onlyInput('login');
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah berhasil keluar.');
    }
}
