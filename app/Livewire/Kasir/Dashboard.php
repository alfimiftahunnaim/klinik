<?php

namespace App\Livewire\Kasir;

use App\Models\Pembayaran;
use App\Models\Pendaftaran;
use Carbon\Carbon;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Dashboard Kasir & Tagihan')]
class Dashboard extends Component
{
    public string $tanggal;

    public function mount(): void
    {
        $this->tanggal = Carbon::today()->toDateString();
    }

    public function render()
    {
        // 1. Ambil seluruh kunjungan yang sudah berstatus selesai pada tanggal terpilih
        $kunjungans = Pendaftaran::with([
            'pasien.asuransiPasiens.perusahaanAsuransi',
            'dokter',
            'pemeriksaan.reseps.detailReseps.obat',
            'pembayaran.komponenBiayas',
            'pembayaran.klaims',
            'pembayaran.revisiTagihans',
        ])
            ->whereDate('tanggal_daftar', $this->tanggal)
            ->where('status', 'selesai')
            ->orderBy('nomor_antrean')
            ->get();

        // 2. Statistik Real-time
        // Antrean Siap Bayar (status selesai tapi transaksi belum ditutup)
        $antreanSiapBayar = $kunjungans->filter(function ($k) {
            return ! $k->pembayaran || ! $k->pembayaran->is_closed;
        })->count();

        // Total Pendapatan Lunas Hari Ini
        $totalPendapatanLunas = Pembayaran::whereDate('tanggal_bayar', $this->tanggal)
            ->where('status', 'lunas')
            ->sum('total_biaya');

        // Total Klaim / Ditanggung Asuransi Hari Ini (sinkron dengan rincian tagihan)
        $totalKlaimDiajukan = Pembayaran::whereHas('pendaftaran', function ($q) {
            $q->whereDate('tanggal_daftar', $this->tanggal);
        })->sum('total_ditanggung_asuransi');

        // Tagihan Belum Lunas / Tertunda Hari Ini
        $totalTagihanTertunda = Pembayaran::whereHas('pendaftaran', function ($q) {
            $q->whereDate('tanggal_daftar', $this->tanggal);
        })
            ->where('status', 'belum_lunas')
            ->sum('total_ditanggung_pasien');

        return view('livewire.kasir.dashboard', [
            'kunjungans' => $kunjungans,
            'antreanSiapBayar' => $antreanSiapBayar,
            'totalPendapatanLunas' => $totalPendapatanLunas,
            'totalKlaimDiajukan' => $totalKlaimDiajukan,
            'totalTagihanTertunda' => $totalTagihanTertunda,
        ]);
    }
}
