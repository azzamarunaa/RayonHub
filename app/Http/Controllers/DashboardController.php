<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Aktivitas;
use App\Models\Siswa;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $pembimbing = $this->pembimbing();
        $rayon = $pembimbing->rayon;

        $totalSiswa = Siswa::where('rayon_id', $rayon->id)->aktif()->count();

        $absensiHariIni = Absensi::with('siswa')
            ->untukRayon($rayon->id)
            ->whereDate('tanggal', today())
            ->get();

        $hadir = $absensiHariIni->where('status', 'hadir')->count();
        $sakit = $absensiHariIni->where('status', 'sakit')->count();
        $izin = $absensiHariIni->where('status', 'izin')->count();
        $alpa = $absensiHariIni->where('status', 'alpa')->count();
        $terlambat = $absensiHariIni->where('status', 'terlambat')->count();
        $tidakHadir = $sakit + $izin + $alpa;

        $persenHadir = 0;
        if ($totalSiswa > 0) {
            $persenHadir = round(($hadir / $totalSiswa) * 100, 1);
        }

        $terlambatKemarin = Absensi::untukRayon($rayon->id)
            ->whereDate('tanggal', today()->subDay())
            ->where('status', 'terlambat')
            ->count();
        $selisihTerlambat = $terlambat - $terlambatKemarin;
        $terakhirDiperbarui = $absensiHariIni->max('updated_at');

        // Pilihan minggu untuk grafik.
        $minggu = $request->query('minggu') === 'lalu' ? 'lalu' : 'ini';
        $awalMinggu = today()->startOfWeek();
        if ($minggu === 'lalu') {
            $awalMinggu = $awalMinggu->subWeek();
        }
        $akhirMinggu = $awalMinggu->copy()->addDays(5);

        $absensiMingguIni = Absensi::untukRayon($rayon->id)
            ->whereBetween('tanggal', [$awalMinggu->toDateString(), $akhirMinggu->toDateString()])
            ->whereIn('status', ['hadir', 'terlambat'])
            ->get();

        $dataPerHari = [];
        foreach ($absensiMingguIni as $absen) {
            $tanggalKey = $absen->tanggal->toDateString();
            if (! isset($dataPerHari[$tanggalKey])) {
                $dataPerHari[$tanggalKey] = [];
            }
            $dataPerHari[$tanggalKey][] = $absen;
        }

        $labelHari = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
        $grafik = collect();
        for ($i = 0; $i < 6; $i++) {
            $tanggal = $awalMinggu->copy()->addDays($i)->toDateString();
            $dataHari = collect($dataPerHari[$tanggal] ?? []);

            $grafik->push([
                'label' => $labelHari[$i],
                'hadir' => $dataHari->where('status', 'hadir')->count(),
                'terlambat' => $dataHari->where('status', 'terlambat')->count(),
            ]);
        }

        $siswaTerlambat = $absensiHariIni
            ->where('status', 'terlambat')
            ->sortByDesc('menit_terlambat')
            ->values();

        $aktivitas = Aktivitas::where('rayon_id', $rayon->id)
            ->latest()
            ->take(5)
            ->get();

        $jam = now()->hour;
        if ($jam < 11) {
            $sapaan = 'Selamat pagi';
        } elseif ($jam < 15) {
            $sapaan = 'Selamat siang';
        } elseif ($jam < 18) {
            $sapaan = 'Selamat sore';
        } else {
            $sapaan = 'Selamat malam';
        }

        return view('dashboard.index', compact(
            'pembimbing',
            'rayon',
            'totalSiswa',
            'hadir',
            'tidakHadir',
            'sakit',
            'izin',
            'alpa',
            'terlambat',
            'persenHadir',
            'selisihTerlambat',
            'terakhirDiperbarui',
            'grafik',
            'minggu',
            'siswaTerlambat',
            'aktivitas',
            'sapaan'
        ));
    }

    // Download laporan absensi hari ini dalam bentuk PDF.
    public function laporan()
    {
        $rayon = $this->rayon();
        $rows = Absensi::with('siswa')
            ->untukRayon($rayon->id)
            ->whereDate('tanggal', today())
            ->get()
            ->sortBy(function ($absen) {
                return $absen->siswa->nama;
            })
            ->values();

        $pdf = Pdf::loadView('pdf.laporan-harian', [
            'rayon' => $rayon,
            'tanggal' => today(),
            'rows' => $rows,
        ]);

        return $pdf->download('laporan-absensi-'.today()->toDateString().'.pdf');
    }
}
