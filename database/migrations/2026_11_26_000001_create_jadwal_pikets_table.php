<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal_pikets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained()->cascadeOnDelete();
            $table->foreignId('area_piket_id')->constrained('area_pikets')->cascadeOnDelete();
            $table->unsignedTinyInteger('hari');            // 1 = Senin ... 5 = Jumat
            $table->enum('sesi', ['pagi', 'sore']);
            $table->timestamps();

            $table->unique(['siswa_id', 'hari', 'sesi']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal_pikets');
    }
};
