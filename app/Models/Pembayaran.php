<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pembayaran extends Model
{
    use HasFactory;

    protected $table = 'pembayarans';

    protected $fillable = [
        'pendaftaran_id',
        'tanggal_bayar',
        'total_biaya',
        'total_ditanggung_asuransi',
        'total_ditanggung_pasien',
        'status',
        'is_closed',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_bayar' => 'datetime',
            'total_biaya' => 'decimal:2',
            'total_ditanggung_asuransi' => 'decimal:2',
            'total_ditanggung_pasien' => 'decimal:2',
            'is_closed' => 'boolean',
        ];
    }

    public function pendaftaran(): BelongsTo
    {
        return $this->belongsTo(Pendaftaran::class, 'pendaftaran_id');
    }

    public function komponenBiayas(): HasMany
    {
        return $this->hasMany(KomponenBiaya::class, 'pembayaran_id');
    }

    public function klaims(): HasMany
    {
        return $this->hasMany(Klaim::class, 'pembayaran_id');
    }

    public function revisiTagihans(): HasMany
    {
        return $this->hasMany(RevisiTagihan::class, 'pembayaran_id');
    }
}
