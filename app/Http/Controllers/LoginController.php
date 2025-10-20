<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    public function index() 
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $credentials = $request->only('email', 'password');

        // Coba login dari tabel users (untuk role akademik/kepala sekolah)
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $user = Auth::user();

            if ($user->role === 'akademik' || $user->role === 'kepala_sekolah') {
                return redirect()->route('dashboard');
            }

            // Fallback jika role tidak sesuai
            return redirect()->route('dashboard');
        }

        // Jika gagal dari tabel users, coba dari tabel guru
        if (Auth::guard('guru')->attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('dashboard');
        }

        // Jika semua login gagal
        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    public function logout()
    {
        if (Auth::guard('guru')->check()) {
            Auth::guard('guru')->logout();
        } elseif (Auth::check()) {
            Auth::logout();
        }

        return redirect('/');
    }
}


