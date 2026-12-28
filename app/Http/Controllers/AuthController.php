<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    // Menampilkan halaman login pelanggan
    public function showLogin()
    {
        if (Auth::check()) {
            if (Auth::user()->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            return redirect()->route('menu.index');
        }

        return view('auth.login');
    }

    // Memproses login pelanggan
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (!Auth::attempt($credentials)) {
            return back()
                ->withErrors([
                    'email' => 'Email atau password salah.',
                ])
                ->onlyInput('email');
        }

        if (Auth::user()->role !== 'pelanggan') {
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()
                ->withErrors([
                    'email' => 'Akun ini bukan akun pelanggan.',
                ])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->route('menu.index')
            ->with('success', 'Login berhasil. Selamat berbelanja!');
    }

    // Menampilkan halaman registrasi
    public function showRegister()
    {
        if (Auth::check()) {
            return Auth::user()->role === 'admin'
                ? redirect()->route('admin.dashboard')
                : redirect()->route('menu.index');
        }

        return view('auth.register');
    }

    // Memproses registrasi pelanggan
    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => [
                'required',
                'confirmed',
                Password::min(8),
            ],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
            'role' => 'pelanggan',
        ]);

        Auth::login($user);

        $request->session()->regenerate();

        return redirect()->route('menu.index')
            ->with('success', 'Registrasi berhasil. Selamat datang!');
    }

    // Logout pelanggan
    public function logout(Request $request)
    {
        if (!Auth::check() || Auth::user()->role !== 'pelanggan') {
            return redirect()->route('pelanggan.login');
        }

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('pelanggan.login')
            ->with('success', 'Kamu berhasil logout.');
    }
}
