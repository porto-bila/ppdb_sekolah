<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class DataPeriodik extends Model
{
    use HasFactory;

    protected $table = 'data_periodik';

    protected $fillable = [
        'peserta_id',
        'tinggi_badan',
        'berat_badan',
        'jumlah_saudara_kandung',
        'anak_ke',
        'jarak_tempuh_sekolah',
        'waktu_tempuh_sekolah',
    ];

    /**
     * peserta didik yang ada data periodik.
     */
    public function pesertaDidik(): BelongsTo
    {
        return $this->belongsTo(PesertaDidik::class, 'peserta_id');
    }

    /**
     * ID relasi untuk data periodik
     */
    public function relasiId(): HasOne
    {
        return $this->hasOne(RelasiId::class, 'data_periodik_id');
    }
}
