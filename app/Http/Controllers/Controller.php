<?php

namespace App\Http\Controllers;

use App\Models\Pembimbing;
use App\Models\Rayon;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

abstract class Controller
{
    private ?Pembimbing $pembimbingLogin = null;

    private ?Siswa $siswaLoginData = null;

    // Ambil data pembimbing yang sedang login.
    protected function pembimbing(): Pembimbing
    {
        if ($this->pembimbingLogin) {
            return $this->pembimbingLogin;
        }

        $user = Auth::user();

        if (! $user instanceof User) {
            abort(403);
        }

        $this->pembimbingLogin = $user->pembimbing()->with('rayon')->firstOrFail();

        return $this->pembimbingLogin;
    }

    // Ambil data siswa yang sedang login.
    protected function siswaLogin(): Siswa
    {
        if ($this->siswaLoginData) {
            return $this->siswaLoginData;
        }

        $user = Auth::user();

        if (! $user instanceof User) {
            abort(403);
        }

        $this->siswaLoginData = $user->siswa()->with('rayon')->firstOrFail();

        return $this->siswaLoginData;
    }

    protected function rayon(): Rayon
    {
        return $this->pembimbing()->rayon;
    }

    // Ubah string tanggal jadi objek Carbon. Kalau kosong/salah, pakai default.
    protected function parseTanggal(?string $nilai, ?Carbon $default = null): Carbon
    {
        $tanggalDefault = $default ?? today();

        if (! $nilai) {
            return $tanggalDefault;
        }

        try {
            return Carbon::parse($nilai)->startOfDay();
        } catch (\Throwable $e) {
            return $tanggalDefault;
        }
    }

    // Pesan validasi bahasa Indonesia yang sering dipakai.
    protected function pesan(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'required_if' => ':attribute wajib diisi.',
            'email' => 'Format email tidak valid.',
            'date' => ':attribute bukan tanggal yang valid.',
            'date_format' => 'Format :attribute tidak valid.',
            'max.string' => ':attribute maksimal :max karakter.',
            'in' => ':attribute tidak valid.',
            'exists' => ':attribute tidak valid.',
            'unique' => ':attribute sudah digunakan.',
            'regex' => 'Format :attribute tidak valid.',
            'after_or_equal' => ':attribute harus sama dengan atau setelah :date.',
            'mimes' => 'File harus berformat :values.',
            'file' => ':attribute harus berupa file.',
            'array' => ':attribute tidak valid.',
        ];
    }
}
