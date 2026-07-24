<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Menampilkan form login admin
    public function loginForm()
    {
        // Jika sudah login, langsung tendang ke dashboard admin
        if(Auth::check()) {
            return redirect('/admin/pesanan');
        }
        return view('admin.login');
    }

    // Memproses data login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        // Cek kecocokan email dan password di database
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/admin/pesanan');
        }

        // Jika salah, kembali ke form login dengan pesan error
        return back()->withErrors([
            'email' => 'Email atau password salah, silakan coba lagi.',
        ]);
    }

    // Memproses logout admin
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect('/admin/login');
    }
}