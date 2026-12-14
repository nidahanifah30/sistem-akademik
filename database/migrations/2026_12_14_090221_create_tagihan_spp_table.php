<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tagihan_spp', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')
                ->constrained('siswa')
                ->restrictOnDelete();
            $table->unsignedTinyInteger('bulan');
            $table->unsignedSmallInteger('tahun');
            $table->unsignedBigInteger('nominal');
            $table->date('tanggal_jatuh_tempo');
            $table->enum('status', [
                'belum_bayar',
                'lunas'
            ])->default('belum_bayar');
            $table->timestamps();
            // Satu siswa hanya memiliki satu tagihan
            // untuk setiap bulan dan tahun.
            $table->unique(
                ['siswa_id', 'bulan', 'tahun'],
                'tagihan_spp_siswa_periode_unique'
            );
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('tagihan_spp');
    }
};