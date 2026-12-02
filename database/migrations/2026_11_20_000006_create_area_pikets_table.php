<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('area_pikets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rayon_id')->constrained()->cascadeOnDelete();
            $table->string('nama', 100);                 // Ruang Rayon, Koridor Kelas, ...
            $table->timestamps();

            $table->unique(['rayon_id', 'nama']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('area_pikets');
    }
};
