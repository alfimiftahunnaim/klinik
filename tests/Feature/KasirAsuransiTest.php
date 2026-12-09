<?php

namespace Tests\Feature;

use App\Livewire\Dokter\FormPemeriksaan;
use App\Livewire\Kasir\Dashboard as KasirDashboard;
use App\Livewire\Kasir\ProsesPembayaran as KasirProsesPembayaran;
use App\Models\DetailResep;
use App\Models\Dokter;
use App\Models\KatalogDiagnosis;
use App\Models\KatalogTindakan;
use App\Models\KehadiranDokter;
use App\Models\Klaim;
use App\Models\KomponenBiaya;
use App\Models\Obat;
use App\Models\Pasien;
use App\Models\Pembayaran;
use App\Models\Pemeriksaan;
use App\Models\PemindahanDokter;
use App\Models\Pendaftaran;
use App\Models\PerusahaanAsuransi;
use App\Models\Resep;
use App\Models\TindakanPemeriksaan;
use App\Models\User;
use Carbon\Carbon;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class KasirAsuransiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    /**
     * Test 1: Perhitungan otomatis 4 komponen biaya dan pembayaran tunai penuh hingga transaksi ditutup.
     */
    public function test_perhitungan_otomatis_4_komponen_dan_pembayaran_tunai_penuh(): void
    {
        $kasirUser = User::where('email', 'kasir@klinik.test')->first();
        $dokter = Dokter::first();
        $pasien = Pasien::first();
        $tindakan = KatalogTindakan::first(); // tarif 50000

        // Buat alur pendaftaran & pemeriksaan
        $pendaftaran = Pendaftaran::create([
            'pasien_id' => $pasien->id,
            'dokter_id' => $dokter->id,
            'tanggal_daftar' => Carbon::today()->toDateString(),
            'nomor_antrean' => 1,
            'status' => 'selesai',
        ]);

        $pemeriksaan = Pemeriksaan::create([
            'pendaftaran_id' => $pendaftaran->id,
            'dokter_id' => $dokter->id,
            'waktu_pemeriksaan' => now(),
            'keluhan' => 'Pusing',
            'hasil_pemeriksaan' => 'Sehat',
        ]);

        TindakanPemeriksaan::create([
            'pemeriksaan_id' => $pemeriksaan->id,
            'tindakan_id' => $tindakan->id,
            'jumlah' => 1,
            'tarif_saat_itu' => $tindakan->tarif,
        ]);

        // Kasir memproses pembayaran
        Livewire::actingAs($kasirUser)
            ->test(KasirProsesPembayaran::class, ['pendaftaran' => $pendaftaran])
            ->call('bayarTunaiPenuh')
            ->call('tutupTransaksi')
            ->assertHasNoErrors();

        // Verifikasi 4 komponen biaya terbentuk
        // 1. Pendaftaran: 25.000, 2. Pemeriksaan: 50.000, 3. Tindakan: 50.000, 4. Obat: 0 (tanpa resep)
        // Total = 125.000
        $pembayaran = Pembayaran::where('pendaftaran_id', $pendaftaran->id)->first();
        $this->assertNotNull($pembayaran);
        $this->assertEquals(125000.00, $pembayaran->total_biaya);
        $this->assertEquals('lunas', $pembayaran->status);
        $this->assertTrue($pembayaran->is_closed);

        $this->assertEquals(4, $pembayaran->komponenBiayas()->count());
        $this->assertDatabaseHas('komponen_biayas', [
            'pembayaran_id' => $pembayaran->id,
            'jenis' => 'pendaftaran',
            'jumlah' => 25000.00,
            'status_bayar' => 'lunas',
        ]);
        $this->assertDatabaseHas('komponen_biayas', [
            'pembayaran_id' => $pembayaran->id,
            'jenis' => 'pemeriksaan',
            'jumlah' => 50000.00,
            'status_bayar' => 'lunas',
        ]);
        $this->assertDatabaseHas('komponen_biayas', [
            'pembayaran_id' => $pembayaran->id,
            'jenis' => 'tindakan',
            'jumlah' => 50000.00,
            'status_bayar' => 'lunas',
        ]);
        $this->assertDatabaseHas('komponen_biayas', [
            'pembayaran_id' => $pembayaran->id,
            'jenis' => 'obat',
            'jumlah' => 0.00,
            'status_bayar' => 'lunas',
        ]);
    }

    /**
     * Test 2: Resep dibuat dokter tetapi belum ditebus: biaya obat Rp 0 (Kondisi Khusus 7).
     * Saat ditebus kasir, stok obat berkurang dan biaya obat masuk ke tagihan.
     */
    public function test_resep_belum_ditebus_dan_penebusan_resep(): void
    {
        $kasirUser = User::where('email', 'kasir@klinik.test')->first();
        $dokter = Dokter::first();
        $pasien = Pasien::first();
        $obat = Obat::where('stok', '>', 0)->first(); // misal stok 50, harga 10000
        $stokAwal = $obat->stok;

        $pendaftaran = Pendaftaran::create([
            'pasien_id' => $pasien->id,
            'dokter_id' => $dokter->id,
            'tanggal_daftar' => Carbon::today()->toDateString(),
            'nomor_antrean' => 1,
            'status' => 'selesai',
        ]);

        $pemeriksaan = Pemeriksaan::create([
            'pendaftaran_id' => $pendaftaran->id,
            'dokter_id' => $dokter->id,
            'waktu_pemeriksaan' => now(),
            'keluhan' => 'Demam',
            'hasil_pemeriksaan' => 'Flu',
        ]);

        // Resep dibuat oleh dokter (Kondisi Khusus 7: Resep dibuat status 'dibuat')
        $resep = Resep::create([
            'pemeriksaan_id' => $pemeriksaan->id,
            'tanggal_resep' => Carbon::today()->toDateString(),
            'status' => 'dibuat',
        ]);

        DetailResep::create([
            'resep_id' => $resep->id,
            'obat_id' => $obat->id,
            'jumlah' => 5,
            'aturan_pakai' => '3x1 tablet',
            'tersedia_saat_resep' => true,
        ]);

        // 2.1 Saat resep BELUM DITEBUS, biaya obat di komponen tagihan harus Rp 0
        $component = Livewire::actingAs($kasirUser)
            ->test(KasirProsesPembayaran::class, ['pendaftaran' => $pendaftaran]);

        $pembayaran = Pembayaran::where('pendaftaran_id', $pendaftaran->id)->first();
        $komponenObat = KomponenBiaya::where('pembayaran_id', $pembayaran->id)->where('jenis', 'obat')->first();
        $this->assertEquals(0.00, $komponenObat->jumlah);
        $this->assertEquals('dibuat', $resep->fresh()->status);

        // 2.2 Kasir menebus resep
        $component->call('tebusResep', $resep->id);

        $this->assertEquals('ditebus', $resep->fresh()->status);

        // Verifikasi stok berkurang 5
        $this->assertEquals($stokAwal - 5, $obat->fresh()->stok);

        // Verifikasi biaya obat masuk ke tagihan: 5 * 10000 = 50000
        $komponenObatUpdated = KomponenBiaya::where('pembayaran_id', $pembayaran->id)->where('jenis', 'obat')->first();
        $this->assertEquals(50000.00, $komponenObatUpdated->jumlah);
    }

    /**
     * Test 3: Pasien dengan 2 jenis asuransi mengajukan klaim ganda (Kondisi Khusus 3).
     */
    public function test_pasien_dengan_dua_asuransi_mengajukan_klaim_ganda(): void
    {
        $kasirUser = User::where('email', 'kasir@klinik.test')->first();
        $dokter = Dokter::first();
        $pasien2Asuransi = Pasien::where('no_rm', 'RM-2026-0001')->first(); // Punya BPJS (P1) dan Mandiri (P2)
        $this->assertCount(2, $pasien2Asuransi->asuransiPasiens);

        $bpjs = PerusahaanAsuransi::where('kode_asuransi', 'BPJS-001')->first();
        $mandiri = PerusahaanAsuransi::where('kode_asuransi', 'INH-002')->first();

        $pendaftaran = Pendaftaran::create([
            'pasien_id' => $pasien2Asuransi->id,
            'dokter_id' => $dokter->id,
            'tanggal_daftar' => Carbon::today()->toDateString(),
            'nomor_antrean' => 1,
            'status' => 'selesai',
        ]);

        $pemeriksaan = Pemeriksaan::create([
            'pendaftaran_id' => $pendaftaran->id,
            'dokter_id' => $dokter->id,
            'waktu_pemeriksaan' => now(),
            'keluhan' => 'Pemeriksaan lanjutan',
            'hasil_pemeriksaan' => 'Kondisi membaik',
        ]);

        // Kasir mengajukan klaim primer ke BPJS, putuskan klaim primer dulu, lalu ajukan sisa ke Mandiri Inhealth
        $component = Livewire::actingAs($kasirUser)
            ->test(KasirProsesPembayaran::class, ['pendaftaran' => $pendaftaran])
            ->set('selectedAsuransiId', $bpjs->id)
            ->set('prioritasKlaim', '1')
            ->set('nominalKlaim', 50000)
            ->call('ajukanKlaimAsuransi')
            ->assertHasNoErrors();

        $pembayaran = Pembayaran::where('pendaftaran_id', $pendaftaran->id)->first();
        $klaimBpjs = Klaim::where('pembayaran_id', $pembayaran->id)->first();

        // Tidak boleh mengajukan klaim kedua selama klaim pertama masih berstatus 'diajukan'
        $component->set('selectedAsuransiId', $mandiri->id)
            ->set('prioritasKlaim', '2')
            ->set('nominalKlaim', 25000)
            ->call('ajukanKlaimAsuransi')
            ->assertHasErrors(['nominalKlaim']);

        // Putuskan klaim BPJS (disetujui Rp 50.000), lalu ajukan sisa Rp 25.000 ke Mandiri Inhealth
        $component->call('bukaModalKeputusan', $klaimBpjs->id)
            ->set('statusKeputusan', 'disetujui')
            ->call('prosesKeputusanKlaim')
            ->assertHasNoErrors()
            ->assertSet('nominalKlaim', 25000.0)
            ->set('selectedAsuransiId', $mandiri->id)
            ->set('prioritasKlaim', '2')
            ->set('nominalKlaim', 25000)
            ->call('ajukanKlaimAsuransi')
            ->assertHasNoErrors();

        $this->assertEquals(2, $pembayaran->klaims()->count());

        $this->assertDatabaseHas('klaims', [
            'pembayaran_id' => $pembayaran->id,
            'perusahaan_asuransi_id' => $bpjs->id,
            'prioritas' => '1',
            'jumlah_diajukan' => 50000.00,
            'jumlah_disetujui' => 50000.00,
            'status' => 'disetujui',
        ]);

        $this->assertDatabaseHas('klaims', [
            'pembayaran_id' => $pembayaran->id,
            'perusahaan_asuransi_id' => $mandiri->id,
            'prioritas' => '2',
            'jumlah_diajukan' => 25000.00,
            'status' => 'diajukan',
        ]);
    }

    /**
     * Test 4: Klaim hanya disetujui sebagian: sisa tanggungan berpindah ke pasien
     * dan status bayar menjadi belum_lunas (Kondisi Khusus 4).
     */
    public function test_klaim_asuransi_disetujui_sebagian_beban_ke_pasien(): void
    {
        $kasirUser = User::where('email', 'kasir@klinik.test')->first();
        $dokter = Dokter::first();
        $pasien = Pasien::first();
        $asuransi = PerusahaanAsuransi::first();

        $pendaftaran = Pendaftaran::create([
            'pasien_id' => $pasien->id,
            'dokter_id' => $dokter->id,
            'tanggal_daftar' => Carbon::today()->toDateString(),
            'nomor_antrean' => 1,
            'status' => 'selesai',
        ]);

        $pemeriksaan = Pemeriksaan::create([
            'pendaftaran_id' => $pendaftaran->id,
            'dokter_id' => $dokter->id,
            'waktu_pemeriksaan' => now(),
            'keluhan' => 'Pemeriksaan',
            'hasil_pemeriksaan' => 'Baik',
        ]);

        $component = Livewire::actingAs($kasirUser)
            ->test(KasirProsesPembayaran::class, ['pendaftaran' => $pendaftaran])
            ->set('selectedAsuransiId', $asuransi->id)
            ->set('prioritasKlaim', '1')
            ->set('nominalKlaim', 75000)
            ->call('ajukanKlaimAsuransi');

        $pembayaran = Pembayaran::where('pendaftaran_id', $pendaftaran->id)->first();
        $klaim = Klaim::where('pembayaran_id', $pembayaran->id)->first();

        // Pihak asuransi hanya menyetujui sebagian (misal 50.000 dari 75.000)
        $component->set('selectedKlaimId', $klaim->id)
            ->set('statusKeputusan', 'sebagian')
            ->set('nominalDisetujui', 50000)
            ->call('prosesKeputusanKlaim');

        // Verifikasi klaim berstatus sebagian
        $this->assertDatabaseHas('klaims', [
            'id' => $klaim->id,
            'status' => 'sebagian',
            'jumlah_disetujui' => 50000.00,
        ]);

        // Verifikasi sisa 25.000 berpindah ke tanggungan pasien dan status 'belum_lunas'
        $pembayaranFresh = $pembayaran->fresh();
        $this->assertEquals(50000.00, $pembayaranFresh->total_ditanggung_asuransi);
        $this->assertEquals(25000.00, $pembayaranFresh->total_ditanggung_pasien);
        $this->assertEquals('belum_lunas', $pembayaranFresh->status);

        // Pasien melunasi sisa tagihan tunai
        $component->call('bayarSisaPasien');
        $this->assertEquals('lunas', $pembayaran->fresh()->status);
    }

    /**
     * Test 5: Validasi penutupan transaksi (gagal tutup jika klaim masih berstatus diajukan).
     */
    public function test_validasi_gagal_tutup_transaksi_jika_ada_klaim_pending(): void
    {
        $kasirUser = User::where('email', 'kasir@klinik.test')->first();
        $dokter = Dokter::first();
        $pasien = Pasien::first();
        $asuransi = PerusahaanAsuransi::first();

        $pendaftaran = Pendaftaran::create([
            'pasien_id' => $pasien->id,
            'dokter_id' => $dokter->id,
            'tanggal_daftar' => Carbon::today()->toDateString(),
            'nomor_antrean' => 1,
            'status' => 'selesai',
        ]);

        $pemeriksaan = Pemeriksaan::create([
            'pendaftaran_id' => $pendaftaran->id,
            'dokter_id' => $dokter->id,
            'waktu_pemeriksaan' => now(),
            'keluhan' => 'Pemeriksaan',
            'hasil_pemeriksaan' => 'Baik',
        ]);

        $component = Livewire::actingAs($kasirUser)
            ->test(KasirProsesPembayaran::class, ['pendaftaran' => $pendaftaran])
            ->set('selectedAsuransiId', $asuransi->id)
            ->set('prioritasKlaim', '1')
            ->set('nominalKlaim', 50000)
            ->call('ajukanKlaimAsuransi');

        $pembayaran = Pembayaran::where('pendaftaran_id', $pendaftaran->id)->first();

        // Coba tutup transaksi saat klaim masih berstatus 'diajukan'
        $component->call('tutupTransaksi');

        // Transaksi GAGAL ditutup
        $this->assertFalse($pembayaran->fresh()->is_closed);

        // Setelah klaim diputus, transaksi dapat ditutup
        $klaim = Klaim::where('pembayaran_id', $pembayaran->id)->first();
        $component->set('selectedKlaimId', $klaim->id)
            ->set('statusKeputusan', 'disetujui')
            ->set('nominalDisetujui', 50000)
            ->call('prosesKeputusanKlaim')
            ->call('tutupTransaksi');

        $this->assertTrue($pembayaran->fresh()->is_closed);
    }

    /**
     * Test 6: UJI INTEGRASI END-TO-END SESUAI SEQUENCE DIAGRAM WAJIB
     * Pasien terdaftar -> Dokter 1 tidak hadir -> Pasien dialihkan ke Dokter 2 ->
     * Dokter 2 periksa & buat resep (termasuk obat stok 0) -> Kasir tebus resep & hitung biaya ->
     * Klaim asuransi -> Tutup transaksi.
     */
    public function test_uji_integrasi_end_to_end_seluruh_aturan_bisnis(): void
    {
        $admin = User::where('role', 'admin')->first();
        $dokterUser1 = User::where('email', 'dokter1@klinik.test')->first();
        $dokter1 = $dokterUser1->dokter;
        $dokterUser2 = User::where('email', 'dokter2@klinik.test')->first();
        $dokter2 = $dokterUser2->dokter;
        $kasirUser = User::where('email', 'kasir@klinik.test')->first();

        $pasien = Pasien::where('no_rm', 'RM-2026-0001')->first(); // Pasien 2 Asuransi (Kondisi Khusus 3)
        $bpjs = PerusahaanAsuransi::where('kode_asuransi', 'BPJS-001')->first();
        $tindakan = KatalogTindakan::first(); // Tarif 50.000
        $diagnosis = KatalogDiagnosis::first();
        $obatAda = Obat::where('stok', '>', 0)->first(); // Stok 50
        $obatHabis = Obat::where('stok', 0)->first(); // Stok 0 (Kondisi Khusus 2)

        $tanggal = Carbon::now()->next(Carbon::MONDAY)->toDateString();

        // 1. Pasien terdaftar ke Dokter 1
        $pendaftaran = Pendaftaran::create([
            'pasien_id' => $pasien->id,
            'dokter_id' => $dokter1->id,
            'tanggal_daftar' => $tanggal,
            'nomor_antrean' => 1,
            'status' => 'terdaftar',
        ]);

        // 2. Dokter 1 tidak hadir -> Pasien dipindahkan ke Dokter 2 (Kondisi Khusus 1)
        KehadiranDokter::create([
            'dokter_id' => $dokter1->id,
            'tanggal' => $tanggal,
            'status' => 'tidak_hadir',
            'updated_by' => $admin->id,
        ]);

        PemindahanDokter::create([
            'pendaftaran_id' => $pendaftaran->id,
            'dokter_asal_id' => $dokter1->id,
            'dokter_tujuan_id' => $dokter2->id,
            'waktu_pindah' => now(),
            'alasan' => 'Dokter 1 berhalangan hadir',
            'petugas_id' => $admin->id,
        ]);

        $pendaftaran->update(['dokter_id' => $dokter2->id]);

        // 3. Dokter 2 melakukan pemeriksaan & meresepkan obat (Kondisi Khusus 2: ada obat stok 0)
        Livewire::actingAs($dokterUser2)
            ->test(FormPemeriksaan::class, ['pendaftaran' => $pendaftaran])
            ->set('keluhan', 'Demam tinggi dan batuk parah')
            ->set('hasil_pemeriksaan', 'Faringitis akut')
            ->set('diagnosisList', [['diagnosis_id' => $diagnosis->id]])
            ->set('tindakanList', [['tindakan_id' => $tindakan->id, 'jumlah' => 1]])
            ->set('berikanResep', true)
            ->set('resepList', [
                ['obat_id' => $obatAda->id, 'jumlah' => 10, 'aturan_pakai' => '3x1 tablet'],
                ['obat_id' => $obatHabis->id, 'jumlah' => 10, 'aturan_pakai' => '1x1 tablet'],
            ])
            ->call('simpanPemeriksaan');

        $this->assertEquals('selesai', $pendaftaran->fresh()->status);
        $pemeriksaan = Pemeriksaan::where('pendaftaran_id', $pendaftaran->id)->first();
        $resep = Resep::where('pemeriksaan_id', $pemeriksaan->id)->first();
        $this->assertEquals('dibuat', $resep->status); // Kondisi Khusus 7

        // 4. Kasir memproses billing:
        // Awalnya resep berstatus dibuat (belum ditebus) -> biaya obat = Rp 0
        $kasirLivewire = Livewire::actingAs($kasirUser)
            ->test(KasirProsesPembayaran::class, ['pendaftaran' => $pendaftaran]);

        // Kasir menebus resep -> status 'ditebus', stok obat berkurang, biaya obat masuk
        $kasirLivewire->call('tebusResep', $resep->id);

        $pembayaran = Pembayaran::where('pendaftaran_id', $pendaftaran->id)->first();
        $this->assertNotNull($pembayaran);

        // Biaya: Pendaftaran (25.000) + Pemeriksaan (50.000) + Tindakan (50.000) + Obat (10 * 10.000 = 100.000) = 225.000
        $this->assertEquals(225000.00, $pembayaran->fresh()->total_biaya);

        // 5. Kasir mengajukan klaim ke BPJS Kesehatan (Kondisi Khusus 3 & 4)
        $kasirLivewire->set('selectedAsuransiId', $bpjs->id)
            ->set('prioritasKlaim', '1')
            ->set('nominalKlaim', 125000)
            ->call('ajukanKlaimAsuransi');

        $klaim = Klaim::where('pembayaran_id', $pembayaran->id)->first();

        // BPJS hanya menyetujui sebagian tindakan: Rp 100.000 (Kondisi Khusus 4)
        $kasirLivewire->set('selectedKlaimId', $klaim->id)
            ->set('statusKeputusan', 'sebagian')
            ->set('nominalDisetujui', 100000)
            ->call('prosesKeputusanKlaim');

        // Sisa biaya (Rp 125.000) menjadi beban tanggungan pasien, status 'belum_lunas'
        $this->assertEquals('belum_lunas', $pembayaran->fresh()->status);
        $this->assertEquals(125000.00, $pembayaran->fresh()->total_ditanggung_pasien);

        // 6. Pasien melunasi sisa tanggungan di kasir
        $kasirLivewire->call('bayarSisaPasien');
        $this->assertEquals('lunas', $pembayaran->fresh()->status);

        // 7. Kasir menutup transaksi
        $kasirLivewire->call('tutupTransaksi');
        $this->assertTrue($pembayaran->fresh()->is_closed);
    }

    /**
     * Test 7: Validasi batas maksimal nominal klaim & sinkronisasi 4 komponen biaya
     * setelah klaim disetujui sebagian/tahap 1 lalu tebus resep obat.
     */
    public function test_validasi_batas_maksimal_klaim_dan_sinkronisasi_komponen_setelah_tebus_resep(): void
    {
        $kasirUser = User::where('email', 'kasir@klinik.test')->first();
        $dokter = Dokter::first();
        $pasien = Pasien::where('no_rm', 'RM-2026-0001')->first();
        $bpjs = PerusahaanAsuransi::where('kode_asuransi', 'BPJS-001')->first();
        $mandiri = PerusahaanAsuransi::where('kode_asuransi', 'INH-002')->first();
        $tindakan = KatalogTindakan::first(); // Tarif 50.000
        $obat = Obat::where('stok', '>', 0)->first(); // Harga 10.000

        $pendaftaran = Pendaftaran::create([
            'pasien_id' => $pasien->id,
            'dokter_id' => $dokter->id,
            'tanggal_daftar' => Carbon::today()->toDateString(),
            'nomor_antrean' => 1,
            'status' => 'selesai',
        ]);

        $pemeriksaan = Pemeriksaan::create([
            'pendaftaran_id' => $pendaftaran->id,
            'dokter_id' => $dokter->id,
            'waktu_pemeriksaan' => now(),
            'keluhan' => 'Batuk',
            'hasil_pemeriksaan' => 'ISPA',
        ]);

        TindakanPemeriksaan::create([
            'pemeriksaan_id' => $pemeriksaan->id,
            'tindakan_id' => $tindakan->id,
            'jumlah' => 1,
            'tarif_saat_itu' => $tindakan->tarif,
        ]);

        $resep = Resep::create([
            'pemeriksaan_id' => $pemeriksaan->id,
            'tanggal_resep' => Carbon::today()->toDateString(),
            'status' => 'dibuat',
        ]);

        DetailResep::create([
            'resep_id' => $resep->id,
            'obat_id' => $obat->id,
            'jumlah' => 10, // 10 * 10.000 = 100.000
            'aturan_pakai' => '3x1 tablet',
            'tersedia_saat_resep' => true,
        ]);

        // 1. Sebelum tebus resep: Pendaftaran (25k) + Pemeriksaan (50k) + Tindakan (50k) = 125.000
        $component = Livewire::actingAs($kasirUser)
            ->test(KasirProsesPembayaran::class, ['pendaftaran' => $pendaftaran])
            ->assertSet('nominalKlaim', 125000.0);

        $pembayaran = Pembayaran::where('pendaftaran_id', $pendaftaran->id)->first();

        // Ajukan klaim pertama Rp 125.000 ke BPJS dan setujui penuh
        $component->set('selectedAsuransiId', $bpjs->id)
            ->set('prioritasKlaim', '1')
            ->set('nominalKlaim', 125000)
            ->call('ajukanKlaimAsuransi')
            ->assertHasNoErrors();

        $klaim1 = Klaim::where('pembayaran_id', $pembayaran->id)->first();

        $component->call('bukaModalKeputusan', $klaim1->id)
            ->set('statusKeputusan', 'disetujui')
            ->call('prosesKeputusanKlaim')
            ->assertHasNoErrors()
            ->assertSet('nominalKlaim', 0.0);

        // Pastikan distribusi berurutan pada 4 komponen (3 komponen pertama lunas ditanggung asuransi)
        $this->assertDatabaseHas('komponen_biayas', [
            'pembayaran_id' => $pembayaran->id,
            'jenis' => 'pendaftaran',
            'jumlah' => 25000.00,
            'ditanggung_asuransi' => 25000.00,
            'ditanggung_pasien' => 0.00,
            'status_bayar' => 'lunas',
        ]);
        $this->assertDatabaseHas('komponen_biayas', [
            'pembayaran_id' => $pembayaran->id,
            'jenis' => 'pemeriksaan',
            'jumlah' => 50000.00,
            'ditanggung_asuransi' => 50000.00,
            'ditanggung_pasien' => 0.00,
            'status_bayar' => 'lunas',
        ]);
        $this->assertDatabaseHas('komponen_biayas', [
            'pembayaran_id' => $pembayaran->id,
            'jenis' => 'tindakan',
            'jumlah' => 50000.00,
            'ditanggung_asuransi' => 50000.00,
            'ditanggung_pasien' => 0.00,
            'status_bayar' => 'lunas',
        ]);

        // 2. Kasir menebus resep obat (Rp 100.000) -> Total tagihan menjadi Rp 225.000, sisa belum terklaim Rp 100.000
        $component->call('tebusResep', $resep->id)
            ->assertSet('nominalKlaim', 100000.0);

        $pembayaranFresh = $pembayaran->fresh();
        $this->assertEquals(225000.00, $pembayaranFresh->total_biaya);
        $this->assertEquals(125000.00, $pembayaranFresh->total_ditanggung_asuransi);
        $this->assertEquals(100000.00, $pembayaranFresh->total_ditanggung_pasien);
        $this->assertEquals('belum_lunas', $pembayaranFresh->status);

        $this->assertDatabaseHas('komponen_biayas', [
            'pembayaran_id' => $pembayaran->id,
            'jenis' => 'obat',
            'jumlah' => 100000.00,
            'ditanggung_asuransi' => 0.00,
            'ditanggung_pasien' => 100000.00,
            'status_bayar' => 'belum_lunas',
        ]);

        // 3. Tolak pengajuan klaim <= 0 atau melebihi sisa tagihan Rp 100.000 (misal Rp 225.000)
        $component->set('selectedAsuransiId', $mandiri->id)
            ->set('prioritasKlaim', '2')
            ->set('nominalKlaim', 0)
            ->call('ajukanKlaimAsuransi')
            ->assertHasErrors(['nominalKlaim']);

        $component->set('nominalKlaim', 225000)
            ->call('ajukanKlaimAsuransi')
            ->assertHasErrors(['nominalKlaim']);

        $this->assertEquals(1, $pembayaran->klaims()->count());

        // 4. Ajukan klaim kedua sebesar maksimal sisa tagihan (Rp 100.000) -> berhasil
        $component->set('nominalKlaim', 100000)
            ->call('ajukanKlaimAsuransi')
            ->assertHasNoErrors();

        $klaim2 = Klaim::where('pembayaran_id', $pembayaran->id)
            ->where('id', '!=', $klaim1->id)
            ->first();
        $this->assertNotNull($klaim2);

        // Validasi keputusan klaim sebagian tidak boleh melebihi nominal diajukan / sisa tagihan
        $component->call('bukaModalKeputusan', $klaim2->id)
            ->set('statusKeputusan', 'sebagian')
            ->set('nominalDisetujui', 150000)
            ->call('prosesKeputusanKlaim')
            ->assertHasErrors(['nominalDisetujui']);

        // Setujui penuh klaim kedua (Rp 100.000)
        $component->set('statusKeputusan', 'disetujui')
            ->call('prosesKeputusanKlaim')
            ->assertHasNoErrors()
            ->assertSet('nominalKlaim', 0.0);

        $pembayaranAkhir = $pembayaran->fresh();
        $this->assertEquals(225000.00, $pembayaranAkhir->total_biaya);
        $this->assertEquals(225000.00, $pembayaranAkhir->total_ditanggung_asuransi);
        $this->assertEquals(0.00, $pembayaranAkhir->total_ditanggung_pasien);
        $this->assertEquals('lunas', $pembayaranAkhir->status);

        $this->assertDatabaseHas('komponen_biayas', [
            'pembayaran_id' => $pembayaran->id,
            'jenis' => 'obat',
            'jumlah' => 100000.00,
            'ditanggung_asuransi' => 100000.00,
            'ditanggung_pasien' => 0.00,
            'status_bayar' => 'lunas',
        ]);
    }

    /**
     * Test 8: Sinkronisasi KPI Klaim Asuransi di Dashboard Kasir dengan total_ditanggung_asuransi.
     */
    public function test_kpi_klaim_dashboard_kasir_sinkron_dengan_total_ditanggung_asuransi(): void
    {
        $kasirUser = User::where('email', 'kasir@klinik.test')->first();
        $dokter = Dokter::first();
        $pasien = Pasien::where('no_rm', 'RM-2026-0001')->first();
        $bpjs = PerusahaanAsuransi::where('kode_asuransi', 'BPJS-001')->first();
        $mandiri = PerusahaanAsuransi::where('kode_asuransi', 'INH-002')->first();
        $tanggal = Carbon::today()->toDateString();

        $pendaftaran = Pendaftaran::create([
            'pasien_id' => $pasien->id,
            'dokter_id' => $dokter->id,
            'tanggal_daftar' => $tanggal,
            'nomor_antrean' => 1,
            'status' => 'selesai',
        ]);

        Pemeriksaan::create([
            'pendaftaran_id' => $pendaftaran->id,
            'dokter_id' => $dokter->id,
            'waktu_pemeriksaan' => now(),
            'keluhan' => 'Kontrol rutin',
            'hasil_pemeriksaan' => 'Stabil',
        ]);

        // Tagihan awal = Rp 75.000 (Pendaftaran 25.000 + Pemeriksaan 50.000)
        $component = Livewire::actingAs($kasirUser)
            ->test(KasirProsesPembayaran::class, ['pendaftaran' => $pendaftaran]);

        $pembayaran = Pembayaran::where('pendaftaran_id', $pendaftaran->id)->first();

        // Klaim 1 diajukan Rp 75.000 lalu ditolak (tidak boleh menambah KPI ditanggung asuransi)
        $component->set('selectedAsuransiId', $bpjs->id)
            ->set('prioritasKlaim', '1')
            ->set('nominalKlaim', 75000)
            ->call('ajukanKlaimAsuransi');

        $klaimDitolak = Klaim::where('pembayaran_id', $pembayaran->id)->first();

        $component->call('bukaModalKeputusan', $klaimDitolak->id)
            ->set('statusKeputusan', 'ditolak')
            ->call('prosesKeputusanKlaim');

        // Klaim 2 diajukan Rp 75.000 ke Mandiri dan disetujui penuh -> status lunas
        $component->set('selectedAsuransiId', $mandiri->id)
            ->set('prioritasKlaim', '2')
            ->set('nominalKlaim', 75000)
            ->call('ajukanKlaimAsuransi');

        $klaimDisetujui = Klaim::where('pembayaran_id', $pembayaran->id)
            ->where('id', '!=', $klaimDitolak->id)
            ->first();

        $component->call('bukaModalKeputusan', $klaimDisetujui->id)
            ->set('statusKeputusan', 'disetujui')
            ->call('prosesKeputusanKlaim');

        // Dashboard Kasir harus menampilkan Rp 75.000 (identik dengan total_ditanggung_asuransi & <= Pendapatan Lunas)
        Livewire::actingAs($kasirUser)
            ->test(KasirDashboard::class)
            ->set('tanggal', $tanggal)
            ->assertViewHas('totalPendapatanLunas', 75000.0)
            ->assertViewHas('totalKlaimDiajukan', 75000.0)
            ->assertViewHas('totalTagihanTertunda', 0.0);
    }
}
