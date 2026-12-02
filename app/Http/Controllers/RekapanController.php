<?php

namespace App\Http\Controllers;

use App\Exports\RekapanExport;
use App\Models\Absensi;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class RekapanController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'dari' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date', 'after_or_equal:dari'],
        ], $this->pesan(), [
            'dari' => 'Tanggal awal',
            'sampai' => 'Tanggal akhir',
        ]);

        $rayon = $this->rayon();
        $dari = $this->parseTanggal($request->query('dari'), today()->startOfMonth());
        $sampai = $this->parseTanggal($request->query('sampai'), today());
        $cari = $request->query('q');
        $kelas = $request->query('kelas');

        $daftarKelas = Siswa::where('rayon_id', $rayon->id)
            ->aktif()
            ->orderBy('kelas')
            ->distinct()
            ->pluck('kelas');

        $rekap = $this->buatQueryRekap(
            $rayon->id,
            $cari,
            $kelas,
            $dari->toDateString(),
            $sampai->toDateString()
        )->paginate(10)->withQueryString();

        $hariEfektif = Absensi::untukRayon($rayon->id)
            ->whereBetween('tanggal', [$dari->toDateString(), $sampai->toDateString()])
            ->distinct()
            ->count('tanggal');

        // Ambil siswa yang sedang dipilih di panel detail.
        $siswaDipilih = null;
        if ($request->filled('siswa')) {
            $siswaDipilih = Siswa::where('rayon_id', $rayon->id)->find($request->query('siswa'));
        }
        if (! $siswaDipilih) {
            $siswaDipilih = $rekap->first();
        }

        $detail = null;
        if ($siswaDipilih) {
            $rentang = [$dari->toDateString(), $sampai->toDateString()];

            $hitungStatus = Absensi::where('siswa_id', $siswaDipilih->id)
                ->whereBetween('tanggal', $rentang)
                ->selectRaw('status, count(*) as total')
                ->groupBy('status')
                ->pluck('total', 'status');

            $totalHari = $hitungStatus->sum();
            $hadirDanTelat = ($hitungStatus['hadir'] ?? 0) + ($hitungStatus['terlambat'] ?? 0);

            $persen = 0;
            if ($totalHari > 0) {
                $persen = round(($hadirDanTelat / $totalHari) * 100);
            }

            $detail = [
                'hitung' => $hitungStatus,
                'persen' => $persen,
                'riwayat' => Absensi::where('siswa_id', $siswaDipilih->id)
                    ->whereBetween('tanggal', $rentang)
                    ->orderByDesc('tanggal')
                    ->take(8)
                    ->get(),
            ];
        }

        return view('rekapan.index', [
            'rayon' => $rayon,
            'dari' => $dari,
            'sampai' => $sampai,
            'q' => $cari,
            'kelas' => $kelas,
            'daftarKelas' => $daftarKelas,
            'rekap' => $rekap,
            'hariEfektif' => $hariEfektif,
            'terpilih' => $siswaDipilih,
            'detail' => $detail,
        ]);
    }

    public function export(Request $request)
    {
        $rayon = $this->rayon();
        $dari = $this->parseTanggal($request->query('dari'), today()->startOfMonth())->toDateString();
        $sampai = $this->parseTanggal($request->query('sampai'), today())->toDateString();

        $rows = $this->buatQueryRekap(
            $rayon->id,
            $request->query('q'),
            $request->query('kelas'),
            $dari,
            $sampai
        )->get();

        $namaFile = 'rekapan-siswa-'.$dari.'_'.$sampai.'.xlsx';

        return Excel::download(new RekapanExport($rows, $dari, $sampai), $namaFile);
    }

    private function buatQueryRekap(int $rayonId, ?string $cari, ?string $kelas, string $dari, string $sampai)
    {
        $query = Siswa::where('rayon_id', $rayonId)->aktif();

        if ($cari) {
            $query->cari($cari);
        }

        if ($kelas) {
            $query->where('kelas', $kelas);
        }

        $query->withCount([
            'absensis as hadir' => function ($q) use ($dari, $sampai) {
                $q->whereBetween('tanggal', [$dari, $sampai])->where('status', 'hadir');
            },
            'absensis as sakit' => function ($q) use ($dari, $sampai) {
                $q->whereBetween('tanggal', [$dari, $sampai])->where('status', 'sakit');
            },
            'absensis as izin' => function ($q) use ($dari, $sampai) {
                $q->whereBetween('tanggal', [$dari, $sampai])->where('status', 'izin');
            },
            'absensis as alpa' => function ($q) use ($dari, $sampai) {
                $q->whereBetween('tanggal', [$dari, $sampai])->where('status', 'alpa');
            },
            'absensis as telat' => function ($q) use ($dari, $sampai) {
                $q->whereBetween('tanggal', [$dari, $sampai])->where('status', 'terlambat');
            },
        ]);

        return $query->orderBy('nama');
    }
}
