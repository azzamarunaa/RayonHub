<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Rayon;
use App\Models\Siswa;
use App\Services\AkunSiswaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class SiswaController extends Controller
{
    public function index(Request $request)
    {
        $cari = $request->query('q');
        $rayonId = $request->query('rayon');

        $status = $request->query('status');
        if (! in_array($status, ['aktif', 'nonaktif'], true)) {
            $status = null;
        }

        $siswas = Siswa::with(['rayon', 'user:id,must_change_password'])
            ->cari($cari)
            ->when($rayonId, function ($query) use ($rayonId) {
                $query->where('rayon_id', $rayonId);
            })
            ->when($status, function ($query) use ($status) {
                $query->where('aktif', $status === 'aktif');
            })
            ->orderBy('nama')
            ->paginate(15)
            ->withQueryString();

        $rayons = Rayon::orderBy('nama')->get();

        return view('admin.siswa', [
            'siswas' => $siswas,
            'rayons' => $rayons,
            'q' => $cari,
            'rayonId' => $rayonId,
            'status' => $status,
        ]);
    }

    public function store(Request $request, AkunSiswaService $akunService)
    {
        $data = $this->validasi($request);
        $data['aktif'] = true;

        $siswa = Siswa::create($data);
        $akunService->buat($siswa);

        return back()->with('success', 'Siswa '.$siswa->nama.' ditambahkan. Login dengan NIS '.$siswa->nis.', password awal = NIS.');
    }

    public function update(Request $request, Siswa $siswa, AkunSiswaService $akunService)
    {
        $data = $this->validasi($request, $siswa);
        $data['aktif'] = $request->boolean('aktif');

        $siswa->update($data);
        $akunService->sinkron($siswa->refresh());

        return back()->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function reset(Siswa $siswa, AkunSiswaService $akunService)
    {
        $akunService->buat($siswa);

        return back()->with('success', 'Password '.$siswa->nama.' dikembalikan ke NIS ('.$siswa->nis.'). Siswa wajib menggantinya saat login.');
    }

    // Hapus siswa beserta akun dan riwayatnya.
    public function destroy(Siswa $siswa)
    {
        $nama = $siswa->nama;

        DB::transaction(function () use ($siswa) {
            $user = $siswa->user;
            $siswa->delete();
            if ($user) {
                $user->delete();
            }
        });

        return back()->with('success', 'Siswa '.$nama.' beserta akun dan seluruh riwayatnya dihapus permanen.');
    }

    private function validasi(Request $request, ?Siswa $siswa = null): array
    {
        $data = $request->validate([
            'rayon_id' => ['required', Rule::exists('rayons', 'id')],
            'nis' => ['required', 'string', 'max:20', 'regex:/^[A-Za-z0-9\-\.\/]+$/', Rule::unique('siswas', 'nis')->ignore($siswa?->id)],
            'nama' => ['required', 'string', 'max:100'],
            'kelas' => ['required', 'string', 'max:20'],
            'jurusan' => ['nullable', 'string', 'max:50'],
        ], [
            'nis.unique' => 'NIS sudah terdaftar.',
            'nis.regex' => 'NIS hanya boleh berisi huruf, angka, dan tanda - . /',
        ] + $this->pesan(), [
            'rayon_id' => 'Rayon',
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
}
