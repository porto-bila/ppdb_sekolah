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
        Schema::create('data_periodik', function (Blueprint $table) {
            $table->id();
            $table->foreignId('peserta_id')->constrained('peserta_didik')->onDelete('cascade');
            $table->integer('tinggi_badan')->nullable();
            $table->integer('berat_badan')->nullable();
            $table->integer('jumlah_saudara_kandung')->default(0);
            $table->integer('anak_ke')->default(1);
            $table->string('jarak_tempuh_sekolah', 50)->nullable();
            $table->string('waktu_tempuh_sekolah', 50)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('data_periodik');
    }
};
