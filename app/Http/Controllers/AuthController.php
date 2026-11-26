<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User; // Wajib ditambahkan agar bisa memanggil tabel users

class AuthController extends Controller
{
    public function showLoginForm()
    {
        // Jika user sudah login, langsung arahkan ke dashboard
        if (Auth::check()) {
            return redirect()->intended('/dashboard');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        // 1. CARI PENGGUNA BERDASARKAN USERNAME
        $user = User::where('username', $request->username)->first();

        // 2. BLOKIR JIKA STATUSNYA NONAKTIF
        if ($user && $user->status === 'nonaktif') {
            return back()->withErrors([
                'username' => 'Akses ditolak! Akun Anda telah dinonaktifkan oleh Administrator.'
            ])->onlyInput('username');
        }

        $remember = $request->has('remember'); // Cek opsi "Ingat Saya"

        // 3. JIKA STATUS AMAN (AKTIF), LANJUTKAN PROSES LOGIN SEPERTI BIASA
        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();
            return redirect()->intended('/dashboard');
        }

        return back()->withErrors([
            'username' => 'Username atau password salah.',
        ])->onlyInput('username');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}