<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pendaftaran extends Model
{
    use HasFactory;

    protected $table = 'pendaftaran';

    protected $fillable = [
        'user_id',
        'no_peserta',
        'jenjang_pendidikan',
        'jenis_pendaftaran',
        'ijazah_pendidikan',
        'foto_peserta',
        'catatan',
    ];

    /**
     * pengguna yang memiliki pendaftaran
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * peserta didik untuk pendaftaran
     */
    public function pesertaDidik(): HasOne
    {
        return $this->hasOne(PesertaDidik::class);
    }

    /**
     *ID relasi untuk pendaftaran
     */
    public function relasiId(): HasOne
    {
        return $this->hasOne(RelasiId::class);
    }

    /**
     *  konfirmasi pemberkasan pendaftaran (relasi Id)
     */
    public function konfirmasiPemberkasan(): HasOneThrough
    {
        return $this->hasOneThrough(
            KonfirmasiPemberkasan::class,
            RelasiId::class,
            'pendaftaran_id', 
            'referensi_id',   
            'id',             
            'id'          
        );
    }

    /**
     * berkas peserta untuk pendaftaran
     */
    public function berkasPeserta(): HasMany
    {
        return $this->hasMany(BerkasPeserta::class);
    }

    /**
     * pengumuman hasil pendaftaran (pesertaDidik)
     */
    public function pengumumanHasil(): HasOneThrough
    {
        return $this->hasOneThrough(
            PengumumanHasil::class,
            PesertaDidik::class,
            'pendaftaran_id', 
            'peserta_id',     
            'id',             
            'id'       
        );
    }

    /**
     *  nomor peserta otomatis unik
     */
    public static function generateNomorPeserta(): string
    {
        $year = date('Y');
        $lastNumber = static::where('no_peserta', 'like', $year . '%')
            ->orderBy('no_peserta', 'desc')
            ->first();

        if ($lastNumber) {
            $lastNum = (int) substr($lastNumber->no_peserta, 4);
            $newNum = $lastNum + 1;
        } else {
            $newNum = 1;
        }

        return $year . str_pad($newNum, 4, '0', STR_PAD_LEFT);
    }
}
