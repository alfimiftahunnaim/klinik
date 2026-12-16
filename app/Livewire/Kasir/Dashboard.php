<?php

namespace App\Livewire\Kasir;

use App\Livewire\Concerns\HasRentangWaktuFilter;
use App\Models\Pembayaran;
use App\Models\Pendaftaran;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Dashboard Kasir & Tagihan')]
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

        // 1. Ambil seluruh kunjungan berstatus selesai pada rentang tanggal terpilih
        $allKunjungans = Pendaftaran::with([
            'pasien.asuransiPasiens.perusahaanAsuransi',
            'dokter',
            'pemeriksaan.reseps.detailReseps.obat',
            'pembayaran.komponenBiayas',
            'pembayaran.klaims',
            'pembayaran.revisiTagihans',
        ])
            ->whereDate('tanggal_daftar', '>=', $startDate)
            ->whereDate('tanggal_daftar', '<=', $endDate)
            ->where('status', 'selesai')
            ->orderByDesc('tanggal_daftar')
            ->orderBy('nomor_antrean')
            ->get();

        // 2. Filter pencarian pasien (Nama / No. RM / NIK)
        $searchTerm = mb_strtolower(trim($this->search));
        $filteredBySearch = $allKunjungans->filter(function (Pendaftaran $item) use ($searchTerm) {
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

        // 3. Filter Status Pembayaran
        $kunjungans = match ($this->filterStatus) {
            'belum_bayar' => $filteredBySearch->filter(fn (Pendaftaran $k) => ! $k->pembayaran),
            'lunas' => $filteredBySearch->filter(fn (Pendaftaran $k) => $k->pembayaran && $k->pembayaran->status === 'lunas'),
            'belum_lunas' => $filteredBySearch->filter(fn (Pendaftaran $k) => $k->pembayaran && $k->pembayaran->status === 'belum_lunas'),
            'klaim_diajukan' => $filteredBySearch->filter(
                fn (Pendaftaran $k) => $k->pembayaran && $k->pembayaran->klaims->where('status', 'diajukan')->isNotEmpty()
            ),
            default => $filteredBySearch,
        };

        $kunjungans = $kunjungans->values();

        // 4. Statistik Real-time dalam rentang tanggal
        $antreanSiapBayar = $allKunjungans->filter(function ($k) {
            return ! $k->pembayaran || ! $k->pembayaran->is_closed;
        })->count();

        $totalPendapatanLunas = (float) Pembayaran::whereDate('tanggal_bayar', '>=', $startDate)
            ->whereDate('tanggal_bayar', '<=', $endDate)
            ->where('status', 'lunas')
            ->sum('total_biaya');

        $totalKlaimDiajukan = (float) Pembayaran::whereHas('pendaftaran', function ($q) use ($startDate, $endDate) {
            $q->whereDate('tanggal_daftar', '>=', $startDate)
                ->whereDate('tanggal_daftar', '<=', $endDate);
        })->sum('total_ditanggung_asuransi');

        $totalTagihanTertunda = (float) Pembayaran::whereHas('pendaftaran', function ($q) use ($startDate, $endDate) {
            $q->whereDate('tanggal_daftar', '>=', $startDate)
                ->whereDate('tanggal_daftar', '<=', $endDate);
        })
            ->where('status', 'belum_lunas')
            ->sum('total_ditanggung_pasien');

        return view('livewire.kasir.dashboard', [
            'kunjungans' => $kunjungans,
            'antreanSiapBayar' => $antreanSiapBayar,
            'totalPendapatanLunas' => $totalPendapatanLunas,
            'totalKlaimDiajukan' => $totalKlaimDiajukan,
            'totalTagihanTertunda' => $totalTagihanTertunda,
            'startDate' => $startDate,
            'endDate' => $endDate,
        ]);
    }
}
