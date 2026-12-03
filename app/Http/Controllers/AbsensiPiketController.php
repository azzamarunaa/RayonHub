<?php

namespace App\Http\Controllers;

use App\Models\Aktivitas;
use App\Models\AreaPiket;
use App\Models\Piket;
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
            ->paginate(12)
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
        ]);
    }

    public function store(Request $request)
    {
        $rayon = $this->rayon();

        $data = $request->validate([
            'tanggal' => ['required', 'date'],
            'rows' => ['required', 'array'],
            'rows.*.status' => ['nullable', Rule::in(Piket::STATUS)],
        ], $this->pesan(), [
            'tanggal' => 'Tanggal',
        ]);

        $piketValid = Piket::whereDate('tanggal', $data['tanggal'])
            ->whereHas('siswa', function ($query) use ($rayon) {
                $query->where('rayon_id', $rayon->id);
            })
            ->whereIn('id', array_keys($data['rows']))
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->all();

        $jumlahDisimpan = 0;

        foreach ($data['rows'] as $piketId => $baris) {
            $piketId = (int) $piketId;
            $status = $baris['status'] ?? null;

            if (! in_array($piketId, $piketValid, true) || ! $status) {
                continue;
            }

            Piket::whereKey($piketId)->update(['status' => $status]);
            $jumlahDisimpan++;
        }

        if ($jumlahDisimpan > 0) {
            $tanggalLabel = $this->parseTanggal($data['tanggal'])->translatedFormat('d M Y');
            Aktivitas::catat($rayon->id, 'piket', 'Absensi piket '.$tanggalLabel.' berhasil disimpan');
        }

        $parameter = array_filter($request->only(['tanggal', 'q', 'area', 'page']));

        return redirect()
            ->route('absensi-piket.index', $parameter)
            ->with('success', 'Absensi piket berhasil disimpan. '.$jumlahDisimpan.' data diperbarui.');
    }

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

        $parameter = array_filter($request->only(['tanggal', 'area', 'q', 'page']));

        return redirect()->route('absensi-piket.index', $parameter);
    }
}