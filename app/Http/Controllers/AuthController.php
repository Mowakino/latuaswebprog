<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Menampilkan halaman Login
    public function loginView() {
        return view('auth.login');
    }

    // Proses Login
    public function loginStore(Request $request) {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // Cek Role setelah login
            if (Auth::user()->role === 'admin') {
                return redirect()->intended('/admin/dashboard');
            }
            return redirect()->intended('/');
        }

        return back()->with('loginError', 'Email atau password salah!');
    }

    // Menampilkan halaman Register
    public function registerView() {
        return view('auth.register');
    }

    // Proses Register
    public function registerStore(Request $request) {
        $validated = $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|unique:users',
            'phone' => 'required',
            'password' => 'required|min:5|confirmed',
        ]);

        $validated['password'] = Hash::make($validated['password']);

        // Paksa role menjadi 'user' untuk pendaftaran publik
        $validated['role'] = 'user';

        User::create($validated);

        // Pastikan redirect ke route yang benar (panggil nama route-nya)
        return redirect()->route('login')->with('success', 'Registrasi berhasil! Silakan Login.');
    }

    // Logout
    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
