<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KomponenBiaya extends Model
{
    use HasFactory;

    protected $table = 'komponen_biayas';

    protected $fillable = [
        'pembayaran_id',
        'jenis',
        'jumlah',
        'ditanggung_asuransi',
        'ditanggung_pasien',
        'status_bayar',
    ];

    protected function casts(): array
    {
        return [
            'jumlah' => 'decimal:2',
            'ditanggung_asuransi' => 'decimal:2',
            'ditanggung_pasien' => 'decimal:2',
        ];
    }

    public function pembayaran(): BelongsTo
    {
        return $this->belongsTo(Pembayaran::class, 'pembayaran_id');
    }
}
