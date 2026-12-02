<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/** Piket per HARI (tanpa sesi). Satu siswa = satu area per hari. */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('jadwal_pikets', 'sesi')) {
            // Jika satu siswa punya 2 baris di hari yang sama, sisakan yang pertama
            DB::statement('DELETE j1 FROM jadwal_pikets j1 INNER JOIN jadwal_pikets j2 ON j1.siswa_id = j2.siswa_id AND j1.hari = j2.hari AND j1.id > j2.id');

            Schema::table('jadwal_pikets', function (Blueprint $table) {
                $table->unique(['siswa_id', 'hari'], 'jadwal_siswa_hari_unique');   // dibuat dulu agar FK siswa_id tetap punya index
            });
            Schema::table('jadwal_pikets', function (Blueprint $table) {
                $table->dropUnique(['siswa_id', 'hari', 'sesi']);
                $table->dropColumn('sesi');
            });
        }

        if (Schema::hasColumn('pikets', 'sesi')) {
            // Satu siswa satu catatan piket per tanggal
            DB::statement('DELETE p1 FROM pikets p1 INNER JOIN pikets p2 ON p1.siswa_id = p2.siswa_id AND p1.tanggal = p2.tanggal AND p1.id > p2.id');

            Schema::table('pikets', function (Blueprint $table) {
                $table->unique(['siswa_id', 'tanggal'], 'piket_siswa_tanggal_unique');
                $table->index('tanggal', 'piket_tanggal_index');
            });
            Schema::table('pikets', function (Blueprint $table) {
                $table->dropIndex(['tanggal', 'sesi']);
                $table->dropColumn(['sesi', 'jam_mulai', 'jam_selesai']);
            });
        }
    }

    public function down(): void {}
};
