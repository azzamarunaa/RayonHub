<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Aktivitas;
use App\Models\Catatan;
use App\Models\JadwalPiket;
use App\Models\Piket;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

// Halaman portal untuk siswa. Data selalu dibatasi milik siswa login.
class PortalSiswaController extends Controller
{
    public function beranda()
    {
        $siswa = $this->siswaLogin();

        $awalBulan = today()->startOfMonth()->toDateString();
        $akhirBulan = today()->endOfMonth()->toDateString();

        $hitungStatus = Absensi::where('siswa_id', $siswa->id)
            ->whereBetween('tanggal', [$awalBulan, $akhirBulan])
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $totalHari = $hitungStatus->sum();
        $hadirDanTelat = ($hitungStatus['hadir'] ?? 0) + ($hitungStatus['terlambat'] ?? 0);

        $persen = 0;
        if ($totalHari > 0) {
            $persen = round(($hadirDanTelat / $totalHari) * 100);
        }

        $menitTerlambat = (int) Absensi::where('siswa_id', $siswa->id)
            ->whereBetween('tanggal', [$awalBulan, $akhirBulan])
            ->sum('menit_terlambat');

        $absenHariIni = Absensi::where('siswa_id', $siswa->id)
            ->whereDate('tanggal', today())
            ->first();

        $piketBerikut = JadwalPiket::berikutnya($siswa->id);

        $catatanBaru = Catatan::where('siswa_id', $siswa->id)
            ->where('status', 'terkirim')
            ->count();

        $catatanTerbaru = Catatan::with('pembimbing')
            ->where('siswa_id', $siswa->id)
            ->whereIn('status', ['terkirim', 'dibaca'])
            ->latest('tanggal')
            ->latest('id')
            ->take(3)
            ->get();

        return view('siswa-portal.beranda', [
            'siswa' => $siswa,
            'hitung' => $hitungStatus,
            'persen' => $persen,
            'menitTerlambat' => $menitTerlambat,
            'hariIni' => $absenHariIni,
            'piketBerikut' => $piketBerikut,
            'catatanBaru' => $catatanBaru,
            'catatanTerbaru' => $catatanTerbaru,
        ]);
    }

    // Absensi dan rekapan milik siswa sendiri.
    public function absensi(Request $request)
    {
        $request->validate([
            'dari' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date', 'after_or_equal:dari'],
        ], $this->pesan(), [
            'dari' => 'Tanggal awal',
            'sampai' => 'Tanggal akhir',
        ]);

        $siswa = $this->siswaLogin();
        $dari = $this->parseTanggal($request->query('dari'), today()->startOfMonth());
        $sampai = $this->parseTanggal($request->query('sampai'), today());
        $rentang = [$dari->toDateString(), $sampai->toDateString()];

        $hitungStatus = Absensi::where('siswa_id', $siswa->id)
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

        $riwayat = Absensi::where('siswa_id', $siswa->id)
            ->whereBetween('tanggal', $rentang)
            ->orderByDesc('tanggal')
            ->paginate(15)
            ->withQueryString();

        return view('siswa-portal.absensi', [
            'siswa' => $siswa,
            'dari' => $dari,
            'sampai' => $sampai,
            'hitung' => $hitungStatus,
            'totalHari' => $totalHari,
            'persen' => $persen,
            'riwayat' => $riwayat,
        ]);
    }

    public function piket()
    {
        $siswa = $this->siswaLogin();

        $ringkasan = Piket::where('siswa_id', $siswa->id)
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $jadwalMingguan = JadwalPiket::with('area')
            ->where('siswa_id', $siswa->id)
            ->orderBy('hari')
            ->get();

        $riwayatPiket = Piket::with('area')
            ->where('siswa_id', $siswa->id)
            ->whereDate('tanggal', '<=', today())
            ->orderByDesc('tanggal')
            ->paginate(10);

        return view('siswa-portal.piket', [
            'siswa' => $siswa,
            'ringkasan' => $ringkasan,
            'mingguan' => $jadwalMingguan,
            'jadwal' => $riwayatPiket,
        ]);
    }

