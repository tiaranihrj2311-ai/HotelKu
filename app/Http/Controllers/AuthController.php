<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User; // Pastikan ini dipanggil

class AuthController extends Controller
{
    // =====================================
    // FITUR LOGIN
    // =====================================
    public function showLogin()
    {
        return view('auth.login');
    }

    public function prosesLogin(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            
            // CEK ROLE: Pisahkan arah tujuan Admin dan Tamu
            if (Auth::user()->role === 'admin') {
                return redirect()->intended('/admin/dashboard')->with('success', 'Selamat datang kembali, Admin!');
            } else {
                return redirect()->intended('/kamar')->with('success', 'Berhasil login! Silakan pesan kamar Anda.');
            }
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    // =====================================
    // FITUR REGISTER (TAMU BARU)
    // =====================================
    public function showRegister()
    {
        return view('auth.register');
    }

    public function prosesRegister(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6'
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => 'tamu' // Otomatis diset sebagai tamu
        ]);

        return redirect('/login')->with('success', 'Registrasi berhasil! Silakan login untuk memesan kamar.');
    }

    // =====================================
    // FITUR LOGOUT
    // =====================================
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect('/login')->with('success', 'Anda berhasil logout.');
    }
}