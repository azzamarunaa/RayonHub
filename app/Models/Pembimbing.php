<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pembimbing extends Model
{
    protected $fillable = [
        'user_id',
        'rayon_id',
        'nama_lengkap',
        'gelar',
        'no_telp',
        'jabatan',
    ];

    // Membuat inisial nama pembimbing.
    protected function inisial(): Attribute
    {
        return Attribute::get(function () {
            $namaBersih = trim((string) $this->nama_lengkap);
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

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function rayon(): BelongsTo
    {
        return $this->belongsTo(Rayon::class);
    }

    public function catatans(): HasMany
    {
        return $this->hasMany(Catatan::class);
    }
}
