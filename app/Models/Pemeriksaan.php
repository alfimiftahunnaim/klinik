<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Pemeriksaan extends Model
{
    use HasFactory;

    protected $table = 'pemeriksaans';

    protected $fillable = [
        'pendaftaran_id',
        'dokter_id',
        'waktu_pemeriksaan',
        'tekanan_darah',
        'suhu_tubuh',
        'nadi',
        'berat_badan',
        'keluhan',
        'hasil_pemeriksaan',
        'catatan_tambahan',
    ];

    protected function casts(): array
    {
        return [
            'waktu_pemeriksaan' => 'datetime',
            'suhu_tubuh' => 'decimal:1',
            'nadi' => 'integer',
            'berat_badan' => 'decimal:2',
        ];
    }

    public function pendaftaran(): BelongsTo
    {
        return $this->belongsTo(Pendaftaran::class, 'pendaftaran_id');
    }

    public function dokter(): BelongsTo
    {
        return $this->belongsTo(Dokter::class, 'dokter_id');
    }

    public function diagnosisPemeriksaans(): HasMany
    {
        return $this->hasMany(DiagnosisPemeriksaan::class, 'pemeriksaan_id');
    }

    public function tindakanPemeriksaans(): HasMany
    {
        return $this->hasMany(TindakanPemeriksaan::class, 'pemeriksaan_id');
    }

    public function reseps(): HasMany
    {
        return $this->hasMany(Resep::class, 'pemeriksaan_id');
    }

    public function resep(): HasOne
    {
        return $this->hasOne(Resep::class, 'pemeriksaan_id')->latestOfMany();
    }
}
