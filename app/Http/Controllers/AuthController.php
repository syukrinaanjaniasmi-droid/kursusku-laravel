<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'login' => 'required',
            'password' => 'required',
        ], [
            'login.required' => 'Username atau email wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $login = $request->login;

        $user = User::where('email', $login)
            ->orWhere('username', $login)
            ->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()
                ->withErrors([
                    'login' => 'Username/email atau password salah.'
                ])
                ->withInput($request->only('login'));
        }

        Auth::login($user, $request->boolean('remember'));

        $request->session()->regenerate();

        AuditLog::log('login', 'Login ke sistem');

        return redirect()->route('dashboard')
            ->with('success', 'Login berhasil! Selamat datang.');
    }

    public function profile()
    {
        return view('auth.profile', [
            'user' => Auth::user()
        ]);
    }

    public function logout(Request $request)
    {
        // Harus sebelum Auth::logout(), supaya user masih diketahui
        AuditLog::log('logout', 'Logout dari sistem');

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Anda berhasil logout.');
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|min:8|confirmed',
        ], [
            'current_password.required' => 'Password saat ini wajib diisi.',
            'password.min' => 'Password baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors([
                'current_password' => 'Password saat ini salah.'
            ]);
        }

        $user->password = Hash::make($request->password);
        $user->save();

        AuditLog::log('change_password', 'Mengganti password');

        return back()->with('success', 'Password berhasil diperbarui.');
    }
}