<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    // Menampilkan halaman form login
    public function create()
    {
        return view('auth.login');
    }

    // Memproses login
    public function store(Request $request)
    {
        // 1. Validasi input
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // 2. Cek credential dengan Auth::attempt()
        if (Auth::attempt($credentials)) {
            // 3. Regenerate session untuk keamanan (mencegah session fixation)
            $request->session()->regenerate();

            // 4. Redirect ke halaman tujuan atau default ke /dashboard
            return redirect()->intended('/dashboard');
        }

        // 5. Jika gagal, kembalikan ke form dengan pesan error generik
        return back()->withErrors([
            'email' => 'Email atau password tidak sesuai.',
        ])->onlyInput('email');
    }

    // Memproses logout
    public function destroy(Request $request)
    {
        Auth::logout();

        // Hancurkan session dan buat token CSRF baru
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}