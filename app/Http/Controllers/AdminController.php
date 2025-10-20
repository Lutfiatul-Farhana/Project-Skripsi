<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    function index()
    {
        $user = Auth::user(); // Ini akan menggunakan guard default, pastikan pengguna sudah login dengan guard 'web'

        if ($user) {
            // Jika menggunakan guard untuk guru
            if ($user->guard === 'guru') {
                return redirect()->route('admin.guru');
            } elseif ($user->role == 'akademik') {
                return view('dashboard.akademik');
            } elseif ($user->role == 'kepala_sekolah') {
                return view('dashboard.kepala_sekolah');
            }
        }
    }

    function akademik()
    {
        return view('dashboard');
    }

    function guru()
    {
        return view('dashboard');
    }

    function kepala_sekolah()
    {
        return view('dashboard');
    }

}
