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
        Schema::create('peserta_didik', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pendaftaran_id')->constrained('pendaftaran')->onDelete('cascade');
            $table->string('nama_lengkap', 255);
            $table->enum('jenis_kelamin', ['ikhwan', 'akhwat']);
            $table->string('nomer_nisn', 20)->nullable();
            $table->string('nomer_nik', 20);
            $table->string('tempat_lahir', 100);
            $table->date('tanggal_lahir');
            $table->string('agama', 50)->default('Islam');
            $table->text('alamat_lengkap');
            $table->string('rt', 5);
            $table->string('rw', 5);
            $table->string('nama_dusun', 100)->nullable();
            $table->string('nama_kelurahan', 100);
            $table->string('kecamatan', 100);
            $table->string('kabupaten', 100);
            $table->string('provinsi', 100);
            $table->string('kode_pos', 10)->nullable();
            $table->string('nama_asal_sekolah', 255);
            $table->enum('tempat_tinggal', [
                'Bersama orang tua', 
                'Wali', 
                'Kos', 
                'Asrama', 
                'Panti Asuhan', 
                'Saudara kandung', 
                'Lainnya'
            ]);
            $table->enum('moda_transportasi', [
                'Jalan kaki', 
                'Kendaraan pribadi', 
                'Kendaraan Umum', 
                'Angkot', 
                'Pete-pete', 
                'Jemputan Sekolah', 
                'Ojek', 
                'Lainnya'
            ]);
            $table->string('nomor_telepon', 20);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('peserta_didik');
    }
};
