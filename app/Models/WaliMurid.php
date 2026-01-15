<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class WaliMurid extends Model
{
    use HasFactory;

    protected $table = 'wali_murid';

    protected $fillable = [
        'peserta_id',
        'nama_wali_murid',
        'nik_wali_murid',
        'tanggal_lahir_wali',
        'tempat_lahir_wali',
        'pendidikan_wali',
        'pekerjaan_wali',
        'penghasilan_wali',
        'telepon_wali',
        'email_wali',
    ];

    protected $casts = [
        'tanggal_lahir_wali' => 'date',
    ];

    /**
     *  peserta didikke wali murid.
     */
    public function pesertaDidik(): BelongsTo
    {
        return $this->belongsTo(PesertaDidik::class, 'peserta_id');
    }

    /**
     *  relasi ID ke wali murid.
     */
    public function relasiId(): HasOne
    {
        return $this->hasOne(RelasiId::class, 'wali_id');
    }
}
