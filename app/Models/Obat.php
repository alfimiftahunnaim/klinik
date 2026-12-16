<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Obat extends Model
{
    use HasFactory;

    protected $table = 'obats';

    protected $fillable = [
        'kode_obat',
        'nama_obat',
        'satuan',
        'harga',
        'stok',
        'stok_minimum',
    ];

    protected $attributes = [
        'satuan' => 'Strip/Tablet',
        'stok' => 0,
        'stok_minimum' => 10,
    ];

    protected function casts(): array
    {
        return [
            'harga' => 'decimal:2',
            'stok' => 'integer',
            'stok_minimum' => 'integer',
        ];
    }

    public function detailReseps(): HasMany
    {
        return $this->hasMany(DetailResep::class, 'obat_id');
    }

    public function stokObatLogs(): HasMany
    {
        return $this->hasMany(StokObatLog::class, 'obat_id');
    }
}
