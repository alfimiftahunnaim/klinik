<?php

namespace App\Services;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;

class AuditLogger
{
    /**
     * Catat aktivitas pengguna/sistem ke tabel activity_logs dengan zona waktu Asia/Jakarta.
     */
    public static function log(
        string $modul,
        string $aksi,
        string $deskripsi,
        ?string $refTipe = null,
        ?int $refId = null,
        ?int $userId = null,
        ?string $role = null
    ): ActivityLog {
        $user = Auth::user();
        $waktu = now('Asia/Jakarta');

        $log = new ActivityLog([
            'user_id' => $userId ?? $user?->id,
            'role' => $role ?? ($user?->role ?? 'system'),
            'modul' => $modul,
            'aksi' => $aksi,
            'deskripsi' => $deskripsi,
            'referensi_tipe' => $refTipe,
            'referensi_id' => $refId,
        ]);

        $log->created_at = $waktu;
        $log->updated_at = $waktu;
        $log->save();

        return $log;
    }
}
