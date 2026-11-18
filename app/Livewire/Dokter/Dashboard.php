<?php

namespace App\Livewire\Dokter;

use App\Models\Pendaftaran;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Dashboard Dokter')]
class Dashboard extends Component
{
    public string $tanggal;

    public function mount(): void
    {
        $this->tanggal = Carbon::today()->toDateString();
    }

    public function render()
    {
        $user = Auth::user();
        $dokter = $user->dokter;

        $antreans = collect();
        $totalTerdaftar = 0;
        $totalSelesai = 0;
        $totalDibatalkan = 0;
        $totalPindahan = 0;

        if ($dokter) {
            $antreans = Pendaftaran::with([
                'pasien.asuransiPasiens.perusahaanAsuransi',
                'pemindahanDokters.dokterAsal',
            ])
                ->where('dokter_id', $dokter->id)
                ->whereDate('tanggal_daftar', $this->tanggal)
                ->orderBy('nomor_antrean')
                ->get();

            $totalTerdaftar = $antreans->where('status', 'terdaftar')->count();
            $totalSelesai = $antreans->where('status', 'selesai')->count();
            $totalDibatalkan = $antreans->where('status', 'dibatalkan')->count();
            $totalPindahan = $antreans->filter(fn ($a) => $a->pemindahanDokters->isNotEmpty())->count();
        }

        return view('livewire.dokter.dashboard', [
            'dokter' => $dokter,
            'antreans' => $antreans,
            'totalTerdaftar' => $totalTerdaftar,
            'totalSelesai' => $totalSelesai,
            'totalDibatalkan' => $totalDibatalkan,
            'totalPindahan' => $totalPindahan,
        ]);
    }
}
