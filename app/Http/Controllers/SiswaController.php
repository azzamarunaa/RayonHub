<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Services\AkunSiswaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class SiswaController extends Controller
{
    // Tambah siswa manual oleh pembimbing.
    public function store(Request $request, AkunSiswaService $akun)
    {
        $data = $this->validasi($request);
        $data['rayon_id'] = $this->rayon()->id;
        $data['aktif'] = true;

        $siswa = Siswa::create($data);
        $akun->buat($siswa);

        return back()->with('success', 'Siswa '.$siswa->nama.' ditambahkan. Login dengan NIS '.$siswa->nis.', password awal = NIS (wajib diganti saat login pertama).');
    }

    public function update(Request $request, Siswa $siswa, AkunSiswaService $akun)
    {
        $this->pastikanMilikRayon($siswa);
        $data = $this->validasi($request, $siswa);

        $siswa->update($data);
        $akun->sinkron($siswa->refresh());

        return back()->with('success', 'Data siswa berhasil diperbarui.');
    }

    // Nonaktifkan siswa, tapi riwayatnya tetap ada.
    public function nonaktif(Siswa $siswa)
    {
        $this->pastikanMilikRayon($siswa);
        $siswa->update(['aktif' => false]);

        return back()->with('success', 'Siswa '.$siswa->nama.' dinonaktifkan. Riwayat absensinya tetap tersimpan dan akunnya tidak bisa login.');
    }

    // Hapus siswa beserta akun user-nya.
    public function destroy(Siswa $siswa)
    {
        $this->pastikanMilikRayon($siswa);
        $namaSiswa = $siswa->nama;

        DB::transaction(function () use ($siswa) {
            $user = $siswa->user;
            $siswa->delete();
            if ($user) {
                $user->delete();
            }
        });

        return back()->with('success', 'Akun siswa '.$namaSiswa.' beserta seluruh riwayatnya dihapus permanen.');
    }

    private function validasi(Request $request, ?Siswa $siswa = null): array
    {
        $data = $request->validate([
            'nis' => [
                'required',
                'string',
                'max:20',
                'regex:/^[A-Za-z0-9\-\.\/]+$/',
                Rule::unique('siswas', 'nis')->ignore($siswa?->id),
            ],
            'nama' => ['required', 'string', 'max:100'],
            'kelas' => ['required', 'string', 'max:20'],
            'jurusan' => ['nullable', 'string', 'max:50'],
        ], [
            'nis.unique' => 'NIS sudah terdaftar (mungkin pada siswa yang dinonaktifkan).',
            'nis.regex' => 'NIS hanya boleh berisi huruf, angka, dan tanda - . /',
        ] + $this->pesan(), [
            'nis' => 'NIS',
            'nama' => 'Nama siswa',
            'kelas' => 'Kelas',
            'jurusan' => 'Jurusan',
        ]);

        $data['nis'] = trim($data['nis']);
        $data['nama'] = trim($data['nama']);
        $data['kelas'] = trim($data['kelas']);

        $jurusan = trim($data['jurusan'] ?? '');
        if ($jurusan === '') {
            $jurusan = strtok($data['kelas'], ' ');
        }
        $data['jurusan'] = $jurusan;

        return $data;
    }

    private function pastikanMilikRayon(Siswa $siswa): void
    {
        abort_unless($siswa->rayon_id === $this->rayon()->id, 403);
    }
}
