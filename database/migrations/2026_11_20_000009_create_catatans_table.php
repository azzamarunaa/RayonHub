<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('catatans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained()->cascadeOnDelete();
            $table->foreignId('pembimbing_id')->constrained()->cascadeOnDelete();
            $table->string('judul', 150);
            $table->string('isi', 500);                  // maks 500 karakter sesuai indikator UI
            $table->date('tanggal');
            $table->enum('status', ['draf', 'terkirim', 'dibaca'])->default('draf');
            $table->boolean('kirim_notifikasi')->default(false);
            $table->timestamp('dikirim_pada')->nullable();
            $table->timestamp('dibaca_pada')->nullable();
            $table->timestamps();

            $table->index(['siswa_id', 'tanggal']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('catatans');
    }
};
