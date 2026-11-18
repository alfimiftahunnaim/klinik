<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PerusahaanAsuransi extends Model
{
    use HasFactory;

    protected $table = 'perusahaan_asuransis';

    protected $fillable = [
        'kode_asuransi',
        'nama',
    ];

    public function asuransiPasiens(): HasMany
    {
        return $this->hasMany(AsuransiPasien::class, 'perusahaan_asuransi_id');
    }

    public function klaims(): HasMany
    {
        return $this->hasMany(Klaim::class, 'perusahaan_asuransi_id');
    }
}
