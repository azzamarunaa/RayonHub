<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Absensi extends Model
{
    public const STATUS = ['hadir', 'sakit', 'izin', 'alpa', 'terlambat'];

    protected $fillable = [
        'siswa_id',
        'tanggal',
        'status',
        'jam_masuk',
        'menit_terlambat',
        'keterangan',
        'dicatat_oleh',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    protected static function booted(): void
    {
        // Saat disimpan, hitung otomatis apakah siswa terlambat.
        static::saving(function (Absensi $absensi) {
            $statusBisaDicekJam = in_array($absensi->status, ['hadir', 'terlambat'], true);

            if (! $absensi->jam_masuk || ! $statusBisaDicekJam) {
                $absensi->menit_terlambat = 0;

                return;
            }

            $batasJamMasuk = config('rayonhub.batas_jam_masuk', '07:00');
            $batasDetik = strtotime('1970-01-01 '.$batasJamMasuk);
            $masukDetik = strtotime('1970-01-01 '.$absensi->jam_masuk);
            $selisihMenit = intdiv($masukDetik - $batasDetik, 60);

            if ($selisihMenit < 0) {
                $selisihMenit = 0;
            }

            $absensi->menit_terlambat = $selisihMenit;
            $absensi->status = $selisihMenit > 0 ? 'terlambat' : 'hadir';
        });
    }

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class);
    }

    public function pembimbing(): BelongsTo
    {
        return $this->belongsTo(Pembimbing::class, 'dicatat_oleh');
    }

    public function scopeUntukRayon(Builder $query, int $rayonId): Builder
    {
        return $query->whereHas('siswa', function (Builder $siswaQuery) use ($rayonId) {
            $siswaQuery->where('rayon_id', $rayonId);
        });
    }

    public function scopeTanggal(Builder $query, $tanggal): Builder
    {
        return $query->whereDate('tanggal', $tanggal);
    }

    public function scopeRentang(Builder $query, $dari, $sampai): Builder
    {
        return $query->whereBetween('tanggal', [$dari, $sampai]);
    }
}
