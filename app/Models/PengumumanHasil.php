<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class PengumumanHasil extends Model
{
    use HasFactory;

    protected $table = 'pengumuman_hasil';

    protected $fillable = [
        'peserta_id',
        'status_seleksi',
        'catatan',
    ];

    /**
     * peserta didik yang memiliki pengumuman 
     */
    public function pesertaDidik(): BelongsTo
    {
        return $this->belongsTo(PesertaDidik::class, 'peserta_id');
    }

    /**
     *ID hubungan untuk pengumuman hasil.
     */
    public function relasiId(): HasOne
    {
        return $this->hasOne(RelasiId::class, 'pengumuman_id');
    }
    
    /**
     * pendaftaran melalui peserta didik.
     */
    public function pendaftaran(): BelongsTo
    {
        return $this->belongsTo(Pendaftaran::class, 'peserta_id', 'peserta_id');
    }
}
