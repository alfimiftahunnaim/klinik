<?php

namespace App\Livewire\Admin;

use App\Livewire\Concerns\HasRentangWaktuFilter;
use App\Models\ActivityLog;
use App\Models\Dokter;
use App\Models\Klaim;
use App\Models\Obat;
use App\Models\Pembayaran;
use App\Models\Pendaftaran;
use App\Models\PengaturanKlinik;
use App\Models\PerusahaanAsuransi;
use App\Models\StokObatLog;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Pusat Laporan & Audit Log')]
class LaporanAudit extends Component
{
    use HasRentangWaktuFilter;

    public string $tabAktif = 'jasa_medis';

    public string $filterDokterId = '';

    public string $modul = '';

    public string $searchAudit = '';

    public string $filterStatusKeuangan = 'semua';

    public function mount(): void
    {
        $this->initRentangWaktu('bulan_ini');
    }

    public function resetFilter(): void
    {
        $this->setPresetRentang('bulan_ini');
        $this->filterDokterId = '';
        $this->modul = '';
        $this->searchAudit = '';
        $this->filterStatusKeuangan = 'semua';
    }

    public function render()
    {
        [$startDate, $endDate] = $this->resolveRentangTanggal();

        $dokters = Dokter::orderBy('nama')->get();
        $defaultBiayaPendaftaran = PengaturanKlinik::getNilaiFloat('biaya_pendaftaran', 25000);
        $defaultBiayaPemeriksaan = PengaturanKlinik::getNilaiFloat('biaya_pemeriksaan', 50000);

        // =========================================================================
        // QUERY DASAR KUNJUNGAN SELESAI PADA RENTANG WAKTU (UNTUK TAB 1 & TAB 2)
        // =========================================================================
        $kunjungansSelesai = Pendaftaran::with([
            'pasien',
            'dokter',
            'pemeriksaan.diagnosisPemeriksaans.katalogDiagnosis',
            'pemeriksaan.tindakanPemeriksaans.katalogTindakan',
            'pemeriksaan.reseps.detailReseps.obat',
            'pembayaran.komponenBiayas',
            'pembayaran.klaims.perusahaanAsuransi',
        ])
            ->where('status', 'selesai')
            ->whereHas('pemeriksaan')
            ->whereDate('tanggal_daftar', '>=', $startDate)
            ->whereDate('tanggal_daftar', '<=', $endDate)
            ->when($this->filterDokterId !== '', fn ($q) => $q->where('dokter_id', (int) $this->filterDokterId))
            ->orderByDesc('tanggal_daftar')
            ->orderByDesc('id')
            ->get();

        // =========================================================================
        // TAB 1: JASA MEDIS & RINCIAN FEE / GAJI DOKTER
        // =========================================================================
        $detailFeePasien = $kunjungansSelesai->map(function (Pendaftaran $kunjungan) use ($defaultBiayaPendaftaran, $defaultBiayaPemeriksaan) {
            $pemeriksaan = $kunjungan->pemeriksaan;
            $dokter = $kunjungan->dokter;
            $pembayaran = $kunjungan->pembayaran;

            $komponenMap = $pembayaran?->komponenBiayas?->keyBy('jenis') ?? collect();

            $biayaDaftar = $komponenMap->has('pendaftaran')
                ? (float) $komponenMap->get('pendaftaran')->jumlah
                : $defaultBiayaPendaftaran;

            $biayaPeriksa = $komponenMap->has('pemeriksaan')
                ? (float) $komponenMap->get('pemeriksaan')->jumlah
                : $defaultBiayaPemeriksaan;

            $biayaTindakan = $komponenMap->has('tindakan')
                ? (float) $komponenMap->get('tindakan')->jumlah
                : (float) $pemeriksaan->tindakanPemeriksaans->sum(fn ($t) => (float) $t->jumlah * (float) $t->tarif_saat_itu);

            $biayaObat = $komponenMap->has('obat')
                ? (float) $komponenMap->get('obat')->jumlah
                : 0.0;

            $totalTagihan = $pembayaran
                ? (float) $pembayaran->total_biaya
                : ($biayaDaftar + $biayaPeriksa + $biayaTindakan + $biayaObat);

            $nilaiJasaMedis = $biayaPeriksa + $biayaTindakan;
            $persentaseFee = (float) ($dokter?->persentase_fee_dokter ?? 60.0);
            $nominalFeeDokter = round($nilaiJasaMedis * ($persentaseFee / 100), 2);

            $statusPembayaran = $this->resolveStatusPembayaranLabel($pembayaran);

            $diagnosisAktif = $pemeriksaan->diagnosisPemeriksaans
                ->where('aktif', true)
                ->map(fn ($d) => "[{$d->katalogDiagnosis->kode_icd}] {$d->katalogDiagnosis->nama_diagnosis}")
                ->values();

            $daftarTindakan = $pemeriksaan->tindakanPemeriksaans
                ->map(fn ($t) => "{$t->katalogTindakan->nama_tindakan} ({$t->jumlah}x)")
                ->values();

            return [
                'pendaftaran_id' => $kunjungan->id,
                'waktu_wib' => ($pemeriksaan->waktu_pemeriksaan ?? $kunjungan->created_at)?->timezone('Asia/Jakarta'),
                'tanggal_daftar' => $kunjungan->tanggal_daftar,
                'pasien_nama' => $kunjungan->pasien?->nama ?? '-',
                'pasien_no_rm' => $kunjungan->pasien?->no_rm ?? '-',
                'dokter_id' => $dokter?->id,
                'dokter_nama' => $dokter?->nama ?? '-',
                'dokter_spesialis' => $dokter?->spesialis ?? '-',
                'diagnosis_list' => $diagnosisAktif,
                'tindakan_list' => $daftarTindakan,
                'biaya_pemeriksaan' => $biayaPeriksa,
                'biaya_tindakan' => $biayaTindakan,
                'nilai_jasa_medis' => $nilaiJasaMedis,
                'persentase_fee' => $persentaseFee,
                'nominal_fee_dokter' => $nominalFeeDokter,
                'total_tagihan' => $totalTagihan,
                'status_pembayaran' => $statusPembayaran,
            ];
        });

        $totalPendapatanKlinik = (float) $detailFeePasien->sum('total_tagihan');
        $totalJasaMedisDokter = (float) $detailFeePasien->sum('nominal_fee_dokter');
        $totalPendapatanBersihKlinik = $totalPendapatanKlinik - $totalJasaMedisDokter;

        $dokterTarget = $this->filterDokterId !== ''
            ? $dokters->where('id', (int) $this->filterDokterId)
            : $dokters;

        $rekapDokter = $dokterTarget->map(function (Dokter $dokter) use ($detailFeePasien) {
            $pasienDokter = $detailFeePasien->where('dokter_id', $dokter->id);

            return [
                'dokter_id' => $dokter->id,
                'nama' => $dokter->nama,
                'spesialis' => $dokter->spesialis,
                'persentase_fee' => (float) ($dokter->persentase_fee_dokter ?? 60.0),
                'jumlah_pasien' => $pasienDokter->count(),
                'total_nilai_jasa' => (float) $pasienDokter->sum('nilai_jasa_medis'),
                'total_fee_dokter' => (float) $pasienDokter->sum('nominal_fee_dokter'),
            ];
        })->values();

        // =========================================================================
        // TAB 2: LAPORAN KEUANGAN & KLAIM ASURANSI
        // =========================================================================
        $pembayarans = Pembayaran::with([
            'pendaftaran.pasien',
            'pendaftaran.dokter',
            'komponenBiayas',
            'klaims.perusahaanAsuransi',
        ])
            ->whereHas('pendaftaran', function ($q) use ($startDate, $endDate) {
                $q->whereDate('tanggal_daftar', '>=', $startDate)
                    ->whereDate('tanggal_daftar', '<=', $endDate)
                    ->when($this->filterDokterId !== '', fn ($d) => $d->where('dokter_id', (int) $this->filterDokterId));
            })
            ->orderByDesc('id')
            ->get();

        $komponenSummary = collect(['pendaftaran', 'pemeriksaan', 'tindakan', 'obat'])->mapWithKeys(function (string $jenis) use ($pembayarans) {
            $items = $pembayarans->flatMap->komponenBiayas->where('jenis', $jenis);

            return [
                $jenis => [
                    'label' => match ($jenis) {
                        'pendaftaran' => 'Biaya Pendaftaran',
                        'pemeriksaan' => 'Biaya Pemeriksaan Dokter',
                        'tindakan' => 'Biaya Tindakan Medis',
                        'obat' => 'Biaya Obat Farmasi',
                    },
                    'jumlah' => (float) $items->sum('jumlah'),
                    'ditanggung_asuransi' => (float) $items->sum('ditanggung_asuransi'),
                    'ditanggung_pasien' => (float) $items->sum('ditanggung_pasien'),
                ],
            ];
        });

        $klaims = Klaim::with(['perusahaanAsuransi', 'pembayaran.pendaftaran'])
            ->whereHas('pembayaran.pendaftaran', function ($q) use ($startDate, $endDate) {
                $q->whereDate('tanggal_daftar', '>=', $startDate)
                    ->whereDate('tanggal_daftar', '<=', $endDate)
                    ->when($this->filterDokterId !== '', fn ($d) => $d->where('dokter_id', (int) $this->filterDokterId));
            })
            ->get();

        $perusahaanAsuransis = PerusahaanAsuransi::orderBy('nama')->get();
        $rekapAsuransi = $perusahaanAsuransis->map(function (PerusahaanAsuransi $asuransi) use ($klaims) {
            $items = $klaims->where('perusahaan_asuransi_id', $asuransi->id);
            $totalDiajukan = (float) $items->sum('jumlah_diajukan');
            $totalDisetujui = (float) $items->whereIn('status', ['disetujui', 'sebagian'])->sum('jumlah_disetujui');
            $totalDitolak = (float) $items->whereIn('status', ['ditolak', 'sebagian'])->sum(function (Klaim $k) {
                return max(0.0, (float) $k->jumlah_diajukan - (float) $k->jumlah_disetujui);
            });
            $totalPending = (float) $items->where('status', 'diajukan')->sum('jumlah_diajukan');

            return [
                'kode' => $asuransi->kode_asuransi,
                'nama' => $asuransi->nama,
                'jumlah_klaim' => $items->count(),
                'total_diajukan' => $totalDiajukan,
                'total_disetujui' => $totalDisetujui,
                'total_ditolak' => $totalDitolak,
                'total_pending' => $totalPending,
            ];
        })->values();

        $piutangPasien = $pembayarans->where('status', 'belum_lunas')->values();

        $transaksiKeuangan = match ($this->filterStatusKeuangan) {
            'lunas' => $pembayarans->where('status', 'lunas')->values(),
            'belum_lunas' => $piutangPasien,
            default => $pembayarans,
        };

        // =========================================================================
        // TAB 3: LAPORAN FARMASI & MUTASI STOK OBAT
        // =========================================================================
        $mutasiStokLogs = StokObatLog::with(['obat', 'user'])
            ->whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        $obats = Obat::orderBy('nama_obat')->get()->map(function (Obat $obat) use ($mutasiStokLogs) {
            $logsObat = $mutasiStokLogs->where('obat_id', $obat->id);
            $statusStok = $obat->stok <= 0
                ? 'habis'
                : ($obat->stok <= $obat->stok_minimum ? 'menipis' : 'aman');

            return [
                'id' => $obat->id,
                'kode_obat' => $obat->kode_obat,
                'nama_obat' => $obat->nama_obat,
                'satuan' => $obat->satuan,
                'harga' => (float) $obat->harga,
                'stok' => (int) $obat->stok,
                'stok_minimum' => (int) $obat->stok_minimum,
                'status_stok' => $statusStok,
                'total_masuk' => (int) $logsObat->where('tipe', 'masuk')->sum('jumlah'),
                'total_keluar' => (int) $logsObat->where('tipe', 'keluar')->sum('jumlah'),
            ];
        });

        $ringkasanFarmasi = [
            'total_jenis' => $obats->count(),
            'stok_aman' => $obats->where('status_stok', 'aman')->count(),
            'stok_menipis' => $obats->where('status_stok', 'menipis')->count(),
            'stok_habis' => $obats->where('status_stok', 'habis')->count(),
            'total_masuk' => (int) $mutasiStokLogs->where('tipe', 'masuk')->sum('jumlah'),
            'total_keluar' => (int) $mutasiStokLogs->where('tipe', 'keluar')->sum('jumlah'),
        ];

        // =========================================================================
        // TAB 4: AUDIT LOG AKTIVITAS SISTEM
        // =========================================================================
        $searchAuditTerm = mb_strtolower(trim($this->searchAudit));

        $logs = ActivityLog::with('user')
            ->whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate)
            ->when($this->modul !== '', fn ($q) => $q->where('modul', $this->modul))
            ->when($searchAuditTerm !== '', function ($q) use ($searchAuditTerm) {
                $q->where(function ($sub) use ($searchAuditTerm) {
                    $sub->whereRaw('LOWER(aksi) LIKE ?', ["%{$searchAuditTerm}%"])
                        ->orWhereRaw('LOWER(deskripsi) LIKE ?', ["%{$searchAuditTerm}%"])
                        ->orWhereRaw('LOWER(modul) LIKE ?', ["%{$searchAuditTerm}%"])
                        ->orWhereHas('user', fn ($u) => $u->whereRaw('LOWER(name) LIKE ?', ["%{$searchAuditTerm}%"]));
                });
            })
            ->latest('id')
            ->take(200)
            ->get();

