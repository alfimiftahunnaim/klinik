<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Resep extends Model
{
    use HasFactory;

    protected $table = 'reseps';

    protected $fillable = [
        'pemeriksaan_id',
        'tanggal_resep',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_resep' => 'date',
        ];
    }

    public function pemeriksaan(): BelongsTo
    {
        return $this->belongsTo(Pemeriksaan::class, 'pemeriksaan_id');
    }

    public function detailReseps(): HasMany
    {
        return $this->hasMany(DetailResep::class, 'resep_id');
    }
}
