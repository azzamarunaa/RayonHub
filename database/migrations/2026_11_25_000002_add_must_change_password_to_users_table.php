<?php

use App\Models\Siswa;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // true = pengguna wajib mengganti password saat login berikutnya (akun siswa baru / hasil reset)
            $table->boolean('must_change_password')->default(false)->after('password');
        });

        // Akun siswa yang sudah dibuat sebelumnya (password acak): samakan dengan aturan baru
        // -> password = NIS dan wajib ganti saat login pertama
        Siswa::with('user')->whereNotNull('user_id')->get()->each(function ($siswa) {
            $siswa->user?->update(['password' => $siswa->nis, 'must_change_password' => true]);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('must_change_password');
        });
    }
};
