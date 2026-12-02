<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Catatan extends Model
{
    public const STATUS = ['draf', 'terkirim', 'dibaca'];

    protected $fillable = [
        'siswa_id',
        'pembimbing_id',
        'judul',
        'isi',
        'tanggal',
        'status',
        'kirim_notifikasi',
        'dikirim_pada',
        'dibaca_pada',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'kirim_notifikasi' => 'boolean',
        'dikirim_pada' => 'datetime',
        'dibaca_pada' => 'datetime',
    ];

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class);
    }

    public function pembimbing(): BelongsTo
    {
        return $this->belongsTo(Pembimbing::class);
    }
}
