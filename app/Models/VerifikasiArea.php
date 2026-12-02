<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VerifikasiArea extends Model
{
    protected $fillable = [
        'area_piket_id',
        'tanggal',
        'diverifikasi_pada',
        'diverifikasi_oleh',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'diverifikasi_pada' => 'datetime',
    ];

    public function area(): BelongsTo
    {
        return $this->belongsTo(AreaPiket::class, 'area_piket_id');
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(Siswa::class, 'diverifikasi_oleh');
    }
}
