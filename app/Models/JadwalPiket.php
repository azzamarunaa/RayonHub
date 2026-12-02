<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

// Jadwal piket mingguan: siapa piket di hari apa dan di area mana.
class JadwalPiket extends Model
{
    protected $table = 'jadwal_pikets';

    protected $fillable = [
        'siswa_id',
        'area_piket_id',
        'hari',
    ];

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class);
    }

    public function area(): BelongsTo
    {
        return $this->belongsTo(AreaPiket::class, 'area_piket_id');
    }

    // Mengambil nama hari dari config, misalnya 1 -> Senin.
    public function getNamaHariAttribute(): string
    {
        $daftarHari = config('rayonhub.hari_piket', []);

        return $daftarHari[$this->hari] ?? '-';
    }

    // Mencari jadwal piket berikutnya untuk satu siswa.
    public static function berikutnya(int $siswaId): ?object
    {
        $jadwalSiswa = static::with('area')
            ->where('siswa_id', $siswaId)
            ->get()
            ->keyBy('hari');

        if ($jadwalSiswa->isEmpty()) {
            return null;
        }

        // Cek dari hari ini sampai 14 hari ke depan.
        for ($i = 0; $i < 14; $i++) {
            $tanggal = Carbon::today()->addDays($i);
            $jadwalHariIni = $jadwalSiswa->get($tanggal->dayOfWeekIso);

            if ($jadwalHariIni) {
                return (object) [
                    'tanggal' => $tanggal,
                    'area' => $jadwalHariIni->area,
                ];
            }
        }

        return null;
    }
}
