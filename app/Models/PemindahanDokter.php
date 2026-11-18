<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PemindahanDokter extends Model
{
    use HasFactory;

    protected $table = 'pemindahan_dokters';

    protected $fillable = [
        'pendaftaran_id',
        'dokter_asal_id',
        'dokter_tujuan_id',
        'waktu_pindah',
        'alasan',
        'petugas_id',
    ];

    protected function casts(): array
    {
        return [
            'waktu_pindah' => 'datetime',
        ];
    }

    public function pendaftaran(): BelongsTo
    {
        return $this->belongsTo(Pendaftaran::class, 'pendaftaran_id');
    }

    public function dokterAsal(): BelongsTo
    {
        return $this->belongsTo(Dokter::class, 'dokter_asal_id');
    }

    public function dokterTujuan(): BelongsTo
    {
        return $this->belongsTo(Dokter::class, 'dokter_tujuan_id');
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }
}