        $defaultModuls = collect([
            'Pendaftaran',
            'Kehadiran Dokter',
            'Pemeriksaan',
            'Resep',
            'Kasir',
            'Master Data',
        ]);
        $dbModuls = ActivityLog::select('modul')->distinct()->pluck('modul');
        $moduls = $defaultModuls->merge($dbModuls)->unique()->values();

        return view('livewire.admin.laporan-audit', [
            'startDate' => $startDate,
            'endDate' => $endDate,
            'dokters' => $dokters,
            // Tab 1
            'totalPendapatanKlinik' => $totalPendapatanKlinik,
            'totalJasaMedisDokter' => $totalJasaMedisDokter,
            'totalPendapatanBersihKlinik' => $totalPendapatanBersihKlinik,
            'rekapDokter' => $rekapDokter,
            'detailFeePasien' => $detailFeePasien,
            // Tab 2
            'komponenSummary' => $komponenSummary,
            'rekapAsuransi' => $rekapAsuransi,
            'piutangPasien' => $piutangPasien,
            'transaksiKeuangan' => $transaksiKeuangan,
            // Tab 3
            'obats' => $obats,
            'ringkasanFarmasi' => $ringkasanFarmasi,
            'mutasiStokLogs' => $mutasiStokLogs,
            // Tab 4
            'logs' => $logs,
            'moduls' => $moduls,
        ]);
    }

    protected function resolveStatusPembayaranLabel(?Pembayaran $pembayaran): string
    {
        if (! $pembayaran || $pembayaran->status === 'belum_lunas') {
            return 'Belum Lunas';
        }

        $totalAsuransi = (float) $pembayaran->total_ditanggung_asuransi;
        $porsiPasien = (float) $pembayaran->komponenBiayas->sum('ditanggung_pasien');

        if ($totalAsuransi > 0 && $porsiPasien <= 0.0) {
            return 'Ditanggung Asuransi';
        }

        if ($totalAsuransi > 0 && $porsiPasien > 0.0) {
            return 'Ditanggung Asuransi + Tunai';
        }

        return 'Lunas Tunai';
    }
}
