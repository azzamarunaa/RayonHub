<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Rayon extends Model
{
    protected $fillable = [
        'nama',
        'tahun_ajaran',
    ];

    protected static function booted(): void
    {
        // Saat rayon baru dibuat, area piket default ikut dibuat.
        static::created(function (Rayon $rayon) {
            $daftarArea = config('rayonhub.area_piket', []);

            foreach ($daftarArea as $namaArea) {
                AreaPiket::firstOrCreate([
                    'rayon_id' => $rayon->id,
                    'nama' => $namaArea,
                ]);
            }
        });
    }

    public function pembimbings(): HasMany
    {
        return $this->hasMany(Pembimbing::class);
    }

    public function siswas(): HasMany
    {
        return $this->hasMany(Siswa::class);
    }

    public function areaPikets(): HasMany
    {
        return $this->hasMany(AreaPiket::class);
    }

    public function aktivitas(): HasMany
    {
        return $this->hasMany(Aktivitas::class);
    }
}
