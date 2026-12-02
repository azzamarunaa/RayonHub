<?php

namespace App\Http\Controllers;

use App\Models\Aktivitas;
use App\Models\AreaPiket;
use App\Models\JadwalPiket;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

// Pembimbing mengatur jadwal piket mingguan.
class JadwalPiketController extends Controller
{
    public function index()
    {
        $rayon = $this->rayon();

        $jadwal = JadwalPiket::with(['siswa', 'area'])
            ->whereHas('siswa', function ($query) use ($rayon) {
                $query->where('rayon_id', $rayon->id);
            })
            ->get()
            ->groupBy('hari');

        $areas = AreaPiket::where('rayon_id', $rayon->id)->orderBy('id')->get();
        $siswas = Siswa::where('rayon_id', $rayon->id)->aktif()->orderBy('nama')->get(['id', 'nama', 'kelas']);
        $hari = config('rayonhub.hari_piket', []);

        return view('jadwal-piket.index', compact('jadwal', 'areas', 'siswas', 'hari'));
    }

    public function store(Request $request)
    {
        $rayonId = $this->rayon()->id;
        $daftarHari = config('rayonhub.hari_piket', []);

        $data = $request->validate([
            'hari' => ['required', Rule::in(array_keys($daftarHari))],
            'area_piket_id' => ['required', Rule::exists('area_pikets', 'id')->where('rayon_id', $rayonId)],
            'siswa_id' => ['required', 'array', 'min:1'],
            'siswa_id.*' => [Rule::exists('siswas', 'id')->where('rayon_id', $rayonId)->where('aktif', true)],
        ], [
            'siswa_id.required' => 'Pilih minimal satu siswa.',
            'siswa_id.min' => 'Pilih minimal satu siswa.',
        ] + $this->pesan(), [
            'hari' => 'Hari',
            'area_piket_id' => 'Area',
            'siswa_id' => 'Siswa',
        ]);

        $siswaDipilih = array_unique($data['siswa_id']);

        foreach ($siswaDipilih as $siswaId) {
            JadwalPiket::updateOrCreate(
                [
                    'siswa_id' => $siswaId,
                    'hari' => $data['hari'],
                ],
                [
                    'area_piket_id' => $data['area_piket_id'],
                ]
            );
        }

        $namaHari = $daftarHari[$data['hari']] ?? 'terpilih';
        Aktivitas::catat($rayonId, 'piket', 'Jadwal piket hari '.$namaHari.' diperbarui');

        return back()->with('success', 'Jadwal piket hari '.$namaHari.' disimpan ('.count($siswaDipilih).' siswa).');
    }

    public function destroy(JadwalPiket $jadwal)
    {
        abort_unless($jadwal->siswa->rayon_id === $this->rayon()->id, 403);
        $jadwal->delete();

        return back()->with('success', 'Siswa dihapus dari jadwal piket.');
    }
}
