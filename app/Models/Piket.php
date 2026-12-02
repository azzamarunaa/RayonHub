<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Piket extends Model
{
    public const STATUS = ['terjadwal', 'hadir', 'tidak_hadir'];

    protected $fillable = [
        'siswa_id',
        'area_piket_id',
        'tanggal',
        'status',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class);
    }

    public function area(): BelongsTo
    {
        return $this->belongsTo(AreaPiket::class, 'area_piket_id');
    }
}
