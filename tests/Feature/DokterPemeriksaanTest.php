<?php

namespace Tests\Feature;

use App\Livewire\Dokter\Dashboard as DokterDashboard;
use App\Livewire\Dokter\FormPemeriksaan as DokterFormPemeriksaan;
use App\Livewire\Dokter\RevisiDiagnosis as DokterRevisiDiagnosis;
use App\Models\DiagnosisPemeriksaan;
use App\Models\Dokter;
use App\Models\KatalogDiagnosis;
use App\Models\KatalogTindakan;
use App\Models\Obat;
use App\Models\Pasien;
use App\Models\Pembayaran;
use App\Models\Pemeriksaan;
use App\Models\PemindahanDokter;
use App\Models\Pendaftaran;
use App\Models\Resep;
use App\Models\RevisiTagihan;
use App\Models\TindakanPemeriksaan;
use App\Models\User;
use Carbon\Carbon;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class DokterPemeriksaanTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    /**
     * Test 1: Dokter melihat antrean pasiennya (termasuk pasien hasil pemindahan dokter)
     * dan melakukan pemeriksaan dengan banyak diagnosis & banyak tindakan.
     */
    public function test_dokter_melihat_antrean_dan_melakukan_pemeriksaan_multi_diagnosis_dan_tindakan(): void
    {
        $dokterUser1 = User::where('email', 'dokter1@klinik.test')->first();
        $dokter1 = $dokterUser1->dokter;
        $dokterUser2 = User::where('email', 'dokter2@klinik.test')->first();
        $dokter2 = $dokterUser2->dokter;
        $admin = User::where('role', 'admin')->first();

        $pasien1 = Pasien::first();
        $pasien2 = Pasien::skip(1)->first();
        $tanggalHariIni = Carbon::today()->toDateString();

        // 1.1 Pasien 1 terdaftar langsung ke Dokter 1
        $pendaftaran1 = Pendaftaran::create([
            'pasien_id' => $pasien1->id,
            'dokter_id' => $dokter1->id,
            'tanggal_daftar' => $tanggalHariIni,
            'nomor_antrean' => 1,
            'status' => 'terdaftar',
        ]);

        // 1.2 Pasien 2 awalnya terdaftar ke Dokter 2, kemudian dipindahkan ke Dokter 1 (Kondisi Khusus 1)
        $pendaftaran2 = Pendaftaran::create([
            'pasien_id' => $pasien2->id,
            'dokter_id' => $dokter1->id, // Sudah dipindahkan ke dokter 1
            'tanggal_daftar' => $tanggalHariIni,
            'nomor_antrean' => 2,
            'status' => 'terdaftar',
        ]);

        PemindahanDokter::create([
            'pendaftaran_id' => $pendaftaran2->id,
            'dokter_asal_id' => $dokter2->id,
            'dokter_tujuan_id' => $dokter1->id,
            'waktu_pindah' => now(),
            'alasan' => 'Dokter 2 berhalangan hadir',
            'petugas_id' => $admin->id,
        ]);

        // 1.3 Dokter 1 membuka dashboard dan melihat 2 antrean pasien
        Livewire::actingAs($dokterUser1)
            ->test(DokterDashboard::class)
            ->set('tanggal', $tanggalHariIni)
            ->assertSee($pasien1->nama)
            ->assertSee($pasien2->nama)
            ->assertSee('Pindahan dari '.$dokter2->nama);

        // 1.4 Dokter 1 melakukan pemeriksaan pada Pasien 1 (Multi-diagnosis & multi-tindakan)
        $diag1 = KatalogDiagnosis::first();
        $diag2 = KatalogDiagnosis::skip(1)->first();
        $tind1 = KatalogTindakan::first();
        $tind2 = KatalogTindakan::skip(1)->first();

        Livewire::actingAs($dokterUser1)
            ->test(DokterFormPemeriksaan::class, ['pendaftaran' => $pendaftaran1])
            ->set('keluhan', 'Demam tinggi 3 hari dan sakit tenggorokan')
            ->set('hasil_pemeriksaan', 'Suhu 38.5C, faring hiperemis, pembesaran tonsil')
            ->set('catatan_tambahan', 'Banyak minum air putih hangat dan istirahat')
            ->set('diagnosisList', [
                ['diagnosis_id' => $diag1->id],
                ['diagnosis_id' => $diag2->id],
            ])
            ->set('tindakanList', [
                ['tindakan_id' => $tind1->id, 'jumlah' => 1],
                ['tindakan_id' => $tind2->id, 'jumlah' => 2],
            ])
            ->set('berikanResep', false)
            ->call('simpanPemeriksaan')
            ->assertHasNoErrors()
            ->assertRedirect(route('dokter.dashboard'));

        // 1.5 Verifikasi database
        $this->assertDatabaseHas('pemeriksaans', [
            'pendaftaran_id' => $pendaftaran1->id,
            'dokter_id' => $dokter1->id,
            'keluhan' => 'Demam tinggi 3 hari dan sakit tenggorokan',
        ]);

        $pemeriksaan = Pemeriksaan::where('pendaftaran_id', $pendaftaran1->id)->first();
        $this->assertNotNull($pemeriksaan);

        // Multi diagnosis tercatat aktif
        $this->assertEquals(2, DiagnosisPemeriksaan::where('pemeriksaan_id', $pemeriksaan->id)->where('aktif', true)->count());

        // Multi tindakan tercatat dengan tarif terkunci
        $this->assertEquals(2, TindakanPemeriksaan::where('pemeriksaan_id', $pemeriksaan->id)->count());
        $this->assertDatabaseHas('tindakan_pemeriksaans', [
            'pemeriksaan_id' => $pemeriksaan->id,
            'tindakan_id' => $tind1->id,
            'tarif_saat_itu' => $tind1->tarif,
        ]);

        // Status pendaftaran berubah menjadi selesai
        $this->assertDatabaseHas('pendaftarans', [
            'id' => $pendaftaran1->id,
            'status' => 'selesai',
        ]);
    }

    /**
     * Test 2: Peresepan obat dengan obat stok tersedia & obat stok 0 (Kondisi Khusus 2).
     */
    public function test_resep_obat_dengan_penanganan_stok_habis(): void
    {
        $dokterUser = User::where('email', 'dokter1@klinik.test')->first();
        $dokter = $dokterUser->dokter;
        $pasien = Pasien::first();
        $diag = KatalogDiagnosis::first();
        $tind = KatalogTindakan::first();

        $obatAda = Obat::where('stok', '>', 0)->first();
        $obatHabis = Obat::where('stok', 0)->first();

        $pendaftaran = Pendaftaran::create([
            'pasien_id' => $pasien->id,
            'dokter_id' => $dokter->id,
            'tanggal_daftar' => Carbon::today()->toDateString(),
            'nomor_antrean' => 1,
            'status' => 'terdaftar',
        ]);

        Livewire::actingAs($dokterUser)
            ->test(DokterFormPemeriksaan::class, ['pendaftaran' => $pendaftaran])
            ->set('keluhan', 'Alergi dingin dan bersin-bersin')
            ->set('hasil_pemeriksaan', 'Rinitis alergi ringan')
            ->set('diagnosisList', [
                ['diagnosis_id' => $diag->id],
            ])
            ->set('tindakanList', [
                ['tindakan_id' => $tind->id, 'jumlah' => 1],
            ])
            ->set('berikanResep', true)
            ->set('resepList', [
                ['obat_id' => $obatAda->id, 'jumlah' => 10, 'aturan_pakai' => '3x1 tablet sesudah makan'],
                ['obat_id' => $obatHabis->id, 'jumlah' => 10, 'aturan_pakai' => '1x1 tablet malam hari'],
            ])
            ->call('simpanPemeriksaan')
            ->assertHasNoErrors()
            ->assertRedirect(route('dokter.dashboard'));

        $pemeriksaan = Pemeriksaan::where('pendaftaran_id', $pendaftaran->id)->first();
        $this->assertNotNull($pemeriksaan);

        // Verifikasi Resep terbuat dengan status 'dibuat' (Kondisi Khusus 7)
        $resep = Resep::where('pemeriksaan_id', $pemeriksaan->id)->first();
        $this->assertNotNull($resep);
        $this->assertEquals('dibuat', $resep->status);

        // Verifikasi Detail Resep: Obat stok tersedia = true, Obat stok habis = false (Kondisi Khusus 2)
        $this->assertDatabaseHas('detail_reseps', [
            'resep_id' => $resep->id,
            'obat_id' => $obatAda->id,
            'tersedia_saat_resep' => true,
        ]);

        $this->assertDatabaseHas('detail_reseps', [
            'resep_id' => $resep->id,
            'obat_id' => $obatHabis->id,
            'tersedia_saat_resep' => false,
        ]);
    }

    /**
     * Test 3: Pemeriksaan tanpa resep obat tetap selesai dengan sempurna.
     */
    public function test_pemeriksaan_tanpa_resep_berhasil_diselesaikan(): void
    {
        $dokterUser = User::where('email', 'dokter1@klinik.test')->first();
        $dokter = $dokterUser->dokter;
        $pasien = Pasien::first();
        $diag = KatalogDiagnosis::first();
        $tind = KatalogTindakan::first();

        $pendaftaran = Pendaftaran::create([
            'pasien_id' => $pasien->id,
            'dokter_id' => $dokter->id,
            'tanggal_daftar' => Carbon::today()->toDateString(),
            'nomor_antrean' => 1,
            'status' => 'terdaftar',
        ]);

        Livewire::actingAs($dokterUser)
            ->test(DokterFormPemeriksaan::class, ['pendaftaran' => $pendaftaran])
            ->set('keluhan', 'Kontrol kesehatan rutin')
            ->set('hasil_pemeriksaan', 'Kondisi umum sehat walafiat')
            ->set('diagnosisList', [
                ['diagnosis_id' => $diag->id],
            ])
            ->set('tindakanList', [
                ['tindakan_id' => $tind->id, 'jumlah' => 1],
            ])
            ->set('berikanResep', false)
            ->call('simpanPemeriksaan')
            ->assertHasNoErrors();

        $pemeriksaan = Pemeriksaan::where('pendaftaran_id', $pendaftaran->id)->first();
        $this->assertNotNull($pemeriksaan);
        $this->assertCount(0, $pemeriksaan->reseps);
        $this->assertEquals('selesai', $pendaftaran->fresh()->status);
    }

    /**
     * Test 4: Revisi diagnosis menyimpan riwayat lama (aktif = false), menambah diagnosis baru (aktif = true),
     * dan mencatat log revisi_tagihans jika transaksi pembayaran sudah terbentuk (Kondisi Khusus 6).
     */
    public function test_revisi_diagnosis_dan_pencatatan_revisi_tagihan(): void
    {
        $dokterUser = User::where('email', 'dokter1@klinik.test')->first();
        $dokter = $dokterUser->dokter;
        $pasien = Pasien::first();
        $diagAwal = KatalogDiagnosis::first();
        $diagBaru = KatalogDiagnosis::skip(1)->first();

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
            'waktu_pemeriksaan' => now()->subHour(),
            'keluhan' => 'Nyeri lambung',
            'hasil_pemeriksaan' => 'Dispepsia',
        ]);

        DiagnosisPemeriksaan::create([
            'pemeriksaan_id' => $pemeriksaan->id,
            'diagnosis_id' => $diagAwal->id,
            'waktu_catat' => now()->subHour(),
            'aktif' => true,
        ]);

        // Simulasikan kasir sudah membuat transaksi pembayaran (Kondisi Khusus 6)
        $pembayaran = Pembayaran::create([
            'pendaftaran_id' => $pendaftaran->id,
            'tanggal_bayar' => null,
            'total_biaya' => 50000,
            'total_ditanggung_asuransi' => 50000,
            'total_ditanggung_pasien' => 0,
            'status' => 'belum_lunas',
            'is_closed' => false,
        ]);

        // Dokter melakukan revisi diagnosis
        Livewire::actingAs($dokterUser)
            ->test(DokterRevisiDiagnosis::class, ['pendaftaran' => $pendaftaran])
            ->set('newDiagnosisList', [
                ['diagnosis_id' => $diagBaru->id],
            ])
            ->set('alasan_revisi', 'Hasil lab lanjutan menunjukkan tanda gastritis erosif')
            ->call('simpanRevisiDiagnosis')
            ->assertHasNoErrors();

        // 1. Verifikasi diagnosis awal dinonaktifkan (aktif = false)
        $this->assertDatabaseHas('diagnosis_pemeriksaans', [
            'pemeriksaan_id' => $pemeriksaan->id,
            'diagnosis_id' => $diagAwal->id,
            'aktif' => false,
        ]);

        // 2. Verifikasi diagnosis baru tersimpan aktif (aktif = true)
        $this->assertDatabaseHas('diagnosis_pemeriksaans', [
            'pemeriksaan_id' => $pemeriksaan->id,
            'diagnosis_id' => $diagBaru->id,
            'aktif' => true,
        ]);

        // 3. Verifikasi tercatat di tabel revisi_tagihans karena pembayaran sudah ada
        $this->assertDatabaseHas('revisi_tagihans', [
            'pembayaran_id' => $pembayaran->id,
            'selisih' => 0.00,
        ]);

        $revisi = RevisiTagihan::where('pembayaran_id', $pembayaran->id)->first();
        $this->assertNotNull($revisi);
        $this->assertStringContainsString('gastritis erosif', $revisi->alasan);
    }

    /**
     * Test 5: Keamanan akses pemeriksaan (hanya dokter pemilik antrean yang berhak).
     */
    public function test_keamanan_akses_pemeriksaan_antar_dokter(): void
    {
        $dokterUser1 = User::where('email', 'dokter1@klinik.test')->first();
        $dokterUser2 = User::where('email', 'dokter2@klinik.test')->first();
        $dokter1 = $dokterUser1->dokter;
        $pasien = Pasien::first();

        // Pendaftaran milik Dokter 1
        $pendaftaran = Pendaftaran::create([
            'pasien_id' => $pasien->id,
            'dokter_id' => $dokter1->id,
            'tanggal_daftar' => Carbon::today()->toDateString(),
            'nomor_antrean' => 1,
            'status' => 'terdaftar',
        ]);

        // Dokter 2 mencoba membuka pemeriksaan milik Dokter 1 -> 403 Forbidden
        $this->actingAs($dokterUser2)
            ->get(route('dokter.periksa', $pendaftaran->id))
            ->assertStatus(403);
    }
}
