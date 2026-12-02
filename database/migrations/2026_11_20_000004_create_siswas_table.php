<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('siswas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rayon_id')->constrained()->cascadeOnDelete();
            $table->string('nis', 20)->unique();
            $table->string('nama', 100);
            $table->string('kelas', 20);                 // contoh: PPLG XI-1
            $table->string('jurusan', 50)->nullable();   // contoh: PPLG
            $table->boolean('aktif')->default(true);
            $table->timestamps();

            $table->index(['rayon_id', 'kelas']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('siswas');
    }
};