    public function ketepatan(Request $request)
    {
        $siswa = $this->siswaLogin();

        $opsiPeriode = collect();
        for ($i = 0; $i < 6; $i++) {
            $bulan = now()->startOfMonth()->subMonths($i);
            $opsiPeriode->put($bulan->format('Y-m'), $bulan->translatedFormat('F Y'));
        }

        $periode = $request->query('periode');
        if (! $opsiPeriode->has($periode)) {
            $periode = $opsiPeriode->keys()->first();
        }

        $awal = Carbon::createFromFormat('Y-m-d', $periode.'-01')->startOfDay();
        $akhir = $awal->copy()->endOfMonth();

        $rows = Absensi::where('siswa_id', $siswa->id)
            ->whereBetween('tanggal', [$awal->toDateString(), $akhir->toDateString()])
            ->whereIn('status', ['hadir', 'terlambat'])
            ->orderBy('tanggal')
            ->get();

        $jumlahMasuk = $rows->count();
        $dataTerlambat = $rows->where('status', 'terlambat');
        $jumlahTepat = $jumlahMasuk - $dataTerlambat->count();

        $persen = 0;
        if ($jumlahMasuk > 0) {
            $persen = round(($jumlahTepat / $jumlahMasuk) * 100, 1);
        }

        $tren = $rows
            ->groupBy(function ($absen) {
                return (int) ceil($absen->tanggal->day / 7);
            })
            ->sortKeys()
            ->map(function ($grup, $minggu) {
                $jumlahTelat = $grup->where('status', 'terlambat')->count();
                $total = $grup->count();
                $persenMinggu = 0;
                if ($total > 0) {
                    $persenMinggu = round((($total - $jumlahTelat) / $total) * 100);
                }

                return [
                    'label' => 'Minggu '.$minggu,
                    'persen' => $persenMinggu,
                ];
            })
            ->values();

        $riwayatTelat = $dataTerlambat->sortByDesc('tanggal')->values();

        return view('siswa-portal.ketepatan', [
            'siswa' => $siswa,
            'opsiPeriode' => $opsiPeriode,
            'periode' => $periode,
            'labelPeriode' => $opsiPeriode[$periode],
            'masuk' => $jumlahMasuk,
            'jumlahTelat' => $dataTerlambat->count(),
            'tepat' => $jumlahTepat,
            'persen' => $persen,
            'totalMenit' => (int) $dataTerlambat->sum('menit_terlambat'),
            'tren' => $tren,
            'riwayatTelat' => $riwayatTelat,
        ]);
    }

    public function catatan(Request $request)
    {
        $siswa = $this->siswaLogin();

        $filter = $request->query('status');
        if (! in_array($filter, ['terkirim', 'dibaca'], true)) {
            $filter = null;
        }

        $daftar = Catatan::with('pembimbing')
            ->where('siswa_id', $siswa->id)
            ->whereIn('status', ['terkirim', 'dibaca'])
            ->when($filter, function ($query) use ($filter) {
                $query->where('status', $filter);
            })
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->paginate(8)
            ->withQueryString();

        $belumDibaca = Catatan::where('siswa_id', $siswa->id)
            ->where('status', 'terkirim')
            ->count();

        return view('siswa-portal.catatan', [
            'siswa' => $siswa,
            'daftar' => $daftar,
            'filter' => $filter,
            'belumDibaca' => $belumDibaca,
        ]);
    }

    // Membuka catatan menandai status jadi dibaca.
    public function catatanShow(Catatan $catatan)
    {
        $siswa = $this->siswaLogin();

        $bolehAkses = $catatan->siswa_id === $siswa->id && $catatan->status !== 'draf';
        abort_unless($bolehAkses, 404);

        if ($catatan->status === 'terkirim') {
            $catatan->update([
                'status' => 'dibaca',
                'dibaca_pada' => now(),
            ]);

            Aktivitas::catat($siswa->rayon_id, 'catatan', 'Catatan untuk '.$siswa->nama.' telah dibaca');
        }

        $catatan->load('pembimbing');

        return view('siswa-portal.catatan-show', [
            'siswa' => $siswa,
            'catatan' => $catatan,
        ]);
    }
}
