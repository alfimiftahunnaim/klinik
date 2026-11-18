<?php

namespace App\Livewire\Kasir;

use App\Models\Klaim;
use App\Models\KomponenBiaya;
use App\Models\Obat;
use App\Models\Pembayaran;
use App\Models\Pendaftaran;
use App\Models\Resep;
use Illuminate\Support\Facades\DB;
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
            $this->nominalKlaim = $this->pembayaran->total_biaya;
        }
    }

    /**
     * Hitung otomatis 4 komponen biaya dan sinkronkan dengan database.
     */
    public function sinkronkanBilling(): void
    {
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

        $totalBiaya = $biayaDaftar + $biayaPeriksa + $biayaTindakan + $biayaObat;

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

            // Update total biaya jika sudah ada perubahan
            $pembayaran->update([
                'total_biaya' => $totalBiaya,
            ]);

            // Sinkronkan 4 Komponen Biaya
            $komponens = [
                'pendaftaran' => $biayaDaftar,
                'pemeriksaan' => $biayaPeriksa,
                'tindakan' => $biayaTindakan,
                'obat' => $biayaObat,
            ];

            foreach ($komponens as $jenis => $nominal) {
                $komponen = KomponenBiaya::firstOrNew([
                    'pembayaran_id' => $pembayaran->id,
                    'jenis' => $jenis,
                ]);

                $komponen->jumlah = $nominal;

                if (! $komponen->exists) {
                    $komponen->ditanggung_asuransi = 0;
                    $komponen->ditanggung_pasien = $nominal;
                    $komponen->status_bayar = 'belum_lunas';
                }

                $komponen->save();
            }

            // Recalculate tanggungan
            $totalAsuransi = $pembayaran->klaims()->whereIn('status', ['disetujui', 'sebagian'])->sum('jumlah_disetujui');
            $pembayaran->update([
                'total_ditanggung_asuransi' => $totalAsuransi,
                'total_ditanggung_pasien' => max(0, $totalBiaya - $totalAsuransi),
            ]);

            $this->pembayaran = $pembayaran;
        });

        $this->pembayaran->load(['komponenBiayas', 'klaims.perusahaanAsuransi', 'revisiTagihans']);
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

            // Kurangi stok obat di apotek klinik (hanya untuk obat yang tersedia)
            foreach ($resep->detailReseps as $detail) {
                if ($detail->tersedia_saat_resep && $detail->obat->stok >= $detail->jumlah) {
                    $detail->obat->decrement('stok', $detail->jumlah);
                }
            }
        });

        // Sinkronkan kembali 4 komponen biaya (biaya obat kini masuk ke tagihan)
        $this->sinkronkanBilling();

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
                'tanggal_bayar' => now(),
                'total_ditanggung_asuransi' => 0,
                'total_ditanggung_pasien' => $this->pembayaran->total_biaya,
                'status' => 'lunas',
            ]);
        });

        $this->sinkronkanBilling();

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

        $this->validate([
            'selectedAsuransiId' => ['required', 'exists:perusahaan_asuransis,id'],
            'prioritasKlaim' => ['required', 'in:1,2'],
            'nominalKlaim' => ['required', 'numeric', 'min:1'],
        ], [
            'selectedAsuransiId.required' => 'Pilih perusahaan asuransi.',
            'nominalKlaim.min' => 'Nominal klaim minimal Rp 1.',
        ]);

        DB::transaction(function () {
            Klaim::create([
                'pembayaran_id' => $this->pembayaran->id,
                'perusahaan_asuransi_id' => $this->selectedAsuransiId,
                'prioritas' => $this->prioritasKlaim,
                'jumlah_diajukan' => $this->nominalKlaim,
                'jumlah_disetujui' => 0,
                'status' => 'diajukan',
            ]);
        });

        $this->sinkronkanBilling();

        session()->flash('success', 'Klaim sebesar Rp '.number_format($this->nominalKlaim, 0, ',', '.').' berhasil diajukan ke perusahaan asuransi.');
    }

    /**
     * Modal respon keputusan klaim dari pihak asuransi (Kondisi Khusus 4)
     */
    public function bukaModalKeputusan(int $klaimId): void
    {
        $klaim = Klaim::findOrFail($klaimId);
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

        $klaim = Klaim::findOrFail($this->selectedKlaimId);

        DB::transaction(function () use ($klaim) {
            $disetujui = $this->nominalDisetujui;

            if ($this->statusKeputusan === 'disetujui') {
                $disetujui = (float) $klaim->jumlah_diajukan;
            } elseif ($this->statusKeputusan === 'ditolak') {
                $disetujui = 0;
            }

            // Update klaim
            $klaim->update([
                'status' => $this->statusKeputusan,
                'jumlah_disetujui' => $disetujui,
            ]);

            // Kondisi Khusus 4: Selisih klaim yang ditolak berpindah menjadi beban tanggungan pasien!
            // Status pembayaran pasien berubah menjadi 'belum_lunas'
            $totalDisetujui = Klaim::where('pembayaran_id', $this->pembayaran->id)
                ->whereIn('status', ['disetujui', 'sebagian'])
                ->sum('jumlah_disetujui');

            $sisaPasien = max(0, $this->pembayaran->total_biaya - $totalDisetujui);

            $statusBayar = ($sisaPasien == 0) ? 'lunas' : 'belum_lunas';
            $tglBayar = ($sisaPasien == 0) ? now() : null;

            $this->pembayaran->update([
                'total_ditanggung_asuransi' => $totalDisetujui,
                'total_ditanggung_pasien' => $sisaPasien,
                'status' => $statusBayar,
                'tanggal_bayar' => $tglBayar,
            ]);

            // Sesuaikan status bayar komponen
            foreach ($this->pembayaran->komponenBiayas as $k) {
                if ($sisaPasien == 0) {
                    $k->update(['status_bayar' => 'lunas']);
                } else {
                    $k->update(['status_bayar' => 'belum_lunas']);
                }
            }
        });

        $this->sinkronkanBilling();
        $this->selectedKlaimId = null;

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
                'tanggal_bayar' => now(),
            ]);
        });

        $this->sinkronkanBilling();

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

        session()->flash('success', 'Transaksi pembayaran resmi DITUTUP. Seluruh status penagihan dan klaim telah terkunci.');
    }

    public function render()
    {
        $resep = $this->pendaftaran->pemeriksaan?->reseps?->first();
        $asuransiPasiens = $this->pendaftaran->pasien->asuransiPasiens;

        return view('livewire.kasir.proses-pembayaran', [
            'resep' => $resep,
            'asuransiPasiens' => $asuransiPasiens,
        ]);
    }
}
