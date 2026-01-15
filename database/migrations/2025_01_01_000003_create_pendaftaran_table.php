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
        // Table: pendaftaran
        Schema::create('pendaftaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('no_peserta', 50)->unique();
            $table->enum('jenjang_pendidikan', ['SMP', 'SMA']);
            $table->enum('jenis_pendaftaran', ['Baru', 'Pindahan']);
            $table->enum('ijazah_pendidikan', ['SMP FORMAL', 'SMA FORMAL', 'PAKET B', 'PAKET C']);
            $table->string('foto_peserta', 255)->nullable();
            $table->string('catatan', 200)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pendaftaran');
    }
};
