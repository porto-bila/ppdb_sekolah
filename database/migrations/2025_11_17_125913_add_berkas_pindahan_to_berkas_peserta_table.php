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
        Schema::table('berkas_peserta', function (Blueprint $table) {
            $table->string('berkas_pindahan', 255)->nullable()->after('surat_mutasi_pindah');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('berkas_peserta', function (Blueprint $table) {
            $table->dropColumn('berkas_pindahan');
        });
    }
};
