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
        Schema::create('orang_tua', function (Blueprint $table) {
            $table->id();
            $table->foreignId('peserta_id')->constrained('peserta_didik')->onDelete('cascade');
            
            // Data Ayah
            $table->string('nama_ayah', 255);
            $table->string('nik_ayah', 20);
            $table->date('tanggal_lahir_ayah');
            $table->string('tempat_lahir_ayah', 100);
            $table->enum('pendidikan_ayah', [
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
            ]);
            $table->enum('pekerjaan_ayah', [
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
            ]);
            $table->enum('penghasilan_ayah', [
                '<500.000', 
                '500.000 - 999.999', 
                '1jt - 1.999.999', 
                '2jt - 4.999.999', 
                '5jt - 20jt', 
                '>20jt', 
                'Meninggal Dunia'
            ]);
            $table->string('telepon_ayah', 20);
            $table->string('email_ayah', 100)->nullable();
            
            // Data Ibu
            $table->string('nama_ibu', 255);
            $table->string('nik_ibu', 20);
            $table->date('tanggal_lahir_ibu');
            $table->string('tempat_lahir_ibu', 100);
            $table->enum('pendidikan_ibu', [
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
            ]);
            $table->enum('pekerjaan_ibu', [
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
            ]);
            $table->enum('penghasilan_ibu', [
                '<500.000', 
                '500.000 - 999.999', 
                '1jt - 1.999.999', 
                '2jt - 4.999.999', 
                '5jt - 20jt', 
                '>20jt', 
                'Meninggal Dunia'
            ]);
            $table->string('telepon_ibu', 20);
            $table->string('email_ibu', 100)->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orang_tua');
    }
};
