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
        Schema::create('wali_murid', function (Blueprint $table) {
            $table->id();
            $table->foreignId('peserta_id')->constrained('peserta_didik')->onDelete('cascade');
            $table->string('nama_wali_murid', 255)->nullable();
            $table->string('nik_wali_murid', 20)->nullable();
            $table->date('tanggal_lahir_wali')->nullable();
            $table->string('tempat_lahir_wali', 100)->nullable();
            $table->enum('pendidikan_wali', [
                'Tidak sekolah', 
                'Putus sekolah', 
                'SD', 
                'SMP', 
                'SMA', 
                'D1', 
                'D2', 
                'D3', 
                'D4', 
                'S1', 
                'S2', 
                'S3'
            ])->nullable();
            $table->enum('pekerjaan_wali', [
                'Tidak bekerja', 
                'Nelayan', 
                'Petani', 
                'Peternak', 
                'PNS/TNI/POLRI', 
                'Karyawan Swasta', 
                'Pedagang Kecil', 
                'Pedagang Besar', 
                'Wiraswasta', 
                'Wirausaha', 
                'Buruh', 
                'Pensiunan', 
                'Meninggal Dunia', 
                'Lain-lain'
            ])->nullable();
            $table->enum('penghasilan_wali', [
                '<500.000', 
                '500.000 - 999.999', 
                '1jt - 1.999.999', 
                '2jt - 4.999.999', 
                '5jt - 20jt', 
                '>20jt', 
                'Meninggal Dunia'
            ])->nullable();
            $table->string('telepon_wali', 20)->nullable();
            $table->string('email_wali', 100)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wali_murid');
    }
};
