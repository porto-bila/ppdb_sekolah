<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KonfirmasiPemberkasan extends Model
{
    use HasFactory;

    protected $table = 'konfirmasi_pemberkasan';

    protected $fillable = [
        'referensi_id',
        'status',
        'user_id',
        'catatan',
        'catatan_verifikasi',
        'verified_by',
        'verified_at',
    ];

    protected $casts = [
        'verified_at' => 'datetime',
    ];

    /**
     * \ ID relasi yang konfirmasi pemberkasan.
     */
    public function relasiId(): BelongsTo
    {
        return $this->belongsTo(RelasiId::class, 'referensi_id');
    }

    /**
     * pengguna (admin) yang memverifikasi dokumen.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * admin yang memverifikasi dokumen
     */
    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}
