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
        Schema::create('konfirmasi_pemberkasan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('referensi_id')->constrained('relasi_id')->onDelete('cascade');
            $table->enum('status', ['Menunggu Verifikasi', 'Sudah Diverifikasi', 'Ditolak'])->default('Menunggu Verifikasi');
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('konfirmasi_pemberkasan');
    }
};
