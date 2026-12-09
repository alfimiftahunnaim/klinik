<?php

namespace App\Livewire\Admin;

use App\Models\Dokter;
use App\Models\Pendaftaran;
use Carbon\Carbon;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Dashboard Loket')]
class Dashboard extends Component
{
    public string $tanggal;

    public function mount(): void
    {
        $this->tanggal = now('Asia/Jakarta')->toDateString();
    }

    /**
     * Batalkan pendaftaran pasien (Kondisi Khusus 5: Pasien membatalkan pemeriksaan).
     */
    public function batalkanPendaftaran(int $pendaftaranId): void
    {
        $pendaftaran = Pendaftaran::findOrFail($pendaftaranId);

        if ($pendaftaran->status === 'terdaftar') {
            $pendaftaran->update(['status' => 'dibatalkan']);
            session()->flash('success', "Pendaftaran pasien {$pendaftaran->pasien->nama} (Antrean #{$pendaftaran->nomor_antrean}) berhasil dibatalkan.");
        } else {
            session()->flash('error', 'Hanya pendaftaran dengan status terdaftar yang dapat dibatalkan.');
        }
    }

    public function render()
    {
        // 1. Hari dalam Bahasa Indonesia
        $dayEnglish = Carbon::parse($this->tanggal)->format('l');
        $dayMap = [
            'Sunday' => 'Minggu',
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu',
        ];
        $hariIndonesia = $dayMap[$dayEnglish] ?? 'Senin';

        // 2. Statistik
        $antreans = Pendaftaran::with(['pasien', 'dokter'])
            ->whereDate('tanggal_daftar', $this->tanggal)
            ->orderBy('nomor_antrean')
            ->get();

        $totalTerdaftar = $antreans->where('status', 'terdaftar')->count();
        $totalSelesai = $antreans->where('status', 'selesai')->count();
        $totalDibatalkan = $antreans->where('status', 'dibatalkan')->count();

        // Dokter yang bertugas hari ini (memiliki jadwal di hari ini dan tidak_hadir = false)
        $dokterBertugas = Dokter::whereHas('jadwalPrakteks', function ($q) use ($hariIndonesia) {
            $q->where('hari', $hariIndonesia);
        })->whereDoesntHave('kehadiranDokters', function ($q) {
            $q->whereDate('tanggal', $this->tanggal)->where('status', 'tidak_hadir');
        })->count();

        return view('livewire.admin.dashboard', [
            'antreans' => $antreans,
            'totalTerdaftar' => $totalTerdaftar,
            'totalSelesai' => $totalSelesai,
            'totalDibatalkan' => $totalDibatalkan,
            'dokterBertugas' => $dokterBertugas,
            'hariIndonesia' => $hariIndonesia,
        ]);
    }
}
