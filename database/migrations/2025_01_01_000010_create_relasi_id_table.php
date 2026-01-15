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
        Schema::create('relasi_id', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('pendaftaran_id')->constrained('pendaftaran')->onDelete('cascade');
            $table->foreignId('peserta_id')->constrained('peserta_didik')->onDelete('cascade');
            $table->foreignId('data_periodik_id')->constrained('data_periodik')->onDelete('cascade');
            $table->foreignId('orang_tua_id')->constrained('orang_tua')->onDelete('cascade');
            $table->foreignId('wali_id')->constrained('wali_murid')->onDelete('cascade');
            $table->foreignId('berkas_id')->constrained('berkas_peserta')->onDelete('cascade');
            $table->foreignId('pengumuman_id')->nullable()->constrained('pengumuman_hasil')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('relasi_id');
    }
};
