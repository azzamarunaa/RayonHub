<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class PasswordSiswaController extends Controller
{
    public function form()
    {
        $user = Auth::user();
        $siswa = $user instanceof User ? $user->siswa()->with('rayon')->first() : null;

        if (! ($user instanceof User) || ! $siswa) {
            Auth::logout();

            return redirect()->route('login')
                ->withErrors(['email' => 'Akun siswa tidak ditemukan. Silakan hubungi pembimbing atau Admin Rayon.']);
        }

        return view('siswa-portal.password', [
            'siswa' => $siswa,
            'wajib' => (bool) $user->must_change_password,
        ]);
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        $siswa = $user instanceof User ? $user->siswa()->first() : null;

        if (! ($user instanceof User) || ! $siswa) {
            Auth::logout();

            return redirect()->route('login')
                ->withErrors(['email' => 'Akun siswa tidak ditemukan. Silakan hubungi pembimbing atau Admin Rayon.']);
        }

        $data = $request->validate([
            'password_lama' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(6)],
        ], [
            'password_lama.required' => 'Password saat ini wajib diisi.',
            'password_lama.current_password' => 'Password saat ini salah.',
            'password.required' => 'Password baru wajib diisi.',
            'password.confirmed' => 'Konfirmasi password baru tidak sama.',
            'password.min' => 'Password baru minimal 6 karakter.',
        ]);

        if (strcasecmp($data['password'], (string) $siswa->nis) === 0) {
            return back()->withErrors(['password' => 'Password baru tidak boleh sama dengan NIS.']);
        }

        $user->update([
            'password' => $data['password'],
            'must_change_password' => false,
        ]);

        return redirect()->route('siswa.beranda')->with('success', 'Password berhasil diganti.');
    }
}
