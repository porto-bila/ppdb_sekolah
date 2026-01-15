<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class BerkasPeserta extends Model
{
    use HasFactory;

    protected $table = 'berkas_peserta';

    protected $fillable = [
        'peserta_id',
        'akta_kelahiran',
        'kartu_nisn',
        'kartu_keluarga',
        'ktp_ortu',
        'ijazah',
        'rapor',
        'pas_foto',
        'surat_mutasi_pindah',
        'berkas_pindahan',
        'formulir_pendaftaran',
    ];

    /**
     * peserta didik yang memiliki berkas.
     */
    public function pesertaDidik(): BelongsTo
    {
        return $this->belongsTo(PesertaDidik::class, 'peserta_id');
    }

    /**
     *  relasi ID ke berkas.
     */
    public function relasiId(): HasOne
    {
        return $this->hasOne(RelasiId::class, 'berkas_id');
    }
}
