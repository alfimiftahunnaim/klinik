<?php

namespace App\Livewire\Kasir;

use App\Models\Klaim;
use App\Models\KomponenBiaya;
use App\Models\Obat;
use App\Models\Pembayaran;
use App\Models\Pendaftaran;
use App\Models\PengaturanKlinik;
use App\Models\Resep;
use App\Models\StokObatLog;
use App\Services\AuditLogger;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Proses Pembayaran & Billing')]
class ProsesPembayaran extends Component
{
    public Pendaftaran $pendaftaran;

    public ?Pembayaran $pembayaran = null;

    // Nominal Tetap
    public float $biayaPendaftaran = 25000;

    public float $biayaPemeriksaan = 50000;

    // Form Pengajuan Klaim Asuransi (Kondisi Khusus 3 & 4)
    public ?int $selectedAsuransiId = null;

    public string $prioritasKlaim = '1';

    public float $nominalKlaim = 0;

    // Form Keputusan Klaim Asuransi
    public ?int $selectedKlaimId = null;

    public string $statusKeputusan = 'disetujui'; // disetujui, sebagian, ditolak

    public float $nominalDisetujui = 0;

    public function mount(Pendaftaran $pendaftaran): void
    {
        $this->biayaPendaftaran = PengaturanKlinik::getNilaiFloat('biaya_pendaftaran', $this->biayaPendaftaran);
        $this->biayaPemeriksaan = PengaturanKlinik::getNilaiFloat('biaya_pemeriksaan', $this->biayaPemeriksaan);

        $this->pendaftaran = $pendaftaran->load([
            'pasien.asuransiPasiens.perusahaanAsuransi',
            'dokter',
            'pemeriksaan.tindakanPemeriksaans.katalogTindakan',
            'pemeriksaan.reseps.detailReseps.obat',
            'pembayaran.komponenBiayas',
            'pembayaran.klaims.perusahaanAsuransi',
            'pembayaran.revisiTagihans',
        ]);

        $this->sinkronkanBilling();

        // Default asuransi primer jika pasien punya asuransi
        $asuransiPrimer = $this->pendaftaran->pasien->asuransiPasiens->where('prioritas', '1')->first();
        if ($asuransiPrimer) {
            $this->selectedAsuransiId = $asuransiPrimer->perusahaan_asuransi_id;
            $this->prioritasKlaim = '1';
        }
        $this->nominalKlaim = $this->hitungSisaBelumTerklaim();
    }

    public function hitungSisaBelumTerklaim(): float
    {
        if (! $this->pembayaran) {
            return 0.0;
        }

        return max(0.0, (float) $this->pembayaran->total_biaya - (float) $this->pembayaran->total_ditanggung_asuransi);
    }

    /**
     * Hitung otomatis 4 komponen biaya dan sinkronkan dengan database.
     */
    public function sinkronkanBilling(): void
    {
        $this->hitungUlangTagihan();
    }

