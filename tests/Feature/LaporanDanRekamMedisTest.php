<?php

namespace Tests\Feature;

use App\Livewire\Admin\Dashboard as AdminDashboard;
use App\Livewire\Admin\LaporanAudit;
use App\Livewire\Dokter\Dashboard as DokterDashboard;
use App\Livewire\Dokter\FormPemeriksaan;
use App\Livewire\Dokter\RevisiDiagnosis;
use App\Livewire\Dokter\RiwayatPasien;
use App\Livewire\Kasir\Dashboard as KasirDashboard;
use App\Models\Dokter;
use App\Models\KatalogDiagnosis;
use App\Models\KatalogTindakan;
use App\Models\Pasien;
use App\Models\Pembayaran;
use App\Models\Pemeriksaan;
use App\Models\Pendaftaran;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class LaporanDanRekamMedisTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_filter_status_dan_rentang_tanggal_di_dashboard_admin_dokter_dan_kasir(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $dokterUser1 = User::where('email', 'dokter1@klinik.test')->firstOrFail();
        $dokter1 = $dokterUser1->dokter;
        $kasir = User::where('role', 'kasir')->firstOrFail();

        $pasien1 = Pasien::where('no_rm', 'RM-2026-0001')->firstOrFail();
        $pasien2 = Pasien::where('no_rm', 'RM-2026-0002')->firstOrFail();
        $today = now('Asia/Jakarta')->toDateString();

        // Buat antrean hari ini dengan 3 status berbeda (terdaftar, selesai, dibatalkan)
        Pendaftaran::create([
            'pasien_id' => $pasien1->id,
            'dokter_id' => $dokter1->id,
            'tanggal_daftar' => $today,
            'nomor_antrean' => 1,
            'status' => 'terdaftar',
        ]);

        $pendaftaranSelesai = Pendaftaran::create([
            'pasien_id' => $pasien2->id,
            'dokter_id' => $dokter1->id,
            'tanggal_daftar' => $today,
            'nomor_antrean' => 2,
            'status' => 'selesai',
        ]);

        Pemeriksaan::create([
            'pendaftaran_id' => $pendaftaranSelesai->id,
            'dokter_id' => $dokter1->id,
            'waktu_pemeriksaan' => now('Asia/Jakarta'),
            'keluhan' => 'Demam',
            'hasil_pemeriksaan' => 'Stabil',
        ]);

        Pembayaran::create([
            'pendaftaran_id' => $pendaftaranSelesai->id,
            'tanggal_bayar' => now('Asia/Jakarta'),
            'total_biaya' => 75000,
            'total_ditanggung_asuransi' => 0,
            'total_ditanggung_pasien' => 75000,
            'status' => 'lunas',
            'is_closed' => true,
        ]);

        $pasienBatal = Pasien::create([
            'no_rm' => 'RM-2026-0099',
            'nomor_identitas' => '3201010101880099',
            'nama' => 'Budi Batal',
            'tanggal_lahir' => '1988-01-01',
            'alamat' => 'Jakarta',
            'no_telepon' => '081200009999',
        ]);

        Pendaftaran::create([
            'pasien_id' => $pasienBatal->id,
            'dokter_id' => $dokter1->id,
            'tanggal_daftar' => $today,
            'nomor_antrean' => 3,
            'status' => 'dibatalkan',
        ]);

        // 1. Admin Dashboard: filter status & preset rentang waktu + Distribusi Dokter
        $adminComp = Livewire::actingAs($admin)
            ->test(AdminDashboard::class)
            ->assertSee('Distribusi Antrean per Dokter')
            ->assertSee($pasien1->nama)
            ->assertSee($pasien2->nama)
            ->assertSee('Budi Batal')
            ->set('filterStatus', 'terdaftar')
            ->assertSee($pasien1->nama)
            ->assertDontSee('Budi Batal')
            ->set('filterStatus', 'dibatalkan')
            ->assertSee('Budi Batal')
            ->assertDontSee($pasien1->nama)
            ->set('filterStatus', 'selesai')
            ->assertSee($pasien2->nama);

        // Preset kustom dari 3 hari lalu hingga hari ini menampilkan juga data seeder
        $adminComp->set('filterStatus', 'semua')
            ->call('setPresetRentang', 'kustom')
            ->set('tanggalMulai', now('Asia/Jakarta')->subDays(3)->toDateString())
            ->set('tanggalSelesai', $today)
            ->assertViewHas('totalSelesai', 3); // 1 hari ini + 2 dari seeder

        // 2. Dokter Dashboard: filter status & tombol Lihat Rekam Medis
        Livewire::actingAs($dokterUser1)
            ->test(DokterDashboard::class)
            ->set('filterStatus', 'selesai')
            ->assertSee($pasien2->nama)
            ->assertSee('Lihat Rekam Medis')
            ->assertDontSee($pasien1->nama)
            ->set('filterStatus', 'terdaftar')
            ->assertSee($pasien1->nama)
            ->set('filterStatus', 'dibatalkan')
            ->assertSee('Budi Batal');

        // 3. Kasir Dashboard: filter status pembayaran & rentang tanggal
        Livewire::actingAs($kasir)
            ->test(KasirDashboard::class)
            ->set('filterStatus', 'lunas')
            ->assertSee($pasien2->nama)
            ->call('setPresetRentang', 'kustom')
            ->set('tanggalMulai', now('Asia/Jakarta')->subDays(3)->toDateString())
            ->set('tanggalSelesai', $today)
            ->set('filterStatus', 'belum_lunas')
            ->assertSee($pasien2->nama); // Dari kunjungan 2 seeder (status belum_lunas)
    }

    public function test_dokter_simpan_ttv_dan_lihat_riwayat_rekam_medis_lintas_kunjungan(): void
    {
        $dokterUser1 = User::where('email', 'dokter1@klinik.test')->firstOrFail();
        $dokter1 = $dokterUser1->dokter;
        $pasien1 = Pasien::where('no_rm', 'RM-2026-0001')->firstOrFail();
        $diag = KatalogDiagnosis::firstOrFail();
        $tind = KatalogTindakan::firstOrFail();

        $pendaftaranBaru = Pendaftaran::create([
            'pasien_id' => $pasien1->id,
            'dokter_id' => $dokter1->id,
            'tanggal_daftar' => now('Asia/Jakarta')->toDateString(),
            'nomor_antrean' => 1,
            'status' => 'terdaftar',
        ]);

        // FormPemeriksaan menampilkan riwayat kunjungan pasien dari seeder dan menyimpan TTV baru
        Livewire::actingAs($dokterUser1)
            ->test(FormPemeriksaan::class, ['pendaftaran' => $pendaftaranBaru])
            ->set('tabAktif', 'riwayat')
            ->assertSee('Nyeri ulu hati disertai demam ringan')
            ->assertSee('130/85 mmHg')
            ->set('tabAktif', 'form')
            ->set('tekananDarah', '120/80')
            ->set('suhuTubuh', '36.8')
            ->set('nadi', '82')
            ->set('beratBadan', '67.5')
            ->set('keluhan', 'Kontrol ulang lambung')
            ->set('hasil_pemeriksaan', 'Nyeri epigastrium berkurang signifikan')
            ->set('diagnosisList', [['diagnosis_id' => $diag->id]])
            ->set('tindakanList', [['tindakan_id' => $tind->id, 'jumlah' => 1]])
            ->set('berikanResep', false)
            ->call('simpanPemeriksaan')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('pemeriksaans', [
            'pendaftaran_id' => $pendaftaranBaru->id,
            'tekanan_darah' => '120/80',
            'suhu_tubuh' => 36.8,
            'nadi' => 82,
            'berat_badan' => 67.50,
        ]);

        // Halaman Riwayat Pemeriksaan Pasien dapat diakses dokter dan menampilkan semua kunjungan pasien
        $this->actingAs($dokterUser1)
            ->get(route('dokter.riwayat-pasien'))
            ->assertOk();

        Livewire::actingAs($dokterUser1)
            ->test(RiwayatPasien::class)
            ->call('pilihPasien', $pasien1->id)
            ->assertSee('Kontrol ulang lambung')
            ->assertSee('120/80 mmHg')
            ->assertSee('Nyeri ulu hati disertai demam ringan')
            ->assertSee('Revisi Diagnosis');

        // Halaman RevisiDiagnosis juga menampilkan TTV dan log aktivitas
        Livewire::actingAs($dokterUser1)
            ->test(RevisiDiagnosis::class, ['pendaftaran' => $pendaftaranBaru])
            ->assertSee('120/80 mmHg')
            ->assertSee('36.8')
            ->assertSee('82 bpm')
            ->assertSee('67.50 kg')
            ->assertSee('Simpan Pemeriksaan');
    }

    public function test_laporan_audit_menghitung_fee_dokter_sumber_pasien_keuangan_farmasi_dan_audit_log(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $dokter1 = Dokter::where('kode_dokter', 'DOK001')->firstOrFail(); // Fee 60%
        $dokter2 = Dokter::where('kode_dokter', 'DOK002')->firstOrFail(); // Fee 65%
        $startRange = now('Asia/Jakarta')->subDays(5)->toDateString();
        $endRange = now('Asia/Jakarta')->toDateString();

        // Hitungan berdasarkan data seeder:
        // Kunjungan 1 (DOK001, 60%): Daftar 25k + Periksa 50k + Tindakan 175k + Obat 30k = Total 280k.
        //   Jasa Medis DOK001 = 50k + 175k = 225k -> Fee DOK001 = 60% * 225k = 135.000
        // Kunjungan 2 (DOK002, 65%): Daftar 25k + Periksa 50k + Tindakan 75k + Obat 30k = Total 180k.
        //   Jasa Medis DOK002 = 50k + 75k = 125k -> Fee DOK002 = 65% * 125k = 81.250
        // Total Pendapatan Klinik = 280.000 + 180.000 = 460.000
        // Total Jasa Medis Dokter = 135.000 + 81.250 = 216.250
        // Total Pendapatan Bersih Klinik = 460.000 - 216.250 = 243.750

        $component = Livewire::actingAs($admin)
            ->test(LaporanAudit::class)
            ->call('setPresetRentang', 'kustom')
            ->set('tanggalMulai', $startRange)
            ->set('tanggalSelesai', $endRange)
            ->assertViewHas('totalPendapatanKlinik', 460000.0)
            ->assertViewHas('totalJasaMedisDokter', 216250.0)
            ->assertViewHas('totalPendapatanBersihKlinik', 243750.0)
            ->assertSee('Rp 135.000')
            ->assertSee('Rp 81.250')
            ->assertSee('Ahmad Fauzi')
            ->assertSee('Dewi Lestari');

        // Filter khusus Dokter 1
        $component->set('filterDokterId', (string) $dokter1->id)
            ->assertViewHas('totalPendapatanKlinik', 280000.0)
            ->assertViewHas('totalJasaMedisDokter', 135000.0)
            ->assertViewHas('totalPendapatanBersihKlinik', 145000.0);

        // Reset filter dokter lalu cek Tab 2 (Keuangan & Klaim Asuransi)
        $component->set('filterDokterId', '')
            ->set('tabAktif', 'keuangan')
            ->assertSee('BPJS Kesehatan')
            ->assertSee('Rp 300.000') // Total disetujui BPJS (200k + 100k)
            ->assertSee('Rp 80.000'); // Piutang Belum Lunas Dewi Lestari

        // Cek Tab 3 (Farmasi & Mutasi Stok)
        $component->set('tabAktif', 'farmasi')
            ->assertSee('Paracetamol 500mg Tablet')
            ->assertSee('Cetirizine 10mg Tablet')
            ->assertSee('Penebusan resep');

        // Cek Tab 4 (Audit Log dengan filter modul)
        $component->set('tabAktif', 'audit')
            ->set('modul', 'Pemeriksaan')
            ->assertSee('Revisi Diagnosis')
            ->assertDontSee('Inisialisasi Stok Farmasi');
    }
}
