<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'must_change_password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'must_change_password' => 'boolean',
        ];
    }

    // Menentukan halaman awal berdasarkan role user.
    public function berandaRoute(): string
    {
        if ($this->role === 'siswa') {
            return 'siswa.beranda';
        }

        if ($this->role === 'admin') {
            return 'admin.dashboard';
        }

        return 'dashboard';
    }

    public function pembimbing(): HasOne
    {
        return $this->hasOne(Pembimbing::class);
    }

    public function siswa(): HasOne
    {
        return $this->hasOne(Siswa::class);
    }
}