    /**
     * Hitung ulang 4 komponen biaya, distribusi klaim asuransi berurutan, dan ringkasan pembayaran.
     */
    public function hitungUlangTagihan(): void
    {
        $this->pendaftaran->load([
            'pemeriksaan.tindakanPemeriksaans.katalogTindakan',
            'pemeriksaan.reseps.detailReseps.obat',
        ]);

        $pemeriksaan = $this->pendaftaran->pemeriksaan;

        // 1. Biaya Pendaftaran
        $biayaDaftar = $this->biayaPendaftaran;

        // 2. Biaya Pemeriksaan Dokter
        $biayaPeriksa = $this->biayaPemeriksaan;

        // 3. Biaya Tindakan (Akumulasi jumlah * tarif_saat_itu)
        $biayaTindakan = 0;
        if ($pemeriksaan && $pemeriksaan->tindakanPemeriksaans) {
            foreach ($pemeriksaan->tindakanPemeriksaans as $t) {
                $biayaTindakan += ($t->jumlah * $t->tarif_saat_itu);
            }
        }

        // 4. Biaya Obat (Kondisi Khusus 7: Hanya resep berstatus 'ditebus' yang dihitung biayanya!)
        $biayaObat = 0;
        $resep = $pemeriksaan?->reseps?->first();
        if ($resep && $resep->status === 'ditebus') {
            foreach ($resep->detailReseps as $detail) {
                // Hanya hitung obat yang tersedia saat resep
                if ($detail->tersedia_saat_resep) {
                    $biayaObat += ($detail->jumlah * $detail->obat->harga);
                }
            }
        }

        $totalBiaya = (float) ($biayaDaftar + $biayaPeriksa + $biayaTindakan + $biayaObat);

        DB::transaction(function () use ($totalBiaya, $biayaDaftar, $biayaPeriksa, $biayaTindakan, $biayaObat) {
            // Find or create record Pembayaran
            $pembayaran = Pembayaran::firstOrCreate(
                ['pendaftaran_id' => $this->pendaftaran->id],
                [
                    'total_biaya' => $totalBiaya,
                    'total_ditanggung_asuransi' => 0,
                    'total_ditanggung_pasien' => $totalBiaya,
                    'status' => 'belum_lunas',
                    'is_closed' => false,
                ]
            );

            // Hitung total klaim yang disetujui / disetujui sebagian (maksimal sebesar total biaya)
            $totalAsuransi = min(
                $totalBiaya,
                (float) $pembayaran->klaims()->whereIn('status', ['disetujui', 'sebagian'])->sum('jumlah_disetujui')
            );

            // Distribusikan total_ditanggung_asuransi secara berurutan: Pendaftaran -> Pemeriksaan -> Tindakan -> Obat
            $komponens = [
                'pendaftaran' => (float) $biayaDaftar,
                'pemeriksaan' => (float) $biayaPeriksa,
                'tindakan' => (float) $biayaTindakan,
                'obat' => (float) $biayaObat,
            ];

            $sisaAsuransi = $totalAsuransi;
            $totalDitanggungPasienBelumLunas = 0.0;

            foreach ($komponens as $jenis => $nominal) {
                $komponen = KomponenBiaya::firstOrNew([
                    'pembayaran_id' => $pembayaran->id,
                    'jenis' => $jenis,
                ]);

                $prevDitanggungPasien = $komponen->exists ? (float) $komponen->ditanggung_pasien : 0.0;
                $prevStatusBayar = $komponen->exists ? $komponen->status_bayar : 'belum_lunas';
                $sudahDilunasiPasien = $komponen->exists && $prevStatusBayar === 'lunas' && $prevDitanggungPasien > 0;

                $ditanggungAsuransi = min($nominal, $sisaAsuransi);
                $sisaAsuransi = max(0.0, $sisaAsuransi - $ditanggungAsuransi);
                $ditanggungPasien = max(0.0, $nominal - $ditanggungAsuransi);

                if ($ditanggungPasien == 0.0) {
                    $statusBayarKomponen = 'lunas';
                } elseif ($sudahDilunasiPasien && $ditanggungPasien <= $prevDitanggungPasien) {
                    $statusBayarKomponen = 'lunas';
                } else {
                    $statusBayarKomponen = 'belum_lunas';
                }

                $komponen->jumlah = $nominal;
                $komponen->ditanggung_asuransi = $ditanggungAsuransi;
                $komponen->ditanggung_pasien = $ditanggungPasien;
                $komponen->status_bayar = $statusBayarKomponen;
                $komponen->save();

                if ($statusBayarKomponen === 'belum_lunas') {
                    $totalDitanggungPasienBelumLunas += $ditanggungPasien;
                }
            }

            $statusPembayaran = $totalDitanggungPasienBelumLunas <= 0.0 ? 'lunas' : 'belum_lunas';
            $tanggalBayar = $statusPembayaran === 'lunas'
                ? ($pembayaran->tanggal_bayar ?? now('Asia/Jakarta'))
                : null;

            $pembayaran->update([
                'total_biaya' => $totalBiaya,
                'total_ditanggung_asuransi' => $totalAsuransi,
                'total_ditanggung_pasien' => $totalDitanggungPasienBelumLunas,
                'status' => $statusPembayaran,
                'tanggal_bayar' => $tanggalBayar,
            ]);

            $this->pembayaran = $pembayaran;
        });

        $this->pembayaran->load(['komponenBiayas', 'klaims.perusahaanAsuransi', 'revisiTagihans']);
        $this->nominalKlaim = $this->hitungSisaBelumTerklaim();
    }

