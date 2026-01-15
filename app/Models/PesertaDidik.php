<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class PesertaDidik extends Model
{
    use HasFactory;

    protected $table = 'peserta_didik';

    protected $fillable = [
        'pendaftaran_id',
        'nama_lengkap',
        'jenis_kelamin',
        'nomer_nisn',
        'nomer_nik',
        'tempat_lahir',
        'tanggal_lahir',
        'agama',
        'alamat_lengkap',
        'rt',
        'rw',
        'nama_dusun',
        'nama_kelurahan',
        'kecamatan',
        'kabupaten',
        'provinsi',
        'kode_pos',
        'nama_asal_sekolah',
        'tempat_tinggal',
        'moda_transportasi',
        'nomor_telepon',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
    ];

    /**
     * pendaftaran yang memiliki peserta didik.
     */
    public function pendaftaran(): BelongsTo
    {
        return $this->belongsTo(Pendaftaran::class);
    }

    /**
     * data periodik untuk peserta didik.
     */
    public function dataPeriodik(): HasOne
    {
        return $this->hasOne(DataPeriodik::class, 'peserta_id');
    }

    /**
     * orang tua untuk peserta didik.
     */
    public function orangTua(): HasOne
    {
        return $this->hasOne(OrangTua::class, 'peserta_id');
    }

    /**
     * wali murid untuk peserta didik
     */
    public function waliMurid(): HasOne
    {
        return $this->hasOne(WaliMurid::class, 'peserta_id');
    }

    /**
     * berkas untuk peserta didik.
     */
    public function berkasPeserta(): HasOne
    {
        return $this->hasOne(BerkasPeserta::class, 'peserta_id');
    }

    /**
     * pengumuman hasil untuk peserta didik
     */
    public function pengumumanHasil(): HasOne
    {
        return $this->hasOne(PengumumanHasil::class, 'peserta_id');
    }

    /**
     * ID relasi untuk peserta didik
     */
    public function relasiId(): HasOne
    {
        return $this->hasOne(RelasiId::class, 'peserta_id');
    }
}
