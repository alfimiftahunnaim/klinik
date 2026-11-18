<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Klaim extends Model
{
    use HasFactory;

    protected $table = 'klaims';

    protected $fillable = [
        'pembayaran_id',
        'perusahaan_asuransi_id',
        'prioritas',
        'jumlah_diajukan',
        'jumlah_disetujui',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'jumlah_diajukan' => 'decimal:2',
            'jumlah_disetujui' => 'decimal:2',
        ];
    }

    public function pembayaran(): BelongsTo
    {
        return $this->belongsTo(Pembayaran::class, 'pembayaran_id');
    }

    public function perusahaanAsuransi(): BelongsTo
    {
        return $this->belongsTo(PerusahaanAsuransi::class, 'perusahaan_asuransi_id');
    }
}
