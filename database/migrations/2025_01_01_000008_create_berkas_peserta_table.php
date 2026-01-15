<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('berkas_peserta', function (Blueprint $table) {
            $table->id();
            $table->foreignId('peserta_id')->constrained('peserta_didik')->onDelete('cascade');
            $table->string('akta_kelahiran', 255)->nullable();
            $table->string('kartu_nisn', 255)->nullable();
            $table->string('kartu_keluarga', 255)->nullable();
            $table->string('ktp_ortu', 255)->nullable();
            $table->string('ijazah', 255)->nullable();
            $table->string('rapor', 255)->nullable();
            $table->string('pas_foto', 255)->nullable();
            $table->string('surat_mutasi_pindah', 255)->nullable();
            $table->string('formulir_pendaftaran', 255)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('berkas_peserta');
    }
};
