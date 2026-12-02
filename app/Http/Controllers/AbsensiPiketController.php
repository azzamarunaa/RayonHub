<?php

namespace App\Http\Controllers;

use App\Models\Aktivitas;
use App\Models\AreaPiket;
use App\Models\Piket;
use App\Models\Siswa;
use App\Models\VerifikasiArea;
use App\Services\PiketHarianService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AbsensiPiketController extends Controller
{
    public function index(Request $request, PiketHarianService $piketHarianService)
    {
        $rayon = $this->rayon();
        $tanggal = $this->parseTanggal($request->query('tanggal'));
        $areaId = $request->query('area');
        $cari = $request->query('q');

        // Pastikan data piket harian sudah dibuat dari jadwal mingguan.
        $piketHarianService->buat($rayon->id, $tanggal);

        $queryDasar = Piket::query()
            ->whereHas('siswa', function ($query) use ($rayon) {
                $query->where('rayon_id', $rayon->id);
            })
            ->whereDate('tanggal', $tanggal);

        if ($areaId) {
            $queryDasar->where('area_piket_id', $areaId);
        }

        $ringkasan = (clone $queryDasar)
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $totalPetugas = $ringkasan->sum();

        $jadwalQuery = (clone $queryDasar)->with(['siswa', 'area']);
        if ($cari) {
            $jadwalQuery->whereHas('siswa', function ($query) use ($cari) {
                $query->cari($cari);
            });
        }

        $jadwal = $jadwalQuery
            ->orderBy('area_piket_id')
            ->orderBy('id')
            ->paginate(5)
            ->withQueryString();

        $areas = AreaPiket::where('rayon_id', $rayon->id)->orderBy('id')->get();

        $verifikasi = VerifikasiArea::whereIn('area_piket_id', $areas->pluck('id'))
            ->whereDate('tanggal', $tanggal)
            ->get()
            ->keyBy('area_piket_id');

        $terverifikasi = $verifikasi->whereNotNull('diverifikasi_pada')->count();
        $totalArea = $areas->count();

        $persenArea = 0;
        if ($totalArea > 0) {
            $persenArea = round(($terverifikasi / $totalArea) * 100);
        }

        if ($persenArea >= 75) {
            $labelKebersihan = 'Baik';
        } elseif ($persenArea >= 50) {
            $labelKebersihan = 'Cukup';
        } else {
            $labelKebersihan = 'Kurang';
        }

        $siswas = Siswa::where('rayon_id', $rayon->id)
            ->aktif()
            ->orderBy('nama')
            ->get(['id', 'nama', 'kelas']);

        return view('absensi-piket.index', [
            'tanggal' => $tanggal,
            'areaId' => $areaId,
            'q' => $cari,
            'ringkasan' => $ringkasan,
            'totalPetugas' => $totalPetugas,
            'jadwal' => $jadwal,
            'areas' => $areas,
            'verifikasi' => $verifikasi,
            'terverifikasi' => $terverifikasi,
            'totalArea' => $totalArea,
            'persenArea' => $persenArea,
            'labelKebersihan' => $labelKebersihan,
            'siswas' => $siswas,
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request, false);

        $piket = Piket::updateOrCreate(
            [
                'siswa_id' => $data['siswa_id'],
                'tanggal' => $data['tanggal'],
            ],
            [
                'area_piket_id' => $data['area_piket_id'],
                'status' => 'terjadwal',
            ]
        );

        $piket->load('siswa');
        Aktivitas::catat($this->rayon()->id, 'piket', 'Jadwal piket '.$piket->siswa->nama.' ditambahkan');

        return redirect()->route('absensi-piket.index', ['tanggal' => $data['tanggal']])
            ->with('success', 'Jadwal piket berhasil ditambahkan.');
    }

    public function update(Request $request, Piket $piket)
    {
        $this->pastikanMilikRayon($piket);
        $data = $this->validasi($request, true);

        $piket->update($data);
        $piket->load('siswa');

        Aktivitas::catat($this->rayon()->id, 'piket', 'Jadwal piket '.$piket->siswa->nama.' diperbarui');

        return redirect()->route('absensi-piket.index', ['tanggal' => $data['tanggal']])
            ->with('success', 'Jadwal piket berhasil diperbarui.');
    }

    public function destroy(Piket $piket)
    {
        $this->pastikanMilikRayon($piket);
        $tanggal = $piket->tanggal->toDateString();
        $piket->delete();

        return redirect()->route('absensi-piket.index', ['tanggal' => $tanggal])
            ->with('success', 'Jadwal piket dihapus.');
    }

    // Centang atau batalkan verifikasi kebersihan area.
    public function verifikasi(Request $request, AreaPiket $area)
    {
        abort_unless($area->rayon_id === $this->rayon()->id, 403);
        $tanggal = $this->parseTanggal($request->input('tanggal'));

        $verifikasi = VerifikasiArea::firstOrCreate([
            'area_piket_id' => $area->id,
            'tanggal' => $tanggal->toDateString(),
        ]);

        $sudahDiverifikasi = $verifikasi->diverifikasi_pada !== null;
        $verifikasi->update([
            'diverifikasi_pada' => $sudahDiverifikasi ? null : now(),
        ]);

        $parameter = array_filter($request->only(['tanggal', 'areaId', 'q', 'page']));

        return redirect()->route('absensi-piket.index', $parameter);
    }

    private function validasi(Request $request, bool $denganStatus): array
    {
        $rayonId = $this->rayon()->id;

        $rules = [
            'siswa_id' => [
                'required',
                Rule::exists('siswas', 'id')->where('rayon_id', $rayonId),
            ],
            'area_piket_id' => [
                'required',
                Rule::exists('area_pikets', 'id')->where('rayon_id', $rayonId),
            ],
            'tanggal' => ['required', 'date'],
        ];

        if ($denganStatus) {
            $rules['status'] = ['required', Rule::in(Piket::STATUS)];
        }

        return $request->validate($rules, $this->pesan(), [
            'siswa_id' => 'Nama siswa',
            'area_piket_id' => 'Area',
            'tanggal' => 'Tanggal',
            'status' => 'Status',
        ]);
    }

    private function pastikanMilikRayon(Piket $piket): void
    {
        abort_unless($piket->siswa->rayon_id === $this->rayon()->id, 403);
    }
}
