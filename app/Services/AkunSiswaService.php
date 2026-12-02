<?php

namespace App\Services;

use App\Models\Siswa;
use App\Models\User;

// Service ini mengurus akun login siswa.
// Username login = NIS, password awal juga = NIS.
class AkunSiswaService
{
    // Ubah NIS menjadi email dummy agar bisa dipakai sistem login Laravel.
    public static function emailDariNis(string $nis): string
    {
        $nisBersih = preg_replace('/[^A-Za-z0-9]/', '', $nis);

        return strtolower($nisBersih).'@siswa.rayonhub.local';
    }

    // Buat akun baru, atau reset akun yang sudah ada.
    public function buat(Siswa $siswa): User
    {
        $emailLogin = self::emailDariNis($siswa->nis);

        $user = User::updateOrCreate(
            ['email' => $emailLogin],
            [
                'name' => $siswa->nama,
                'password' => $siswa->nis,
                'role' => 'siswa',
                'must_change_password' => true,
            ]
        );

        // Simpan relasi user_id ke tabel siswa jika belum sama.
        if ($siswa->user_id !== $user->id) {
            $siswa->update(['user_id' => $user->id]);
        }

        return $user;
    }

    // Jika data siswa berubah, data akun login ikut disesuaikan.
    public function sinkron(Siswa $siswa): void
    {
        $user = $siswa->user;
        if (! $user) {
            return;
        }

        $dataUpdate = [
            'email' => self::emailDariNis($siswa->nis),
            'name' => $siswa->nama,
        ];

        // Kalau siswa belum ganti password, password awal ikut NIS terbaru.
        if ($user->must_change_password) {
            $dataUpdate['password'] = $siswa->nis;
        }

        $user->update($dataUpdate);
    }
}
