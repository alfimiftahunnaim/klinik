<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KatalogTindakan extends Model
{
    use HasFactory;

    protected $table = 'katalog_tindakans';

    protected $fillable = [
        'kode_tindakan',
        'nama_tindakan',
        'tarif',
        'aktif',
    ];

    protected $attributes = [
        'aktif' => true,
    ];

    protected function casts(): array
    {
        return [
            'tarif' => 'decimal:2',
            'aktif' => 'boolean',
        ];
    }

    public function tindakanPemeriksaans(): HasMany
    {
        return $this->hasMany(TindakanPemeriksaan::class, 'tindakan_id');
    }
}
