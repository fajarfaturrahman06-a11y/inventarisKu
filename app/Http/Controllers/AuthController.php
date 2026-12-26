<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /** Tampilkan halaman login. */
    public function showLogin()
    {
        return view('auth.login');
    }

    /** Proses login: validasi, cek kredensial, buat sesi. */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Auth::attempt memeriksa email + password (hash) ke tabel users.
        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withErrors(['email' => 'Email atau password salah.'])
                ->onlyInput('email');
        }

        // Regenerasi ID sesi untuk mencegah session fixation.
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    /** Logout: hapus sesi dan token CSRF lama. */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
