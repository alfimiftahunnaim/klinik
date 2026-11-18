<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AsuransiPasien extends Model
{
    use HasFactory;

    protected $table = 'asuransi_pasiens';

    protected $fillable = [
        'pasien_id',
        'perusahaan_asuransi_id',
        'nomor_polis',
        'prioritas',
    ];

    public function pasien(): BelongsTo
    {
        return $this->belongsTo(Pasien::class, 'pasien_id');
    }

    public function perusahaanAsuransi(): BelongsTo
    {
        return $this->belongsTo(PerusahaanAsuransi::class, 'perusahaan_asuransi_id');
    }
}
