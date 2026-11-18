<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DiagnosisPemeriksaan extends Model
{
    use HasFactory;

    protected $table = 'diagnosis_pemeriksaans';

    protected $fillable = [
        'pemeriksaan_id',
        'diagnosis_id',
        'waktu_catat',
        'aktif',
    ];

    protected function casts(): array
    {
        return [
            'waktu_catat' => 'datetime',
            'aktif' => 'boolean',
        ];
    }

    public function pemeriksaan(): BelongsTo
    {
        return $this->belongsTo(Pemeriksaan::class, 'pemeriksaan_id');
    }

    public function katalogDiagnosis(): BelongsTo
    {
        return $this->belongsTo(KatalogDiagnosis::class, 'diagnosis_id');
    }
}
