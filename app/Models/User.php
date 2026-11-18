<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Profil dokter yang terhubung dengan user ini.
     */
    public function dokter(): HasOne
    {
        return $this->hasOne(Dokter::class, 'user_id');
    }

    /**
     * Riwayat kehadiran dokter yang diupdate oleh user ini.
     */
    public function kehadiranDokters(): HasMany
    {
        return $this->hasMany(KehadiranDokter::class, 'updated_by');
    }

    /**
     * Catatan pemindahan dokter yang diproses oleh petugas ini.
     */
    public function pemindahanDokters(): HasMany
    {
        return $this->hasMany(PemindahanDokter::class, 'petugas_id');
    }
}
