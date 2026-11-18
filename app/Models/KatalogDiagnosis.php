<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KatalogDiagnosis extends Model
{
    use HasFactory;

    protected $table = 'katalog_diagnosis';

    protected $fillable = [
        'kode_icd',
        'nama_diagnosis',
    ];

    public function diagnosisPemeriksaans(): HasMany
    {
        return $this->hasMany(DiagnosisPemeriksaan::class, 'diagnosis_id');
    }
}
