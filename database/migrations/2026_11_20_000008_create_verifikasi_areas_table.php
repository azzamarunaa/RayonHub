<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Checklist "Verifikasi Area" di halaman Absensi Piket
        Schema::create('verifikasi_areas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('area_piket_id')->constrained('area_pikets')->cascadeOnDelete();
            $table->date('tanggal');
            $table->timestamp('diverifikasi_pada')->nullable();  // null = belum diverifikasi
            $table->foreignId('diverifikasi_oleh')->nullable()->constrained('siswas')->nullOnDelete();
            $table->timestamps();

            $table->unique(['area_piket_id', 'tanggal']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('verifikasi_areas');
    }
};
