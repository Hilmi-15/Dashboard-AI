<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->only('username', 'password');

        if (Auth::guard('admin')->attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/dashboard');
        }


        return back()->withErrors([
            'login' => 'Username atau Password salah',
        ]);

        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);
    }
    // Fungsi logout
    public function logout(Request $request)
    {
        Auth::logout(); // Logout user dari guard default

        // Hapus semua session
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Arahkan kembali ke halaman login
        return redirect('/login')->with('success', 'Anda telah logout.');
    }
}
