<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
//use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard(){
        return view('dashboard');
    }

     // tampilkan halaman login
    public function loginForm()
    {
        return view('login');
    }

     // proses login
    public function login(Request $request)
    {
        // validasi input
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        // cek login
        if (Auth::attempt($request->only('email', 'password'))) {
            // kalau berhasil
            return redirect('/')->with('success', 'Login berhasil');
        }

        // kalau gagal
        return back()->with('error', 'Email atau password salah');
    }

    // logout
    public function logout(Request $request)
    {
        Auth::logout();

        // hapus session
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login_admin');
    }
}
