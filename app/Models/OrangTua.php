<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class OrangTua extends Model
{
    use HasFactory;

    protected $table = 'orang_tua';

    protected $fillable = [
        'peserta_id',
        // Data Ayah
        'nama_ayah',
        'nik_ayah',
        'tanggal_lahir_ayah',
        'tempat_lahir_ayah',
        'pendidikan_ayah',
        'pekerjaan_ayah',
        'penghasilan_ayah',
        'telepon_ayah',
        'email_ayah',
        // Data Ibu
        'nama_ibu',
        'nik_ibu',
        'tanggal_lahir_ibu',
        'tempat_lahir_ibu',
        'pendidikan_ibu',
        'pekerjaan_ibu',
        'penghasilan_ibu',
        'telepon_ibu',
        'email_ibu',
    ];

    protected $casts = [
        'tanggal_lahir_ayah' => 'date',
        'tanggal_lahir_ibu' => 'date',
    ];

    /**
     * peserta didik yang memiliki orang tua.
     */
    public function pesertaDidik(): BelongsTo
    {
        return $this->belongsTo(PesertaDidik::class, 'peserta_id');
    }

    /**
     * ID relasi untuk orang tua
     */
    public function relasiId(): HasOne
    {
        return $this->hasOne(RelasiId::class, 'orang_tua_id');
    }
}
