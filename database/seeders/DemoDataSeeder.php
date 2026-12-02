<?php

namespace Database\Seeders;

use App\Models\Absensi;
use App\Models\Aktivitas;
use App\Models\AreaPiket;
use App\Models\Catatan;
use App\Models\Pembimbing;
use App\Models\Piket;
use App\Models\Rayon;
use App\Models\Siswa;
use App\Models\VerifikasiArea;
use Illuminate\Database\Seeder;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        mt_srand(2026);

        $rayon = Rayon::where('nama', 'Rayon Cicurug 7')->firstOrFail();
        $pembimbing = Pembimbing::where('rayon_id', $rayon->id)->firstOrFail();
        $siswas = Siswa::where('rayon_id', $rayon->id)->get();

        // Buat data absensi 6 hari terakhir.
        for ($hari = 0; $hari < 6; $hari++) {
            $tanggal = now()->subDays($hari)->toDateString();

            foreach ($siswas as $siswa) {
                $angkaAcak = mt_rand(1, 100);

                if ($angkaAcak <= 80) {
                    $status = 'hadir';
                    $jamMasuk = sprintf('06:%02d:00', mt_rand(30, 59));
                } elseif ($angkaAcak <= 88) {
                    $status = 'terlambat';
                    $jamMasuk = sprintf('07:%02d:00', mt_rand(5, 25));
                } elseif ($angkaAcak <= 93) {
                    $status = 'izin';
                    $jamMasuk = null;
                } elseif ($angkaAcak <= 97) {
                    $status = 'sakit';
                    $jamMasuk = null;
                } else {
                    $status = 'alpa';
                    $jamMasuk = null;
                }

                $keterangan = null;
                if ($status === 'izin' || $status === 'sakit') {
                    $keterangan = 'Surat keterangan';
                }

                Absensi::updateOrCreate(
                    [
                        'siswa_id' => $siswa->id,
                        'tanggal' => $tanggal,
                    ],
                    [
                        'status' => $status,
                        'jam_masuk' => $jamMasuk,
                        'keterangan' => $keterangan,
                        'dicatat_oleh' => $pembimbing->id,
                    ]
                );
            }
        }

        // Buat data piket hari ini.
        $areas = AreaPiket::where('rayon_id', $rayon->id)->get();
        $statusPiketContoh = ['hadir', 'hadir', 'hadir', 'hadir', 'hadir', 'tidak_hadir', 'terjadwal', 'terjadwal'];

        $delapanSiswa = $siswas->take(8)->values();
        foreach ($delapanSiswa as $index => $siswa) {
            $area = $areas[$index % $areas->count()];

            Piket::updateOrCreate(
                [
                    'siswa_id' => $siswa->id,
                    'tanggal' => now()->toDateString(),
                ],
                [
                    'area_piket_id' => $area->id,
                    'status' => $statusPiketContoh[$index],
                ]
            );
        }

        // Buat data verifikasi area.
        foreach ($areas as $index => $area) {
            $diverifikasiPada = null;
            if ($index < 6) {
                $diverifikasiPada = now()->setTime(6, 40 + ($index * 2));
            }

            VerifikasiArea::updateOrCreate(
                [
                    'area_piket_id' => $area->id,
                    'tanggal' => now()->toDateString(),
                ],
                [
                    'diverifikasi_pada' => $diverifikasiPada,
                ]
            );
        }

        // Buat contoh catatan.
        $siswaPertama = $siswas->first();
        if ($siswaPertama) {
            Catatan::updateOrCreate(
                [
                    'siswa_id' => $siswaPertama->id,
                    'judul' => 'Perkembangan minggu ini',
                ],
                [
                    'pembimbing_id' => $pembimbing->id,
                    'isi' => 'Kehadiran dan sikap sudah baik, pertahankan ketepatan waktu masuk.',
                    'tanggal' => now()->toDateString(),
                    'status' => 'dibaca',
                    'kirim_notifikasi' => true,
                    'dikirim_pada' => now()->subHours(2),
                    'dibaca_pada' => now()->subHour(),
                ]
            );
        }

        // Buat aktivitas terbaru.
        Aktivitas::catat($rayon->id, 'absensi', 'Absensi pagi berhasil disimpan');
        if ($siswaPertama) {
            Aktivitas::catat($rayon->id, 'catatan', 'Catatan untuk '.$siswaPertama->nama.' telah dibaca');
        }
        Aktivitas::catat($rayon->id, 'piket', 'Jadwal piket diperbarui');
    }
}
