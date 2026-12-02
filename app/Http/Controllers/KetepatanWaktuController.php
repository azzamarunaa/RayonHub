<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Siswa;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class KetepatanWaktuController extends Controller
{
    private const PER_HALAMAN = 5;

    public function index(Request $request)
    {
        $data = $this->data($request);

        $halamanSekarang = LengthAwarePaginator::resolveCurrentPage();
        $semuaPeringkat = $data['peringkat'];

        $dataPeringkatHalamanIni = $semuaPeringkat
            ->forPage($halamanSekarang, self::PER_HALAMAN)
            ->values();

        $paginator = new LengthAwarePaginator(
            $dataPeringkatHalamanIni,
            $semuaPeringkat->count(),
            self::PER_HALAMAN,
            $halamanSekarang,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        $data['halaman'] = $paginator;
        $data['perHalaman'] = self::PER_HALAMAN;

        return view('ketepatan.index', $data);
    }

    public function pdf(Request $request)
    {
        $data = $this->data($request);

        return Pdf::loadView('pdf.ketepatan', $data)
            ->download('ketepatan-waktu-'.$data['periode'].'.pdf');
    }

    private function data(Request $request): array
    {
        $rayon = $this->rayon();

        // Buat pilihan 6 bulan terakhir.
        $opsiPeriode = collect();
        for ($i = 0; $i < 6; $i++) {
            $bulan = now()->startOfMonth()->subMonths($i);
            $opsiPeriode->put($bulan->format('Y-m'), $bulan->translatedFormat('F Y'));
        }

        $periodeDipilih = $request->query('periode');
        if (! $opsiPeriode->has($periodeDipilih)) {
            $periodeDipilih = $opsiPeriode->keys()->first();
        }

        $awal = Carbon::createFromFormat('Y-m-d', $periodeDipilih.'-01')->startOfDay();
        $akhir = $awal->copy()->endOfMonth();

        $kelas = $request->query('kelas');
        $cari = $request->query('q');

        $daftarKelas = Siswa::where('rayon_id', $rayon->id)
            ->aktif()
            ->orderBy('kelas')
            ->distinct()
            ->pluck('kelas');

        $rows = Absensi::with('siswa')
            ->untukRayon($rayon->id)
            ->whereBetween('tanggal', [$awal->toDateString(), $akhir->toDateString()])
            ->whereIn('status', ['hadir', 'terlambat'])
            ->when($kelas, function ($query) use ($kelas) {
                $query->whereHas('siswa', function ($siswaQuery) use ($kelas) {
                    $siswaQuery->where('kelas', $kelas);
                });
            })
            ->get();

        $totalMasuk = $rows->count();
        $dataTerlambat = $rows->where('status', 'terlambat');

        $rataRata = 0;
        if ($totalMasuk > 0) {
            $tepatWaktu = $totalMasuk - $dataTerlambat->count();
            $rataRata = round(($tepatWaktu / $totalMasuk) * 100, 1);
        }

        // Tren per minggu dalam bulan.
        $tren = $rows
            ->groupBy(function ($absen) {
                return (int) ceil($absen->tanggal->day / 7);
            })
            ->sortKeys()
            ->map(function ($grup, $minggu) {
                $jumlahTerlambat = $grup->where('status', 'terlambat')->count();
                $jumlahTotal = $grup->count();
                $persen = 0;
                if ($jumlahTotal > 0) {
                    $persen = round((($jumlahTotal - $jumlahTerlambat) / $jumlahTotal) * 100);
                }

                return [
                    'label' => 'Minggu '.$minggu,
                    'persen' => $persen,
                ];
            })
            ->values();

        // Distribusi durasi keterlambatan.
        $kelompokDurasi = [
            ['label' => '1-5 menit', 'min' => 1, 'max' => 5, 'warna' => '#f59e0b'],
            ['label' => '6-15 menit', 'min' => 6, 'max' => 15, 'warna' => '#f97316'],
            ['label' => '16-30 menit', 'min' => 16, 'max' => 30, 'warna' => '#ef4444'],
            ['label' => '> 30 menit', 'min' => 31, 'max' => 100000, 'warna' => '#7c5cdb'],
        ];

        $distribusi = collect($kelompokDurasi)->map(function ($kelompok) use ($dataTerlambat) {
            $jumlah = $dataTerlambat->filter(function ($absen) use ($kelompok) {
                return $absen->menit_terlambat >= $kelompok['min']
                    && $absen->menit_terlambat <= $kelompok['max'];
            })->count();

            $kelompok['jumlah'] = $jumlah;

            return $kelompok;
        });

        // Buat peringkat siswa.
        $peringkat = $rows->groupBy('siswa_id')->map(function ($grup) {
            $jumlahMasuk = $grup->count();
            $dataTelatSiswa = $grup->where('status', 'terlambat');
            $jumlahTelat = $dataTelatSiswa->count();
            $jumlahTepat = $jumlahMasuk - $jumlahTelat;

            $persen = 0;
            if ($jumlahMasuk > 0) {
                $persen = round(($jumlahTepat / $jumlahMasuk) * 100);
            }

            return [
                'siswa' => $grup->first()->siswa,
                'telat' => $jumlahTelat,
                'menit' => (int) $dataTelatSiswa->sum('menit_terlambat'),
                'tepat' => $jumlahTepat,
                'persen' => $persen,
            ];
        })->sortBy([
            ['persen', 'desc'],
            ['menit', 'asc'],
        ])->values();

        $tepatPenuh = $peringkat->where('telat', 0)->count();
        $siswaTerlambat = $peringkat->where('telat', '>', 0)->count();

        // Filter pencarian nama/NIS pada hasil peringkat.
        if ($cari) {
            $kata = Str::lower($cari);
            $peringkat = $peringkat->filter(function ($item) use ($kata) {
                $nama = Str::lower($item['siswa']->nama.' '.$item['siswa']->nis);

                return Str::contains($nama, $kata);
            })->values();
        }

        $totalSiswaPeringkat = $tepatPenuh + $siswaTerlambat;
        $persenTepatPenuh = 0;
        if ($totalSiswaPeringkat > 0) {
            $persenTepatPenuh = round(($tepatPenuh / $totalSiswaPeringkat) * 100, 1);
        }

        return [
            'rayon' => $rayon,
            'opsiPeriode' => $opsiPeriode,
            'periode' => $periodeDipilih,
            'labelPeriode' => $opsiPeriode[$periodeDipilih],
            'kelas' => $kelas,
            'q' => $cari,
            'daftarKelas' => $daftarKelas,
            'rataRata' => $rataRata,
            'totalTerlambat' => $dataTerlambat->count(),
            'siswaTerlambat' => $siswaTerlambat,
            'akumulasiMenit' => (int) $dataTerlambat->sum('menit_terlambat'),
            'tepatPenuh' => $tepatPenuh,
            'persenTepatPenuh' => $persenTepatPenuh,
            'tren' => $tren,
            'distribusi' => $distribusi,
            'peringkat' => $peringkat,
        ];
    }
}
