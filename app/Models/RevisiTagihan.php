<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RevisiTagihan extends Model
{
    use HasFactory;

    protected $table = 'revisi_tagihans';

    protected $fillable = [
        'pembayaran_id',
        'waktu',
        'selisih',
        'alasan',
    ];

    protected function casts(): array
    {
        return [
            'waktu' => 'datetime',
            'selisih' => 'decimal:2',
        ];
    }

    public function pembayaran(): BelongsTo
    {
        return $this->belongsTo(Pembayaran::class, 'pembayaran_id');
    }
}