    /**
     * Tebus Resep: ubah status ke 'ditebus' & kurangi stok obat (Kondisi Khusus 7 & 2)
     */
    public function tebusResep(int $resepId): void
    {
        $resep = Resep::findOrFail($resepId);

        if ($resep->status === 'ditebus') {
            session()->flash('info', 'Resep ini sudah berstatus ditebus.');

            return;
        }

        DB::transaction(function () use ($resep) {
            // Update status resep
            $resep->update(['status' => 'ditebus']);

            // Kurangi stok obat di apotek klinik (hanya untuk obat yang tersedia) dan catat mutasi stok
            foreach ($resep->detailReseps as $detail) {
                if ($detail->tersedia_saat_resep && $detail->obat->stok >= $detail->jumlah) {
                    $stokSebelum = (int) $detail->obat->stok;
                    $detail->obat->decrement('stok', $detail->jumlah);
                    $stokSesudah = $stokSebelum - (int) $detail->jumlah;

                    StokObatLog::create([
                        'obat_id' => $detail->obat_id,
                        'user_id' => Auth::id(),
                        'tipe' => 'keluar',
                        'jumlah' => (int) $detail->jumlah,
                        'stok_sebelum' => $stokSebelum,
                        'stok_sesudah' => $stokSesudah,
                        'keterangan' => "Penebusan resep #{$resep->id} pasien {$this->pendaftaran->pasien->nama} ({$this->pendaftaran->pasien->no_rm})",
                    ]);
                }
            }
        });

        // Sinkronkan kembali 4 komponen biaya (biaya obat kini masuk ke tagihan)
        $this->sinkronkanBilling();

        AuditLogger::log(
            'Resep',
            'Tebus Resep',
            "Menebus resep #{$resep->id} untuk pasien {$this->pendaftaran->pasien->nama} ({$this->pendaftaran->pasien->no_rm}).",
            Resep::class,
            $resep->id
        );

        session()->flash('success', 'Resep berhasil ditebus! Stok obat di apotek berkurang dan biaya obat telah otomatis masuk ke rincian tagihan.');
    }

    /**
     * Hanguskan Resep: ubah status ke 'hangus' (Kondisi Khusus 7)
     */
    public function hanguskanResep(int $resepId): void
    {
        $resep = Resep::findOrFail($resepId);

        DB::transaction(function () use ($resep) {
            $resep->update(['status' => 'hangus']);
        });

        $this->sinkronkanBilling();

        AuditLogger::log(
            'Resep',
            'Hanguskan Resep',
            "Menandai resep #{$resep->id} pasien {$this->pendaftaran->pasien->nama} sebagai hangus.",
            Resep::class,
            $resep->id
        );

        session()->flash('info', 'Resep ditandai HANGUS / Tidak Ditebus. Biaya obat adalah Rp 0 dan tidak ditagihkan.');
    }

    /**
     * Pembayaran Tunai Penuh (Pasien membayar 100% biaya secara mandiri)
     */
    public function bayarTunaiPenuh(): void
    {
        if ($this->pembayaran->is_closed) {
            session()->flash('error', 'Transaksi ini sudah ditutup dan tidak dapat diubah.');

            return;
        }

        DB::transaction(function () {
            // Seluruh 4 komponen biaya ditandai lunas
            foreach ($this->pembayaran->komponenBiayas as $k) {
                $k->update([
                    'ditanggung_asuransi' => 0,
                    'ditanggung_pasien' => $k->jumlah,
                    'status_bayar' => 'lunas',
                ]);
            }

            // Update status pembayaran
            $this->pembayaran->update([
                'tanggal_bayar' => now('Asia/Jakarta'),
                'total_ditanggung_asuransi' => 0,
                'total_ditanggung_pasien' => $this->pembayaran->total_biaya,
                'status' => 'lunas',
            ]);
        });

        $this->sinkronkanBilling();

        AuditLogger::log(
            'Kasir',
            'Pembayaran Tunai',
            'Mencatat pelunasan tunai penuh Rp '.number_format($this->pembayaran->total_biaya, 0, ',', '.')." untuk {$this->pendaftaran->pasien->nama}.",
            Pembayaran::class,
            $this->pembayaran->id
        );

        session()->flash('success', 'Pembayaran tunai penuh sebesar Rp '.number_format($this->pembayaran->total_biaya, 0, ',', '.').' berhasil dicatat dan dinyatakan LUNAS.');
    }

