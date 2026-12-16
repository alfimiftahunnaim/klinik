<?php

namespace Tests\Feature;

use App\Livewire\Admin\KehadiranDokter as AdminKehadiranDokter;
use App\Livewire\Admin\MasterObat as AdminMasterObat;
use App\Livewire\Admin\MasterPasien as AdminMasterPasien;
use App\Livewire\Admin\MasterTindakan as AdminMasterTindakan;
use App\Livewire\Kasir\ProsesPembayaran;
use App\Models\ActivityLog;
use App\Models\DetailResep;
use App\Models\Dokter;
use App\Models\KatalogTindakan;
use App\Models\Obat;
use App\Models\Pasien;
use App\Models\Pemeriksaan;
use App\Models\Pendaftaran;
use App\Models\PerusahaanAsuransi;
use App\Models\Resep;
use App\Models\StokObatLog;
use App\Models\User;
use Carbon\Carbon;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class MasterDataAuditTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_admin_can_access_master_data_and_laporan_routes_while_other_roles_are_forbidden(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $dokter = User::where('role', 'dokter')->firstOrFail();
        $kasir = User::where('role', 'kasir')->firstOrFail();

        foreach (['admin.master-pasien', 'admin.master-obat', 'admin.master-tindakan', 'admin.laporan'] as $routeName) {
            $this->actingAs($admin)->get(route($routeName))->assertOk();
            $this->actingAs($dokter)->get(route($routeName))->assertForbidden();
            $this->actingAs($kasir)->get(route($routeName))->assertForbidden();
        }
    }

    public function test_master_pasien_crud_polis_asuransi_and_audit_log(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $asuransiBpjs = PerusahaanAsuransi::where('kode_asuransi', 'BPJS-001')->firstOrFail();

        Livewire::actingAs($admin)
            ->test(AdminMasterPasien::class)
            ->call('bukaModalTambah')
            ->set('nomor_identitas', '3201010101990009')
            ->set('nama', 'Siti Aminah')
            ->set('tanggal_lahir', '1999-01-01')
            ->set('no_telepon', '081211112222')
            ->set('alamat', 'Jl. Melati No. 5, Jakarta')
            ->call('simpanPasien')
            ->assertHasNoErrors()
            ->assertSet('showModalPasien', false);

        $pasien = Pasien::where('nomor_identitas', '3201010101990009')->first();
        $this->assertNotNull($pasien);

        Livewire::actingAs($admin)
            ->test(AdminMasterPasien::class)
            ->call('bukaModalAsuransi', $pasien->id)
            ->set('perusahaan_asuransi_id', $asuransiBpjs->id)
            ->set('nomor_polis', 'BPJS-NEW-009')
            ->set('prioritas', '1')
            ->call('tambahPolis')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('asuransi_pasiens', [
            'pasien_id' => $pasien->id,
            'perusahaan_asuransi_id' => $asuransiBpjs->id,
            'nomor_polis' => 'BPJS-NEW-009',
            'prioritas' => '1',
        ]);

        $this->assertTrue(
            ActivityLog::where('modul', 'Master Data')->where('aksi', 'Tambah Pasien')->exists()
        );
        $this->assertTrue(
            ActivityLog::where('modul', 'Master Data')->where('aksi', 'Tambah Polis Asuransi')->exists()
        );
    }

    public function test_master_obat_restok_dan_penebusan_resep_mencatat_stok_obat_logs(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $kasir = User::where('role', 'kasir')->firstOrFail();

        Livewire::actingAs($admin)
            ->test(AdminMasterObat::class)
            ->call('bukaModalTambah')
            ->set('kode_obat', 'OBT99')
            ->set('nama_obat', 'Vitamin C 500mg')
            ->set('satuan', 'Botol')
            ->set('harga', '25000')
            ->set('stok', '20')
            ->set('stok_minimum', '5')
            ->call('simpanObat')
            ->assertHasNoErrors();

        $obat = Obat::where('kode_obat', 'OBT99')->firstOrFail();
        $this->assertSame(20, $obat->stok);
        $this->assertSame(5, $obat->stok_minimum);

        Livewire::actingAs($admin)
            ->test(AdminMasterObat::class)
            ->call('bukaModalRestok', $obat->id)
            ->set('jumlahRestok', '15')
            ->set('keteranganRestok', 'Restok supplier farmasi')
            ->call('simpanRestok')
            ->assertHasNoErrors();

        $obat->refresh();
        $this->assertSame(35, $obat->stok);

        $this->assertDatabaseHas('stok_obat_logs', [
            'obat_id' => $obat->id,
            'tipe' => 'masuk',
            'jumlah' => 15,
            'stok_sebelum' => 20,
            'stok_sesudah' => 35,
        ]);

        // Simulasikan penebusan resep di kasir -> catat stok keluar
        $dokter = Dokter::firstOrFail();
        $pasien = Pasien::firstOrFail();

        $pendaftaran = Pendaftaran::create([
            'pasien_id' => $pasien->id,
            'dokter_id' => $dokter->id,
            'tanggal_daftar' => now('Asia/Jakarta')->toDateString(),
            'nomor_antrean' => 1,
            'status' => 'selesai',
        ]);

        $pemeriksaan = Pemeriksaan::create([
            'pendaftaran_id' => $pendaftaran->id,
            'dokter_id' => $dokter->id,
            'waktu_pemeriksaan' => now('Asia/Jakarta'),
            'keluhan' => 'Lemas',
            'hasil_pemeriksaan' => 'Tekanan darah normal',
        ]);

        $resep = Resep::create([
            'pemeriksaan_id' => $pemeriksaan->id,
            'tanggal_resep' => now('Asia/Jakarta')->toDateString(),
            'status' => 'dibuat',
        ]);

        DetailResep::create([
            'resep_id' => $resep->id,
            'obat_id' => $obat->id,
            'jumlah' => 5,
            'aturan_pakai' => '1x1 hari',
            'tersedia_saat_resep' => true,
        ]);

        Livewire::actingAs($kasir)
            ->test(ProsesPembayaran::class, ['pendaftaran' => $pendaftaran])
            ->call('tebusResep', $resep->id);

        $obat->refresh();
        $this->assertSame(30, $obat->stok);

        $this->assertDatabaseHas('stok_obat_logs', [
            'obat_id' => $obat->id,
            'tipe' => 'keluar',
            'jumlah' => 5,
            'stok_sebelum' => 35,
            'stok_sesudah' => 30,
        ]);

        $this->assertSame(
            1,
            StokObatLog::where('obat_id', $obat->id)->where('tipe', 'keluar')->count()
        );
    }

    public function test_master_tindakan_crud_dan_tarif_dasar_klinik(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();

        Livewire::actingAs($admin)
            ->test(AdminMasterTindakan::class)
            ->set('biayaPendaftaran', '30000')
            ->set('biayaPemeriksaan', '60000')
            ->call('simpanTarifDasar')
            ->assertHasNoErrors()
            ->call('bukaModalTambah')
            ->set('kode_tindakan', 'TND99')
            ->set('nama_tindakan', 'Cek Gula Darah Sewaktu')
            ->set('tarif', '35000')
            ->set('aktif', true)
            ->call('simpanTindakan')
            ->assertHasNoErrors();

        $tindakan = KatalogTindakan::where('kode_tindakan', 'TND99')->firstOrFail();
        $this->assertTrue($tindakan->aktif);

        Livewire::actingAs($admin)
            ->test(AdminMasterTindakan::class)
            ->call('toggleAktif', $tindakan->id);

        $tindakan->refresh();
        $this->assertFalse($tindakan->aktif);

        $this->assertDatabaseHas('pengaturan_kliniks', [
            'kunci' => 'biaya_pendaftaran',
            'nilai' => '30000',
        ]);
    }

    public function test_kehadiran_dokter_menampilkan_badge_jumlah_antrean_aktif_hari_ini(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $dokter = Dokter::firstOrFail();
        $pasien = Pasien::firstOrFail();
        $tanggalSenin = Carbon::now('Asia/Jakarta')->next(Carbon::MONDAY)->toDateString();

        Pendaftaran::create([
            'pasien_id' => $pasien->id,
            'dokter_id' => $dokter->id,
            'tanggal_daftar' => now('Asia/Jakarta')->toDateString(),
            'nomor_antrean' => 1,
            'status' => 'terdaftar',
        ]);

        Livewire::actingAs($admin)
            ->test(AdminKehadiranDokter::class)
            ->set('tanggal', $tanggalSenin)
            ->assertSee('Antrean Aktif Hari Ini:')
            ->assertSee('1 Pasien');
    }
}
