<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rayons', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 100);                 // Rayon Cicurug 7
            $table->string('tahun_ajaran', 9);           // 2026/2027
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rayons');
    }
};
