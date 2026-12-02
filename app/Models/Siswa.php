<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Siswa extends Model
{
    protected $fillable = [
        'rayon_id',
        'user_id',
        'nis',
        'nama',
        'kelas',
        'jurusan',
        'aktif',
    ];

    protected $casts = [
        'aktif' => 'boolean',
    ];

    // Membuat inisial nama, contoh: "Budi Santoso" -> "BS".
    protected function inisial(): Attribute
    {
        return Attribute::get(function () {
            $namaBersih = trim((string) $this->nama);
            if ($namaBersih === '') {
                return '';
            }

            $kataKata = preg_split('/\s+/', $namaBersih);
            $duaKataPertama = array_slice($kataKata, 0, 2);

            $hasil = '';
            foreach ($duaKataPertama as $kata) {
                $hasil .= mb_strtoupper(mb_substr($kata, 0, 1));
            }

            return $hasil;
        });
    }

    public function rayon(): BelongsTo
    {
        return $this->belongsTo(Rayon::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function absensis(): HasMany
    {
        return $this->hasMany(Absensi::class);
    }

    public function jadwalPikets(): HasMany
    {
        return $this->hasMany(JadwalPiket::class);
    }

    public function pikets(): HasMany
    {
        return $this->hasMany(Piket::class);
    }

    public function catatans(): HasMany
    {
        return $this->hasMany(Catatan::class);
    }

    // Filter pencarian nama atau NIS.
    public function scopeCari(Builder $query, ?string $kata): Builder
    {
        if ($kata === null || $kata === '') {
            return $query;
        }

        return $query->where(function (Builder $subQuery) use ($kata) {
            $subQuery->where('nama', 'like', '%'.$kata.'%')
                ->orWhere('nis', 'like', '%'.$kata.'%');
        });
    }

    // Hanya ambil siswa yang masih aktif.
    public function scopeAktif(Builder $query): Builder
    {
        return $query->where('aktif', true);
    }
}