    /**
     * Ajukan Klaim Asuransi (Kondisi Khusus 3: Dual Asuransi / COB)
     */
    public function ajukanKlaimAsuransi(): void
    {
        if ($this->pembayaran->is_closed) {
            session()->flash('error', 'Transaksi ini sudah ditutup.');

            return;
        }

        $adaKlaimDiajukan = $this->pembayaran->klaims()->where('status', 'diajukan')->exists();
        if ($adaKlaimDiajukan) {
            throw ValidationException::withMessages([
                'nominalKlaim' => 'Masih ada klaim berstatus diajukan. Putuskan klaim sebelumnya terlebih dahulu sebelum mengajukan klaim baru.',
            ]);
        }

        $this->pembayaran->refresh();
        $sisaBelumTerklaim = $this->hitungSisaBelumTerklaim();

        $this->validate([
            'selectedAsuransiId' => ['required', 'exists:perusahaan_asuransis,id'],
            'prioritasKlaim' => ['required', 'in:1,2'],
            'nominalKlaim' => ['required', 'numeric', 'min:1', 'max:'.$sisaBelumTerklaim],
        ], [
            'selectedAsuransiId.required' => 'Pilih perusahaan asuransi.',
            'nominalKlaim.min' => 'Nominal klaim minimal Rp 1.',
            'nominalKlaim.max' => 'Nominal klaim melebihi sisa tagihan yang belum ditanggung asuransi (maksimal Rp '.number_format($sisaBelumTerklaim, 0, ',', '.').').',
        ]);

        $nominalDiajukan = (float) $this->nominalKlaim;
        $createdKlaimId = null;

        DB::transaction(function () use ($nominalDiajukan, &$createdKlaimId) {
            $klaim = Klaim::create([
                'pembayaran_id' => $this->pembayaran->id,
                'perusahaan_asuransi_id' => $this->selectedAsuransiId,
                'prioritas' => $this->prioritasKlaim,
                'jumlah_diajukan' => $nominalDiajukan,
                'jumlah_disetujui' => 0,
                'status' => 'diajukan',
            ]);
            $createdKlaimId = $klaim->id;
        });

        $this->sinkronkanBilling();

        AuditLogger::log(
            'Kasir',
            'Ajukan Klaim',
            'Mengajukan klaim asuransi sebesar Rp '.number_format($nominalDiajukan, 0, ',', '.')." untuk {$this->pendaftaran->pasien->nama}.",
            Klaim::class,
            $createdKlaimId
        );

        session()->flash('success', 'Klaim sebesar Rp '.number_format($nominalDiajukan, 0, ',', '.').' berhasil diajukan ke perusahaan asuransi.');
    }

    /**
     * Modal respon keputusan klaim dari pihak asuransi (Kondisi Khusus 4)
     */
    public function bukaModalKeputusan(int $klaimId): void
    {
        $klaim = Klaim::findOrFail($klaimId);
        $this->resetValidation();
        $this->selectedKlaimId = $klaim->id;
        $this->statusKeputusan = 'disetujui';
        $this->nominalDisetujui = (float) $klaim->jumlah_diajukan;
    }

