<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Aktivitas extends Model
{
    protected $table = 'aktivitas';

    protected $fillable = [
        'rayon_id',
        'jenis',
        'deskripsi',
    ];

    // Menampilkan waktu agar mudah dibaca di UI.
    protected function waktu(): Attribute
    {
        return Attribute::get(function () {
            $jam = $this->created_at->format('H.i');

            if ($this->created_at->isToday()) {
                return 'Hari ini, '.$jam;
            }

            if ($this->created_at->isYesterday()) {
                return 'Kemarin, '.$jam;
            }

            return $this->created_at->translatedFormat('d M').', '.$jam;
        });
    }

    public function rayon(): BelongsTo
    {
        return $this->belongsTo(Rayon::class);
    }

    // Helper sederhana untuk mencatat aktivitas terbaru.
    public static function catat(int $rayonId, string $jenis, string $deskripsi): self
    {
        return static::create([
            'rayon_id' => $rayonId,
            'jenis' => $jenis,
            'deskripsi' => $deskripsi,
        ]);
    }
}
