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
        Schema::table('konfirmasi_pemberkasan', function (Blueprint $table) {
            // Update status enum values
            $table->enum('status', ['Menunggu Verifikasi', 'Terverifikasi', 'Ditolak'])->default('Menunggu Verifikasi')->change();
            
            // Add catatan_verifikasi column
            $table->text('catatan_verifikasi')->nullable()->after('catatan');
            
            // Add verified_by and verified_at columns
            $table->foreignId('verified_by')->nullable()->after('catatan_verifikasi')->constrained('users')->onDelete('set null');
            $table->timestamp('verified_at')->nullable()->after('verified_by');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('konfirmasi_pemberkasan', function (Blueprint $table) {
            $table->dropColumn(['catatan_verifikasi', 'verified_by', 'verified_at']);
        });
    }
};
