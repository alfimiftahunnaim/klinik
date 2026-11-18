<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TindakanPemeriksaan extends Model
{
    use HasFactory;

    protected $table = 'tindakan_pemeriksaans';

    protected $fillable = [
        'pemeriksaan_id',
        'tindakan_id',
        'jumlah',
        'tarif_saat_itu',
    ];

    protected function casts(): array
    {
        return [
            'jumlah' => 'integer',
            'tarif_saat_itu' => 'decimal:2',
        ];
    }

    public function pemeriksaan(): BelongsTo
    {
        return $this->belongsTo(Pemeriksaan::class, 'pemeriksaan_id');
    }

    public function katalogTindakan(): BelongsTo
    {
        return $this->belongsTo(KatalogTindakan::class, 'tindakan_id');
    }
}
