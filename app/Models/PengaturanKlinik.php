<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengaturanKlinik extends Model
{
    protected $table = 'pengaturan_kliniks';

    protected $fillable = [
        'kunci',
        'nilai',
        'keterangan',
    ];

    /**
     * Ambil nilai pengaturan numerik dengan fallback aman.
     */
    public static function getNilaiFloat(string $kunci, float $default): float
    {
        $record = static::where('kunci', $kunci)->first();

        if (! $record || ! is_numeric($record->nilai)) {
            return $default;
        }

        return (float) $record->nilai;
    }
}
