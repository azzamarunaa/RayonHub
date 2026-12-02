<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AreaPiket extends Model
{
    protected $fillable = [
        'rayon_id',
        'nama',
    ];

    public function rayon(): BelongsTo
    {
        return $this->belongsTo(Rayon::class);
    }

    public function pikets(): HasMany
    {
        return $this->hasMany(Piket::class);
    }

    public function verifikasis(): HasMany
    {
        return $this->hasMany(VerifikasiArea::class);
    }
}
