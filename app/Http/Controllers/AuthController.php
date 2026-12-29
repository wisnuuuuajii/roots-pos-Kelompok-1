<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            if (!$user->status_aktif) {
                Auth::logout();
                return back()->withErrors([
                    'email' => 'Akun Anda berstatus nonaktif. Hubungi Admin.',
                ])->onlyInput('email');
            }

            $request->session()->regenerate();

            // Arahkan otomatis sesuai role
            return match ($user->role) {
                'super_admin', 'admin' => redirect()->route('admin.users.index'),
                'owner' => redirect()->route('owner.dashboard'),
                'kasir' => redirect()->route('kasir.pos'),
            };
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}