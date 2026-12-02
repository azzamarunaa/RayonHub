<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/** Area piket dibatasi hanya: Ruang Rayon dan Perpustakaan */
return new class extends Migration
{
    public function up(): void
    {
        $boleh = config('rayonhub.area_piket');

        // Area lain dihapus (jadwal piket lama di area itu ikut terhapus lewat cascade)
        DB::table('area_pikets')->whereNotIn('nama', $boleh)->delete();

        foreach (DB::table('rayons')->pluck('id') as $rayonId) {
            foreach ($boleh as $nama) {
                DB::table('area_pikets')->updateOrInsert(
                    ['rayon_id' => $rayonId, 'nama' => $nama],
                    ['created_at' => now(), 'updated_at' => now()]
                );
            }
        }
    }

    public function down(): void {}
};
