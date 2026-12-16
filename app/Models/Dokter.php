<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Dokter extends Model
{
    use HasFactory;

    protected $table = 'dokters';

    protected $fillable = [
        'user_id',
        'kode_dokter',
        'nama',
        'spesialis',
        'no_telepon',
        'persentase_fee_dokter',
    ];

    protected $attributes = [
        'persentase_fee_dokter' => 60.00,
    ];

    protected function casts(): array
    {
        return [
            'persentase_fee_dokter' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function jadwalPrakteks(): HasMany
    {
        return $this->hasMany(JadwalPraktek::class, 'dokter_id');
    }

    public function kehadiranDokters(): HasMany
    {
        return $this->hasMany(KehadiranDokter::class, 'dokter_id');
    }

    public function pendaftarans(): HasMany
    {
        return $this->hasMany(Pendaftaran::class, 'dokter_id');
    }

    public function pemeriksaans(): HasMany
    {
        return $this->hasMany(Pemeriksaan::class, 'dokter_id');
    }

    public function pemindahanAsal(): HasMany
    {
        return $this->hasMany(PemindahanDokter::class, 'dokter_asal_id');
    }

    public function pemindahanTujuan(): HasMany
    {
        return $this->hasMany(PemindahanDokter::class, 'dokter_tujuan_id');
    }
}
