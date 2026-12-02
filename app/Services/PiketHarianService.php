<?php

namespace App\Services;

use App\Models\JadwalPiket;
use App\Models\Piket;
use Illuminate\Support\Carbon;

// Mengubah jadwal mingguan menjadi data piket harian.
class PiketHarianService
{
    public function buat(int $rayonId, Carbon $tanggal): void
    {
        // Kalau data piket tanggal ini sudah ada, jangan dibuat ulang.
        $sudahAda = Piket::whereDate('tanggal', $tanggal)
            ->whereHas('siswa', function ($query) use ($rayonId) {
                $query->where('rayon_id', $rayonId);
            })
            ->exists();

        if ($sudahAda) {
            return;
        }

        $hariIso = $tanggal->dayOfWeekIso;
        $daftarJadwal = JadwalPiket::where('hari', $hariIso)
            ->whereHas('siswa', function ($query) use ($rayonId) {
                $query->where('rayon_id', $rayonId)->where('aktif', true);
            })
            ->get();

        foreach ($daftarJadwal as $jadwal) {
            Piket::firstOrCreate(
                [
                    'siswa_id' => $jadwal->siswa_id,
                    'tanggal' => $tanggal->toDateString(),
                ],
                [
                    'area_piket_id' => $jadwal->area_piket_id,
                    'status' => 'terjadwal',
                ]
            );
        }
    }
}
