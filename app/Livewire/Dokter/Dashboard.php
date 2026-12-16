<?php

namespace App\Livewire\Dokter;

use App\Livewire\Concerns\HasRentangWaktuFilter;
use App\Models\Pendaftaran;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Dashboard Dokter')]
class Dashboard extends Component
{
    use HasRentangWaktuFilter;

    public string $filterStatus = 'semua';

    public string $search = '';

    public function mount(): void
    {
        $this->initRentangWaktu('hari_ini');
    }

    public function resetFilter(): void
    {
        $this->setPresetRentang('hari_ini');
        $this->filterStatus = 'semua';
        $this->search = '';
    }

    public function render()
    {
        [$startDate, $endDate] = $this->resolveRentangTanggal();

        $user = Auth::user();
        $dokter = $user->dokter;

        $antreans = collect();
        $totalTerdaftar = 0;
        $totalSelesai = 0;
        $totalDibatalkan = 0;
        $totalPindahan = 0;

        if ($dokter) {
            $allAntreans = Pendaftaran::with([
                'pasien.asuransiPasiens.perusahaanAsuransi',
                'pemindahanDokters.dokterAsal',
                'pemeriksaan',
            ])
                ->where('dokter_id', $dokter->id)
                ->whereDate('tanggal_daftar', '>=', $startDate)
                ->whereDate('tanggal_daftar', '<=', $endDate)
                ->orderByDesc('tanggal_daftar')
                ->orderBy('nomor_antrean')
                ->get();

            $searchTerm = mb_strtolower(trim($this->search));
            $filteredBySearch = $allAntreans->filter(function (Pendaftaran $item) use ($searchTerm) {
                if ($searchTerm === '') {
                    return true;
                }

                $nama = mb_strtolower($item->pasien->nama ?? '');
                $noRm = mb_strtolower($item->pasien->no_rm ?? '');
                $nik = mb_strtolower($item->pasien->nomor_identitas ?? '');

                return str_contains($nama, $searchTerm)
                    || str_contains($noRm, $searchTerm)
                    || str_contains($nik, $searchTerm);
            });

            $totalTerdaftar = $filteredBySearch->where('status', 'terdaftar')->count();
            $totalSelesai = $filteredBySearch->where('status', 'selesai')->count();
            $totalDibatalkan = $filteredBySearch->where('status', 'dibatalkan')->count();
            $totalPindahan = $filteredBySearch->filter(fn ($a) => $a->pemindahanDokters->isNotEmpty())->count();

            $antreans = match ($this->filterStatus) {
                'terdaftar' => $filteredBySearch->where('status', 'terdaftar'),
                'selesai' => $filteredBySearch->where('status', 'selesai'),
                'dibatalkan' => $filteredBySearch->where('status', 'dibatalkan'),
                'pindahan' => $filteredBySearch->filter(fn ($a) => $a->pemindahanDokters->isNotEmpty()),
                default => $filteredBySearch,
            };

            $antreans = $antreans->values();
        }

        return view('livewire.dokter.dashboard', [
            'dokter' => $dokter,
            'antreans' => $antreans,
            'totalTerdaftar' => $totalTerdaftar,
            'totalSelesai' => $totalSelesai,
            'totalDibatalkan' => $totalDibatalkan,
            'totalPindahan' => $totalPindahan,
            'startDate' => $startDate,
            'endDate' => $endDate,
        ]);
    }
}
