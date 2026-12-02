<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\AkunSiswaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function lupaPassword()
    {
        return view('auth.lupa-password');
    }

    public function login(Request $request)
    {
        $data = $request->validate(
            [
                'email' => ['required', 'string'],
                'password' => ['required'],
            ],
            $this->pesan(),
            [
                'email' => 'Email atau NIS',
                'password' => 'Password',
            ]
        );

        // Pembimbing pakai email, siswa pakai NIS.
        $identitas = trim($data['email']);
        if (str_contains($identitas, '@')) {
            $emailLogin = $identitas;
        } else {
            $emailLogin = AkunSiswaService::emailDariNis($identitas);
        }

        $loginBerhasil = Auth::attempt([
            'email' => $emailLogin,
            'password' => $data['password'],
        ], $request->boolean('remember'));

        if (! $loginBerhasil) {
            return back()
                ->withErrors(['email' => 'Email/NIS atau password salah. Silakan hubungi Admin Rayon atau pembimbing jika mengalami masalah login.'])
                ->onlyInput('email');
        }

        $user = Auth::user();

        if (! $user instanceof User) {
            Auth::logout();

            return back()
                ->withErrors(['email' => 'Akun ini tidak aktif atau belum terdaftar. Silakan hubungi Admin Rayon.'])
                ->onlyInput('email');
        }

        // Pastikan akun masih aktif dan punya data sesuai role.
        $akunValid = false;
        if ($user->role === 'pembimbing') {
            $akunValid = $user->pembimbing !== null;
        } elseif ($user->role === 'siswa') {
            $akunValid = $user->siswa && $user->siswa->aktif;
        } elseif ($user->role === 'admin') {
            $akunValid = true;
        }

        if (! $akunValid) {
            Auth::logout();

            return back()
                ->withErrors(['email' => 'Akun ini tidak aktif atau belum terdaftar. Silakan hubungi Admin Rayon.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->intended(route($user->berandaRoute()));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
