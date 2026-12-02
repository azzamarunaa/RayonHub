<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pikets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained()->cascadeOnDelete();
            $table->foreignId('area_piket_id')->constrained('area_pikets')->cascadeOnDelete();
            $table->date('tanggal');
            $table->enum('sesi', ['pagi', 'sore']);
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->enum('status', ['terjadwal', 'hadir', 'tidak_hadir'])->default('terjadwal');
            $table->timestamps();

            $table->index(['tanggal', 'sesi']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pikets');
    }
};
