<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('absensis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained()->cascadeOnDelete();
            $table->date('tanggal');
            $table->enum('status', ['hadir', 'sakit', 'izin', 'alpa', 'terlambat']);
            $table->time('jam_masuk')->nullable();
            $table->unsignedSmallInteger('menit_terlambat')->default(0); // untuk halaman Ketepatan Waktu
            $table->string('keterangan', 255)->nullable();
            $table->foreignId('dicatat_oleh')->nullable()->constrained('pembimbings')->nullOnDelete();
            $table->timestamps();

            // 1 siswa hanya punya 1 absensi per hari
            $table->unique(['siswa_id', 'tanggal']);
            $table->index('tanggal');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('absensis');
    }
};
