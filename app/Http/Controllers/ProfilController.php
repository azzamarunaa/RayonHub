<?php

namespace App\Http\Controllers;

use App\Models\Rayon;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProfilController extends Controller
{
    public function show()
    {
        $pembimbing = $this->pembimbing()->load('user');
        $rayons = Rayon::orderBy('nama')->get();
        $jabatans = config('rayonhub.jabatan', []);
        $jumlahSiswa = Siswa::where('rayon_id', $pembimbing->rayon_id)->aktif()->count();

        return view('profil.show', [
            'pembimbing' => $pembimbing,
            'rayons' => $rayons,
            'jabatans' => $jabatans,
            'jumlahSiswa' => $jumlahSiswa,
        ]);
    }

    public function update(Request $request)
    {
        $pembimbing = $this->pembimbing();

        $data = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:100'],
            'gelar' => ['nullable', 'string', 'max:50'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($pembimbing->user_id)],
            'no_telp' => ['nullable', 'regex:/^(\+?62|0)[0-9\s\-]{8,16}$/'],
            'rayon_id' => ['required', Rule::exists('rayons', 'id')],
            'jabatan' => ['required', Rule::in(config('rayonhub.jabatan', []))],
        ], [
            'no_telp.regex' => 'Format nomor telepon tidak valid (contoh: 0812 7834 2190).',
        ] + $this->pesan(), [
            'nama_lengkap' => 'Nama lengkap',
            'gelar' => 'Gelar',
            'email' => 'Email',
            'no_telp' => 'Nomor telepon',
            'rayon_id' => 'Rayon',
            'jabatan' => 'Jabatan',
        ]);

        $pembimbing->user->update([
            'name' => $data['nama_lengkap'],
            'email' => $data['email'],
        ]);

        $pembimbing->update([
            'nama_lengkap' => $data['nama_lengkap'],
            'gelar' => $data['gelar'] ?? null,
            'no_telp' => $data['no_telp'] ?? null,
            'rayon_id' => $data['rayon_id'],
            'jabatan' => $data['jabatan'],
        ]);

        return redirect()->route('profil.show')->with('success', 'Profil berhasil diperbarui.');
    }
}
