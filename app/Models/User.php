<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    
    protected $fillable = [
        'nama',
        'email',
        'password',
        'role',
    ];

    /**
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     *] pendaftaran ke user.
     */
    public function pendaftaran(): HasOne
    {
        return $this->hasOne(Pendaftaran::class);
    }

    /**
     * relasi ID ke user.
     */
    public function relasiId(): HasOne
    {
        return $this->hasOne(RelasiId::class);
    }

    /**
     *  konfirmasi pemberkasan verified ke user (admin).
     */
    public function konfirmasiPemberkasan(): HasMany
    {
        return $this->hasMany(KonfirmasiPemberkasan::class);
    }

    /**
     * Check user  admin.
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    
    public function isUser(): bool
    {
        return $this->role === 'user';
    }

    /**

* Mendapatkan nama pengguna ( 'nama')
*/
    public function getNameAttribute(): string
    {
        return $this->nama ?? '';
    }
}
