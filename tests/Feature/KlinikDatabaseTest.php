<?php

namespace Tests\Feature;

use App\Models\DetailResep;
use App\Models\DiagnosisPemeriksaan;
use App\Models\Dokter;
use App\Models\JadwalPraktek;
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
use App\Models\RevisiTagihan;
use App\Models\TindakanPemeriksaan;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class KlinikDatabaseTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_seeder_creates_expected_users(): void
    {
        $this->assertDatabaseHas('users', [
            'email' => 'admin@klinik.test',
            'role' => 'admin',
        ]);
        $this->assertDatabaseHas('users', [
            'email' => 'dokter1@klinik.test',
            'role' => 'dokter',
        ]);
        $this->assertDatabaseHas('users', [
            'email' => 'dokter2@klinik.test',
            'role' => 'dokter',
        ]);
        $this->assertDatabaseHas('users', [
            'email' => 'kasir@klinik.test',
            'role' => 'kasir',
        ]);

        $admin = User::where('email', 'admin@klinik.test')->first();
        $this->assertTrue(Hash::check('password', $admin->password));
    }

    public function test_dokters_and_replacement_schedules(): void
    {
        $this->assertCount(2, Dokter::all());

        // Pastikan kedua dokter memiliki jadwal di hari Senin
        $jadwalSenin = JadwalPraktek::where('hari', 'Senin')->get();
        $this->assertCount(2, $jadwalSenin);
    }

    public function test_patient_with_two_insurances(): void
    {
        $pasien1 = Pasien::where('no_rm', 'RM-2026-0001')->first();
        $this->assertNotNull($pasien1);
        $this->assertCount(2, $pasien1->asuransiPasiens);

        $prioritas1 = $pasien1->asuransiPasiens()->where('prioritas', '1')->first();
        $prioritas2 = $pasien1->asuransiPasiens()->where('prioritas', '2')->first();

        $this->assertEquals('BPJS Kesehatan', $prioritas1->perusahaanAsuransi->nama);
        $this->assertEquals('Mandiri Inhealth', $prioritas2->perusahaanAsuransi->nama);
    }

    public function test_catalogs_and_drug_stock(): void
    {
        $this->assertCount(3, KatalogDiagnosis::all());
        $this->assertCount(3, KatalogTindakan::all());
        $this->assertCount(3, Obat::all());

        $obatHabis = Obat::where('stok', 0)->first();
        $this->assertNotNull($obatHabis);
        $this->assertEquals('OBT03', $obatHabis->kode_obat);
    }

    public function test_business_rules_flow(): void
    {
        $petugas = User::where('role', 'admin')->first();
        $dokter1 = Dokter::first();
        $dokter2 = Dokter::skip(1)->first();
        $pasien = Pasien::first();
        $icd = KatalogDiagnosis::first();
        $tindakan = KatalogTindakan::first();
        $obatAda = Obat::where('stok', '>', 0)->first();
        $obatHabis = Obat::where('stok', 0)->first();

        // 1. Pendaftaran
        $pendaftaran = Pendaftaran::create([
            'pasien_id' => $pasien->id,
            'dokter_id' => $dokter1->id,
            'tanggal_daftar' => '2026-11-18',
            'nomor_antrean' => 1,
            'status' => 'terdaftar',
        ]);

        // Aturan 1: Dokter tidak hadir & dipindahkan ke dokter pengganti
        $kehadiran = KehadiranDokter::create([
            'dokter_id' => $dokter1->id,
            'tanggal' => '2026-11-18',
            'status' => 'tidak_hadir',
            'updated_by' => $petugas->id,
        ]);

        $pemindahan = PemindahanDokter::create([
            'pendaftaran_id' => $pendaftaran->id,
            'dokter_asal_id' => $dokter1->id,
            'dokter_tujuan_id' => $dokter2->id,
            'waktu_pindah' => now(),
            'alasan' => 'Dokter berhalangan hadir',
            'petugas_id' => $petugas->id,
        ]);

        $this->assertNotNull($pemindahan->id);

        // Dokter pengganti melakukan pemeriksaan
        $pemeriksaan = Pemeriksaan::create([
            'pendaftaran_id' => $pendaftaran->id,
            'dokter_id' => $dokter2->id,
            'waktu_pemeriksaan' => now(),
            'keluhan' => 'Demam dan pusing',
            'hasil_pemeriksaan' => 'Kondisi stabil',
        ]);

        // Multiple diagnosis & tindakan
        $diagPem = DiagnosisPemeriksaan::create([
            'pemeriksaan_id' => $pemeriksaan->id,
            'diagnosis_id' => $icd->id,
            'waktu_catat' => now(),
            'aktif' => true,
        ]);

        $tindPem = TindakanPemeriksaan::create([
            'pemeriksaan_id' => $pemeriksaan->id,
            'tindakan_id' => $tindakan->id,
            'jumlah' => 1,
            'tarif_saat_itu' => $tindakan->tarif,
        ]);

        // Aturan 2: Resep dengan obat stok habis
        $resep = Resep::create([
            'pemeriksaan_id' => $pemeriksaan->id,
            'tanggal_resep' => '2026-11-18',
            'status' => 'dibuat',
        ]);

        $detailAda = DetailResep::create([
            'resep_id' => $resep->id,
            'obat_id' => $obatAda->id,
            'jumlah' => 10,
            'aturan_pakai' => '3x1 tablet',
            'tersedia_saat_resep' => true,
        ]);

        $detailHabis = DetailResep::create([
            'resep_id' => $resep->id,
            'obat_id' => $obatHabis->id,
            'jumlah' => 10,
            'aturan_pakai' => '1x1 tablet',
            'tersedia_saat_resep' => false,
        ]);

        $this->assertFalse($detailHabis->tersedia_saat_resep);

        // Aturan 4 & Pembayaran
        $pembayaran = Pembayaran::create([
            'pendaftaran_id' => $pendaftaran->id,
            'tanggal_bayar' => null,
            'total_biaya' => 60000,
            'total_ditanggung_asuransi' => 50000,
            'total_ditanggung_pasien' => 10000,
            'status' => 'belum_lunas',
            'is_closed' => false,
        ]);

        $komponenTindakan = KomponenBiaya::create([
            'pembayaran_id' => $pembayaran->id,
            'jenis' => 'tindakan',
            'jumlah' => 50000,
            'ditanggung_asuransi' => 50000,
            'ditanggung_pasien' => 0,
            'status_bayar' => 'lunas',
        ]);

        $komponenObat = KomponenBiaya::create([
            'pembayaran_id' => $pembayaran->id,
            'jenis' => 'obat',
            'jumlah' => 10000,
            'ditanggung_asuransi' => 0,
            'ditanggung_pasien' => 10000,
            'status_bayar' => 'belum_lunas',
        ]);

        // Klaim asuransi
        $asuransi = PerusahaanAsuransi::first();
        $klaim = Klaim::create([
            'pembayaran_id' => $pembayaran->id,
            'perusahaan_asuransi_id' => $asuransi->id,
            'prioritas' => '1',
            'jumlah_diajukan' => 50000,
            'jumlah_disetujui' => 50000,
            'status' => 'disetujui',
        ]);

        // Aturan 6: Revisi tagihan jika dokter mengubah diagnosis
        $revisi = RevisiTagihan::create([
            'pembayaran_id' => $pembayaran->id,
            'waktu' => now(),
            'selisih' => 0,
            'alasan' => 'Perubahan diagnosis sekunder',
        ]);

        $this->assertDatabaseHas('revisi_tagihans', ['id' => $revisi->id]);
        $this->assertEquals(2, $pembayaran->komponenBiayas()->count());
        $this->assertEquals(1, $pembayaran->klaims()->count());
    }
}
