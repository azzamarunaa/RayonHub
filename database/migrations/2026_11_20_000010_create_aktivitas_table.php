<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Sumber data "Aktivitas Terbaru" di Dashboard
        Schema::create('aktivitas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rayon_id')->constrained()->cascadeOnDelete();
            $table->enum('jenis', ['absensi', 'catatan', 'piket']);
            $table->string('deskripsi', 255);            // "Absensi pagi berhasil disimpan"
            $table->timestamps();

            $table->index(['rayon_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aktivitas');
    }
};
