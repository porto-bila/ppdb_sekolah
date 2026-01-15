<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class RelasiId extends Model
{
    use HasFactory;

    protected $table = 'relasi_id';

    protected $fillable = [
        'user_id',
        'pendaftaran_id',
        'peserta_id',
        'data_periodik_id',
        'orang_tua_id',
        'wali_id',
        'berkas_id',
        'pengumuman_id',
    ];

    /**
     * pengguna yang memiliki ID relasi 
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * pendaftaran yang memiliki ID relasi.
     */
    public function pendaftaran(): BelongsTo
    {
        return $this->belongsTo(Pendaftaran::class);
    }

    /**
     * peserta didik yang memiliki ID relasi.
     */
    public function pesertaDidik(): BelongsTo
    {
        return $this->belongsTo(PesertaDidik::class, 'peserta_id');
    }

    /**
     * data periodik yang memiliki ID relasi
     */
    public function dataPeriodik(): BelongsTo
    {
        return $this->belongsTo(DataPeriodik::class, 'data_periodik_id');
    }

    /**
     *orang tua yang memiliki ID relasi
     */
    public function orangTua(): BelongsTo
    {
        return $this->belongsTo(OrangTua::class, 'orang_tua_id');
    }

    /**
     *  wali murid ke relasi ID.
     */
    public function waliMurid(): BelongsTo
    {
        return $this->belongsTo(WaliMurid::class, 'wali_id');
    }

    /**
     * \ berkas peserta ke relasi ID.
     */
    public function berkasPeserta(): BelongsTo
    {
        return $this->belongsTo(BerkasPeserta::class, 'berkas_id');
    }

    /**
     * \pengumuman hasil ke relasi ID.
     */
    public function pengumumanHasil(): BelongsTo
    {
        return $this->belongsTo(PengumumanHasil::class, 'pengumuman_id');
    }

    /**
     *  konfirmasi pemberkasan ke relasi ID.
     */
    public function konfirmasiPemberkasan(): HasOne
    {
        return $this->hasOne(KonfirmasiPemberkasan::class, 'referensi_id');
    }
}
