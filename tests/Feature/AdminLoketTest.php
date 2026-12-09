<?php

namespace Tests\Feature;

use App\Livewire\Admin\Dashboard as AdminDashboard;
use App\Livewire\Admin\KehadiranDokter as AdminKehadiranDokter;
use App\Livewire\Admin\PendaftaranPasien as AdminPendaftaranPasien;
use App\Models\Dokter;
use App\Models\JadwalPraktek;
use App\Models\KehadiranDokter;
use App\Models\Pasien;
use App\Models\PemindahanDokter;
use App\Models\Pendaftaran;
use App\Models\PerusahaanAsuransi;
use App\Models\User;
use Carbon\Carbon;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

class AdminLoketTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    /**
     * Test 1: Redirect login sesuai peran (role) dan proteksi akses antar-role.
     */
    public function test_redirect_login_based_on_role_and_role_protection(): void
    {
        // 1.1 Login Admin -> /admin/dashboard
        $responseAdmin = $this->post('/login', [
            'email' => 'admin@klinik.test',
            'password' => 'password',
        ]);
        $responseAdmin->assertRedirect(route('admin.dashboard'));

        // 1.2 Login Dokter -> /dokter/dashboard
        $this->post('/logout');
        $responseDokter = $this->post('/login', [
            'email' => 'dokter1@klinik.test',
            'password' => 'password',
        ]);
        $responseDokter->assertRedirect(route('dokter.dashboard'));

        // 1.3 Login Kasir -> /kasir/dashboard
        $this->post('/logout');
        $responseKasir = $this->post('/login', [
            'email' => 'kasir@klinik.test',
            'password' => 'password',
        ]);
        $responseKasir->assertRedirect(route('kasir.dashboard'));

        // 1.4 Proteksi Akses Antar-Role
        $admin = User::where('role', 'admin')->first();
        $dokter = User::where('role', 'dokter')->first();
        $kasir = User::where('role', 'kasir')->first();

        // Dokter tidak boleh akses modul admin (403)
        $this->actingAs($dokter)->get(route('admin.dashboard'))->assertStatus(403);
        $this->actingAs($dokter)->get(route('admin.pendaftaran'))->assertStatus(403);

        // Kasir tidak boleh akses modul admin (403)
        $this->actingAs($kasir)->get(route('admin.dashboard'))->assertStatus(403);

        // Admin tidak boleh akses modul dokter atau kasir (403)
        $this->actingAs($admin)->get(route('dokter.dashboard'))->assertStatus(403);
        $this->actingAs($admin)->get(route('kasir.dashboard'))->assertStatus(403);

        // Guest diarahkan ke login
        $this->post('/logout');
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    }

    /**
     * Test 2: Pendaftaran Pasien Lama dan Pasien Baru dengan penomoran antrean berurutan.
     */
    public function test_pendaftaran_pasien_lama_dan_pasien_baru_dengan_antrean(): void
    {
        $admin = User::where('role', 'admin')->first();
        $dokter1 = Dokter::first();
        $pasienLama = Pasien::where('no_rm', 'RM-2026-0001')->first();

        // Cari tanggal hari Senin terdekat (karena Dokter 1 berjadwal di hari Senin)
        $tanggalSenin = Carbon::now()->next(Carbon::MONDAY)->toDateString();

        // 2.1 Pendaftaran Pasien Lama
        Livewire::actingAs($admin)
            ->test(AdminPendaftaranPasien::class)
            ->set('search', $pasienLama->nomor_identitas)
            ->assertSet('isPasienLama', true)
            ->assertSet('selectedPasienId', $pasienLama->id)
            ->set('tanggal_daftar', $tanggalSenin)
            ->set('dokter_id', $dokter1->id)
            ->call('simpanPendaftaran')
            ->assertHasNoErrors();

        $pendaftaranCheck1 = Pendaftaran::where('pasien_id', $pasienLama->id)
            ->where('dokter_id', $dokter1->id)
            ->where('nomor_antrean', 1)
            ->where('status', 'terdaftar')
            ->first();
        $this->assertNotNull($pendaftaranCheck1);
        $this->assertEquals($tanggalSenin, $pendaftaranCheck1->tanggal_daftar->format('Y-m-d'));

        // 2.2 Pendaftaran Pasien Baru ke dokter dan tanggal yang sama (Antrean harus menjadi #2)
        $asuransiBpjs = PerusahaanAsuransi::where('kode_asuransi', 'BPJS-001')->first();
        $asuransiMandiri = PerusahaanAsuransi::where('kode_asuransi', 'INH-002')->first();

        Livewire::actingAs($admin)
            ->test(AdminPendaftaranPasien::class)
            ->set('search', '3201999900000001')
            ->assertSet('isPasienLama', false)
            ->set('nomor_identitas', '3201999900000001')
            ->set('nama', 'Bambang Sudarsono')
            ->set('tanggal_lahir', '1988-10-10')
            ->set('no_telepon', '081299998888')
            ->set('alamat', 'Jl. Kenanga No. 12, Jakarta')
            // Tambah 2 asuransi sekaligus (Kondisi Khusus 3)
            ->set('asuransi_1_id', $asuransiBpjs->id)
            ->set('nomor_polis_1', 'BPJS-999888777')
            ->set('asuransi_2_id', $asuransiMandiri->id)
            ->set('nomor_polis_2', 'INH-555444333')
            ->set('tanggal_daftar', $tanggalSenin)
            ->set('dokter_id', $dokter1->id)
            ->call('simpanPendaftaran')
            ->assertHasNoErrors();

        // Verifikasi pasien baru dibuat dengan format RM-YYYY-XXXX
        $pasienBaru = Pasien::where('nomor_identitas', '3201999900000001')->first();
        $this->assertNotNull($pasienBaru);
        $this->assertStringStartsWith('RM-'.date('Y').'-', $pasienBaru->no_rm);
        $this->assertCount(2, $pasienBaru->asuransiPasiens);

        // Verifikasi nomor antrean berurutan #2
        $pendaftaranCheck2 = Pendaftaran::where('pasien_id', $pasienBaru->id)
            ->where('dokter_id', $dokter1->id)
            ->where('nomor_antrean', 2)
            ->where('status', 'terdaftar')
            ->first();
        $this->assertNotNull($pendaftaranCheck2);
        $this->assertEquals($tanggalSenin, $pendaftaranCheck2->tanggal_daftar->format('Y-m-d'));
    }

    /**
     * Test 3: Pembatalan pendaftaran oleh admin loket (Kondisi Khusus 5).
     */
    public function test_pembatalan_pendaftaran_oleh_admin(): void
    {
        $admin = User::where('role', 'admin')->first();
        $dokter = Dokter::first();
        $pasien = Pasien::first();
        $tanggal = Carbon::today()->toDateString();

        $pendaftaran = Pendaftaran::create([
            'pasien_id' => $pasien->id,
            'dokter_id' => $dokter->id,
            'tanggal_daftar' => $tanggal,
            'nomor_antrean' => 1,
            'status' => 'terdaftar',
        ]);

        Livewire::actingAs($admin)
            ->test(AdminDashboard::class)
            ->set('tanggal', $tanggal)
            ->call('batalkanPendaftaran', $pendaftaran->id);

        $this->assertDatabaseHas('pendaftarans', [
            'id' => $pendaftaran->id,
            'status' => 'dibatalkan',
        ]);
    }

    /**
     * Test 4: Dokter tidak hadir & pemindahan pasien ke dokter pengganti (Kondisi Khusus 1).
     */
    public function test_dokter_tidak_hadir_dan_pemindahan_pasien_ke_dokter_pengganti(): void
    {
        $admin = User::where('role', 'admin')->first();
        $dokter1 = Dokter::first(); // Asal
        $dokter2 = Dokter::skip(1)->first(); // Pengganti (Sama-sama punya jadwal Senin)
        $pasien1 = Pasien::first();
        $pasien2 = Pasien::skip(1)->first();

        $tanggalSenin = Carbon::now()->next(Carbon::MONDAY)->toDateString();

        // 2 Pasien mendaftar ke Dokter 1 pada hari Senin
        $pendaftaran1 = Pendaftaran::create([
            'pasien_id' => $pasien1->id,
            'dokter_id' => $dokter1->id,
            'tanggal_daftar' => $tanggalSenin,
            'nomor_antrean' => 1,
            'status' => 'terdaftar',
        ]);

        $pendaftaran2 = Pendaftaran::create([
            'pasien_id' => $pasien2->id,
            'dokter_id' => $dokter1->id,
            'tanggal_daftar' => $tanggalSenin,
            'nomor_antrean' => 2,
            'status' => 'terdaftar',
        ]);

        // Admin menandai Dokter 1 tidak hadir di hari tersebut
        Livewire::actingAs($admin)
            ->test(AdminKehadiranDokter::class)
            ->set('tanggal', $tanggalSenin)
            // Coba ubah dokter 1 menjadi tidak hadir
            ->call('ubahStatusKehadiran', $dokter1->id, 'tidak_hadir')
            // Sistem mendeteksi ada 2 pasien terdampak dan memunculkan modal
            ->assertSet('showModalPemindahan', true)
            ->assertSet('jumlahPasienTerdampak', 2)
            ->assertSet('selectedDokterId', $dokter1->id)
            // Pilih dokter 2 sebagai pengganti
            ->set('dokterPenggantiId', $dokter2->id)
            ->set('alasanPemindahan', 'Dokter 1 sakit mendadak')
            ->call('eksekusiPemindahan')
            ->assertSet('showModalPemindahan', false);

        // Verifikasi Dokter 1 tercatat tidak hadir
        $kehadiranCheck = KehadiranDokter::where('dokter_id', $dokter1->id)
            ->where('status', 'tidak_hadir')
            ->first();
        $this->assertNotNull($kehadiranCheck);
        $this->assertEquals($tanggalSenin, $kehadiranCheck->tanggal->format('Y-m-d'));

        // Verifikasi pendaftaran pasien dialihkan ke Dokter 2
        $this->assertDatabaseHas('pendaftarans', [
            'id' => $pendaftaran1->id,
            'dokter_id' => $dokter2->id,
        ]);
        $this->assertDatabaseHas('pendaftarans', [
            'id' => $pendaftaran2->id,
            'dokter_id' => $dokter2->id,
        ]);

        // Verifikasi tabel pemindahan_dokters mencatat 2 log pemindahan
        $this->assertDatabaseHas('pemindahan_dokters', [
            'pendaftaran_id' => $pendaftaran1->id,
            'dokter_asal_id' => $dokter1->id,
            'dokter_tujuan_id' => $dokter2->id,
            'alasan' => 'Dokter 1 sakit mendadak',
            'petugas_id' => $admin->id,
        ]);

        $this->assertDatabaseHas('pemindahan_dokters', [
            'pendaftaran_id' => $pendaftaran2->id,
            'dokter_asal_id' => $dokter1->id,
            'dokter_tujuan_id' => $dokter2->id,
            'alasan' => 'Dokter 1 sakit mendadak',
            'petugas_id' => $admin->id,
        ]);

        $this->assertEquals(2, PemindahanDokter::count());
    }

    /**
     * Test 5: Tambah Dokter & Jadwal Praktik baru di KehadiranDokter beserta pembuatan akun login otomatis.
     */
    public function test_admin_dapat_menambah_dokter_dan_jadwal_praktik_baru(): void
    {
        $admin = User::where('role', 'admin')->first();
        $tanggalSenin = Carbon::now()->next(Carbon::MONDAY)->toDateString();

        Livewire::actingAs($admin)
            ->test(AdminKehadiranDokter::class)
            ->set('tanggal', $tanggalSenin)
            ->call('bukaModalTambahDokter')
            ->assertSet('showModalDokter', true)
            ->set('namaDokter', 'dr. Andi Wijaya, Sp.THT')
            ->set('spesialis', 'Spesialis THT')
            ->set('emailDokter', 'dokter3@klinik.test')
            ->set('kodeDokter', '')
            ->set('hariPraktik', ['Senin', 'Rabu', 'Jumat'])
            ->set('jamMulai', '09:00')
            ->set('jamSelesai', '13:00')
            ->call('simpanDokter')
            ->assertHasNoErrors()
            ->assertSet('showModalDokter', false)
            ->assertSee('dr. Andi Wijaya, Sp.THT');

        $userBaru = User::where('email', 'dokter3@klinik.test')->first();
        $this->assertNotNull($userBaru);
        $this->assertEquals('dokter', $userBaru->role);
        $this->assertEquals('dr. Andi Wijaya, Sp.THT', $userBaru->name);
        $this->assertTrue(Hash::check('password', $userBaru->password));

        $dokterBaru = Dokter::where('user_id', $userBaru->id)->first();
        $this->assertNotNull($dokterBaru);
        $this->assertEquals('DOK003', $dokterBaru->kode_dokter);
        $this->assertEquals('Spesialis THT', $dokterBaru->spesialis);

        $this->assertEquals(3, JadwalPraktek::where('dokter_id', $dokterBaru->id)->count());
        $this->assertDatabaseHas('jadwal_prakteks', [
            'dokter_id' => $dokterBaru->id,
            'hari' => 'Senin',
            'jam_mulai' => '09:00:00',
            'jam_selesai' => '13:00:00',
        ]);

        // Pastikan akun dokter baru langsung dapat digunakan untuk login
        $this->post('/logout');
        $loginResponse = $this->post('/login', [
            'email' => 'dokter3@klinik.test',
            'password' => 'password',
        ]);
        $loginResponse->assertRedirect(route('dokter.dashboard'));
    }

    /**
     * Test 6: Edit dokter & jadwal praktik serta proteksi hapus saat memiliki antrean aktif.
     */
    public function test_admin_dapat_edit_dan_hapus_dokter_dengan_proteksi_antrean_aktif(): void
    {
        $admin = User::where('role', 'admin')->first();
        $pasien = Pasien::first();

        $userDokter = User::create([
            'name' => 'dr. Rina Kusuma, Sp.M',
            'email' => 'rina@klinik.test',
            'password' => Hash::make('password'),
            'role' => 'dokter',
        ]);

        $dokter = Dokter::create([
            'user_id' => $userDokter->id,
            'kode_dokter' => 'DOK009',
            'nama' => 'dr. Rina Kusuma, Sp.M',
            'spesialis' => 'Spesialis Mata',
            'no_telepon' => '081233344455',
        ]);

        JadwalPraktek::create([
            'dokter_id' => $dokter->id,
            'hari' => 'Senin',
            'jam_mulai' => '08:00:00',
            'jam_selesai' => '12:00:00',
        ]);

        // 1. Edit profil dan jadwal dokter
        Livewire::actingAs($admin)
            ->test(AdminKehadiranDokter::class)
            ->call('bukaModalEditDokter', $dokter->id)
            ->assertSet('showModalDokter', true)
            ->set('namaDokter', 'dr. Rina Kusuma, Sp.M(K)')
            ->set('hariPraktik', ['Selasa', 'Kamis'])
            ->set('jamMulai', '10:00')
            ->set('jamSelesai', '14:00')
            ->call('simpanDokter')
            ->assertHasNoErrors()
            ->assertSet('showModalDokter', false);

        $this->assertDatabaseHas('dokters', [
            'id' => $dokter->id,
            'nama' => 'dr. Rina Kusuma, Sp.M(K)',
        ]);
        $this->assertDatabaseHas('users', [
            'id' => $userDokter->id,
            'name' => 'dr. Rina Kusuma, Sp.M(K)',
        ]);
        $this->assertEquals(['Kamis', 'Selasa'], JadwalPraktek::where('dokter_id', $dokter->id)->orderBy('hari')->pluck('hari')->all());

        // 2. Cegah penghapusan jika dokter masih memiliki antrean aktif
        $pendaftaranAktif = Pendaftaran::create([
            'pasien_id' => $pasien->id,
            'dokter_id' => $dokter->id,
            'tanggal_daftar' => Carbon::today()->toDateString(),
            'nomor_antrean' => 1,
            'status' => 'terdaftar',
        ]);

        Livewire::actingAs($admin)
            ->test(AdminKehadiranDokter::class)
            ->call('hapusDokter', $dokter->id)
            ->assertSee('tidak dapat dihapus');

        $this->assertDatabaseHas('dokters', ['id' => $dokter->id]);
        $this->assertDatabaseHas('users', ['id' => $userDokter->id]);

        // 3. Jika antrean dibatalkan/dihapus dan tidak ada riwayat pemeriksaan, dokter dapat dihapus bersih
        $pendaftaranAktif->delete();

        Livewire::actingAs($admin)
            ->test(AdminKehadiranDokter::class)
            ->call('hapusDokter', $dokter->id);

        $this->assertDatabaseMissing('dokters', ['id' => $dokter->id]);
        $this->assertDatabaseMissing('users', ['id' => $userDokter->id]);
        $this->assertDatabaseMissing('jadwal_prakteks', ['dokter_id' => $dokter->id]);
    }

    /**
     * Test 7: Penomoran antrean bersifat monotonik per hari & dokter meskipun antrean sebelumnya selesai atau dibatalkan.
     */
    public function test_nomor_antrean_berlanjut_ke_nomor_dua_ketika_antrean_pertama_selesai_atau_dibatalkan(): void
    {
        $admin = User::where('role', 'admin')->first();
        $dokter1 = Dokter::first();
        $dokter2 = Dokter::skip(1)->first();
        $pasien1 = Pasien::first();
        $pasien2 = Pasien::skip(1)->first();
        $tanggalSenin = Carbon::now('Asia/Jakarta')->next(Carbon::MONDAY)->toDateString();

        // Kasus A: Antrean #1 di Dokter 1 sudah berstatus 'selesai'
        Pendaftaran::create([
            'pasien_id' => $pasien1->id,
            'dokter_id' => $dokter1->id,
            'tanggal_daftar' => $tanggalSenin,
            'nomor_antrean' => 1,
            'status' => 'selesai',
        ]);

        Livewire::actingAs($admin)
            ->test(AdminPendaftaranPasien::class)
            ->set('search', $pasien2->nomor_identitas)
            ->set('tanggal_daftar', $tanggalSenin)
            ->set('dokter_id', $dokter1->id)
            ->call('simpanPendaftaran')
            ->assertHasNoErrors()
            ->assertSet('tiketAntrean.nomor_antrean', 2);

        $pendaftaranDokter1 = Pendaftaran::where('pasien_id', $pasien2->id)
            ->where('dokter_id', $dokter1->id)
            ->whereDate('tanggal_daftar', $tanggalSenin)
            ->first();

        $this->assertNotNull($pendaftaranDokter1);
        $this->assertSame(2, $pendaftaranDokter1->nomor_antrean);
        $this->assertSame('terdaftar', $pendaftaranDokter1->status);

        // Kasus B: Antrean #1 di Dokter 2 berstatus 'dibatalkan'
        Pendaftaran::create([
            'pasien_id' => $pasien1->id,
            'dokter_id' => $dokter2->id,
            'tanggal_daftar' => $tanggalSenin,
            'nomor_antrean' => 1,
            'status' => 'dibatalkan',
        ]);

        Livewire::actingAs($admin)
            ->test(AdminPendaftaranPasien::class)
            ->set('search', $pasien2->nomor_identitas)
            ->set('tanggal_daftar', $tanggalSenin)
            ->set('dokter_id', $dokter2->id)
            ->call('simpanPendaftaran')
            ->assertHasNoErrors()
            ->assertSet('tiketAntrean.nomor_antrean', 2);

        $pendaftaranDokter2 = Pendaftaran::where('pasien_id', $pasien2->id)
            ->where('dokter_id', $dokter2->id)
            ->whereDate('tanggal_daftar', $tanggalSenin)
            ->first();

        $this->assertNotNull($pendaftaranDokter2);
        $this->assertSame(2, $pendaftaranDokter2->nomor_antrean);
        $this->assertSame('terdaftar', $pendaftaranDokter2->status);
    }
}