    public function prosesKeputusanKlaim(): void
    {
        if ($this->pembayaran->is_closed) {
            session()->flash('error', 'Transaksi sudah ditutup.');

            return;
        }

        $this->validate([
            'selectedKlaimId' => ['required', 'exists:klaims,id'],
            'statusKeputusan' => ['required', 'in:disetujui,sebagian,ditolak'],
            'nominalDisetujui' => ['required', 'numeric', 'min:0'],
        ]);

        $klaim = Klaim::where('pembayaran_id', $this->pembayaran->id)->findOrFail($this->selectedKlaimId);

        $asuransiLain = (float) Klaim::where('pembayaran_id', $this->pembayaran->id)
            ->where('id', '!=', $klaim->id)
            ->whereIn('status', ['disetujui', 'sebagian'])
            ->sum('jumlah_disetujui');

        $sisaBelumTerklaim = max(0.0, (float) $this->pembayaran->total_biaya - $asuransiLain);
        $batasMaksDisetujui = min((float) $klaim->jumlah_diajukan, $sisaBelumTerklaim);

        if ($this->statusKeputusan === 'disetujui') {
            $disetujui = (float) $klaim->jumlah_diajukan;
            if ($disetujui > $sisaBelumTerklaim) {
                throw ValidationException::withMessages([
                    'nominalDisetujui' => 'Nominal yang disetujui melebihi sisa tagihan yang belum ditanggung asuransi (maksimal Rp '.number_format($sisaBelumTerklaim, 0, ',', '.').').',
                ]);
            }
        } elseif ($this->statusKeputusan === 'ditolak') {
            $disetujui = 0.0;
        } else {
            $this->validate([
                'nominalDisetujui' => ['required', 'numeric', 'min:0', 'max:'.$batasMaksDisetujui],
            ], [
                'nominalDisetujui.max' => 'Nominal disetujui tidak boleh melebihi nominal diajukan maupun sisa tagihan (maksimal Rp '.number_format($batasMaksDisetujui, 0, ',', '.').').',
            ]);
            $disetujui = (float) $this->nominalDisetujui;
        }

        DB::transaction(function () use ($klaim, $disetujui) {
            $klaim->update([
                'status' => $this->statusKeputusan,
                'jumlah_disetujui' => $disetujui,
            ]);
        });

        $this->sinkronkanBilling();
        $this->selectedKlaimId = null;

        AuditLogger::log(
            'Kasir',
            'Keputusan Klaim',
            "Memproses keputusan klaim #{$klaim->id} ({$this->statusKeputusan}: Rp ".number_format($disetujui, 0, ',', '.').") untuk {$this->pendaftaran->pasien->nama}.",
            Klaim::class,
            $klaim->id
        );

        session()->flash('success', 'Keputusan klaim asuransi berhasil diproses. Porsi tanggungan pasien telah diperbarui.');
    }

    /**
     * Pasien melunasi sisa tagihan pasien secara tunai
     */
    public function bayarSisaPasien(): void
    {
        if ($this->pembayaran->is_closed) {
            session()->flash('error', 'Transaksi sudah ditutup.');

            return;
        }

        DB::transaction(function () {
            // Tandai seluruh komponen lunas
            foreach ($this->pembayaran->komponenBiayas as $k) {
                $k->update(['status_bayar' => 'lunas']);
            }

            $this->pembayaran->update([
                'status' => 'lunas',
                'tanggal_bayar' => now('Asia/Jakarta'),
            ]);
        });

        $this->sinkronkanBilling();

        AuditLogger::log(
            'Kasir',
            'Pelunasan Porsi Pasien',
            "Mencatat pelunasan sisa beban pasien {$this->pendaftaran->pasien->nama}.",
            Pembayaran::class,
            $this->pembayaran->id
        );

        session()->flash('success', 'Sisa tagihan pasien berhasil dilunasi tunai. Status pembayaran menjadi LUNAS.');
    }

    /**
     * Validasi & Eksekusi Penutupan Transaksi (tutupTransaksi)
     */
    public function tutupTransaksi(): void
    {
        // Syarat 1: TIDAK BOLEH ada klaim yang masih berstatus 'diajukan'
        $klaimDiajukan = $this->pembayaran->klaims()->where('status', 'diajukan')->count();

        if ($klaimDiajukan > 0) {
            session()->flash('error', "Gagal menutup transaksi! Masih terdapat {$klaimDiajukan} klaim asuransi berstatus 'diajukan'. Silakan masukkan keputusan klaim terlebih dahulu.");

            return;
        }

        // Syarat 2: Kasir dapat menutup transaksi (is_closed = true)
        DB::transaction(function () {
            $this->pembayaran->update(['is_closed' => true]);
        });

        $this->sinkronkanBilling();

        AuditLogger::log(
            'Kasir',
            'Tutup Transaksi',
            "Menutup dan mengunci transaksi #{$this->pembayaran->id} pasien {$this->pendaftaran->pasien->nama}.",
            Pembayaran::class,
            $this->pembayaran->id
        );

        session()->flash('success', 'Transaksi pembayaran resmi DITUTUP. Seluruh status penagihan dan klaim telah terkunci.');
    }

    public function render()
    {
        $resep = $this->pendaftaran->pemeriksaan?->reseps?->first();
        $asuransiPasiens = $this->pendaftaran->pasien->asuransiPasiens;
        $sisaBelumTerklaim = $this->hitungSisaBelumTerklaim();

        return view('livewire.kasir.proses-pembayaran', [
            'resep' => $resep,
            'asuransiPasiens' => $asuransiPasiens,
            'sisaBelumTerklaim' => $sisaBelumTerklaim,
        ]);
    }
}
