<?php

namespace Database\Seeders;

use App\Models\AsuransiPasien;
use App\Models\DetailResep;
use App\Models\DiagnosisPemeriksaan;
use App\Models\Dokter;
use App\Models\JadwalPraktek;
use App\Models\KatalogDiagnosis;
use App\Models\KatalogTindakan;
use App\Models\Klaim;
use App\Models\KomponenBiaya;
use App\Models\Obat;
use App\Models\Pasien;
use App\Models\Pembayaran;
use App\Models\Pemeriksaan;
use App\Models\Pendaftaran;
use App\Models\PengaturanKlinik;
use App\Models\PerusahaanAsuransi;
use App\Models\Resep;
use App\Models\RevisiTagihan;
use App\Models\StokObatLog;
use App\Models\TindakanPemeriksaan;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Akun Login (4 akun)
        $admin = User::create([
            'name' => 'Administrator Klinik',
            'email' => 'admin@klinik.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $dokterUser1 = User::create([
            'name' => 'dr. Budi Santoso, Sp.PD',
            'email' => 'dokter1@klinik.test',
            'password' => Hash::make('password'),
            'role' => 'dokter',
        ]);

        $dokterUser2 = User::create([
            'name' => 'dr. Siti Rahma, Sp.A',
            'email' => 'dokter2@klinik.test',
            'password' => Hash::make('password'),
            'role' => 'dokter',
        ]);

        $kasir = User::create([
            'name' => 'Kasir Siti',
            'email' => 'kasir@klinik.test',
            'password' => Hash::make('password'),
            'role' => 'kasir',
        ]);

        // 2. Data Dokter & Jadwal Praktek (terhubung ke akun dokter1 dan dokter2)
        $hariKerja = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

        $dokter1 = Dokter::create([
            'user_id' => $dokterUser1->id,
            'kode_dokter' => 'DOK001',
            'nama' => 'dr. Budi Santoso, Sp.PD',
            'spesialis' => 'Spesialis Penyakit Dalam',
            'no_telepon' => '081234567801',
            'persentase_fee_dokter' => 60.00,
        ]);

        foreach ($hariKerja as $hari) {
            JadwalPraktek::create([
                'dokter_id' => $dokter1->id,
                'hari' => $hari,
                'jam_mulai' => '08:00:00',
                'jam_selesai' => '12:00:00',
            ]);
        }

        $dokter2 = Dokter::create([
            'user_id' => $dokterUser2->id,
            'kode_dokter' => 'DOK002',
            'nama' => 'dr. Siti Rahma, Sp.A',
            'spesialis' => 'Spesialis Anak',
            'no_telepon' => '081234567802',
            'persentase_fee_dokter' => 65.00,
        ]);

        foreach ($hariKerja as $hari) {
            JadwalPraktek::create([
                'dokter_id' => $dokter2->id,
                'hari' => $hari,
                'jam_mulai' => '13:00:00',
                'jam_selesai' => '17:00:00',
            ]);
        }

        // 3. Perusahaan Asuransi (2 perusahaan)
        $asuransiBpjs = PerusahaanAsuransi::create([
            'kode_asuransi' => 'BPJS-001',
            'nama' => 'BPJS Kesehatan',
        ]);

        $asuransiMandiri = PerusahaanAsuransi::create([
            'kode_asuransi' => 'INH-002',
            'nama' => 'Mandiri Inhealth',
        ]);

        // 4. Data Pasien (2 pasien)
        $pasien1 = Pasien::create([
            'no_rm' => 'RM-2026-0001',
            'nomor_identitas' => '3201011505900001',
            'nama' => 'Ahmad Fauzi',
            'tanggal_lahir' => '1990-05-15',
            'alamat' => 'Jl. Merdeka No. 10, Jakarta Pusat',
            'no_telepon' => '081298765431',
        ]);

        AsuransiPasien::create([
            'pasien_id' => $pasien1->id,
            'perusahaan_asuransi_id' => $asuransiBpjs->id,
            'nomor_polis' => '000192837465',
            'prioritas' => '1',
        ]);

        AsuransiPasien::create([
            'pasien_id' => $pasien1->id,
            'perusahaan_asuransi_id' => $asuransiMandiri->id,
            'nomor_polis' => 'INH-88776655',
            'prioritas' => '2',
        ]);

        $pasien2 = Pasien::create([
            'no_rm' => 'RM-2026-0002',
            'nomor_identitas' => '3201012008950002',
            'nama' => 'Dewi Lestari',
            'tanggal_lahir' => '1995-08-20',
            'alamat' => 'Jl. Sudirman Kav. 25, Jakarta Selatan',
            'no_telepon' => '081298765432',
        ]);

        AsuransiPasien::create([
            'pasien_id' => $pasien2->id,
            'perusahaan_asuransi_id' => $asuransiBpjs->id,
            'nomor_polis' => '000283746519',
            'prioritas' => '1',
        ]);

        // 5. Katalog Diagnosis ICD-10 (3 diagnosis)
        $diagIspa = KatalogDiagnosis::create([
            'kode_icd' => 'J06.9',
            'nama_diagnosis' => 'Acute upper respiratory infection, unspecified (ISPA)',
        ]);

        $diagGastritis = KatalogDiagnosis::create([
            'kode_icd' => 'K29.7',
            'nama_diagnosis' => 'Gastritis, unspecified',
        ]);

        $diagHipertensi = KatalogDiagnosis::create([
            'kode_icd' => 'I10',
            'nama_diagnosis' => 'Essential (primary) hypertension',
        ]);

        // 6. Katalog Tindakan & Tarif (3 tindakan)
        $tindKonsul = KatalogTindakan::create([
            'kode_tindakan' => 'TND01',
            'nama_tindakan' => 'Pemeriksaan Dokter & Konsultasi Medis',
            'tarif' => 50000.00,
            'aktif' => true,
        ]);

        $tindEkg = KatalogTindakan::create([
            'kode_tindakan' => 'TND02',
            'nama_tindakan' => 'Elektrokardiogram (EKG 12-Lead)',
            'tarif' => 125000.00,
            'aktif' => true,
        ]);

        $tindNebul = KatalogTindakan::create([
            'kode_tindakan' => 'TND03',
            'nama_tindakan' => 'Nebulisasi Terapi Inhalasi Pernapasan',
            'tarif' => 75000.00,
            'aktif' => true,
        ]);

        // 7. Data Obat (3 obat: 2 stok tersedia, 1 stok habis/0 untuk pengujian skenario obat habis) + Log Stok Awal
        $obat1 = Obat::create([
            'kode_obat' => 'OBT01',
            'nama_obat' => 'Paracetamol 500mg Tablet',
            'satuan' => 'Strip',
            'harga' => 10000.00,
            'stok' => 50,
            'stok_minimum' => 15,
        ]);

        $obat2 = Obat::create([
            'kode_obat' => 'OBT02',
            'nama_obat' => 'Amoxicillin 500mg Kaplet',
            'satuan' => 'Strip',
            'harga' => 15000.00,
            'stok' => 50,
            'stok_minimum' => 10,
        ]);

        $obat3 = Obat::create([
            'kode_obat' => 'OBT03',
            'nama_obat' => 'Cetirizine 10mg Tablet',
            'satuan' => 'Strip',
            'harga' => 12000.00,
            'stok' => 0,
            'stok_minimum' => 10,
        ]);

        StokObatLog::create([
            'obat_id' => $obat1->id,
            'user_id' => $admin->id,
            'tipe' => 'masuk',
            'jumlah' => 50,
            'stok_sebelum' => 0,
            'stok_sesudah' => 50,
            'keterangan' => 'Stok awal pengadaan farmasi klinik',
        ]);

        StokObatLog::create([
            'obat_id' => $obat2->id,
            'user_id' => $admin->id,
            'tipe' => 'masuk',
            'jumlah' => 50,
            'stok_sebelum' => 0,
            'stok_sesudah' => 50,
            'keterangan' => 'Stok awal pengadaan farmasi klinik',
        ]);

        // 8. Pengaturan Tarif Dasar Layanan Klinik
        PengaturanKlinik::create([
            'kunci' => 'biaya_pendaftaran',
            'nilai' => '25000',
            'keterangan' => 'Tarif Biaya Pendaftaran Loket',
        ]);

        PengaturanKlinik::create([
            'kunci' => 'biaya_pemeriksaan',
            'nilai' => '50000',
            'keterangan' => 'Tarif Biaya Pemeriksaan & Konsultasi Dokter Dasar',
        ]);

        // 9. Log Aktivitas Awal Sistem
        AuditLogger::log(
            'Master Data',
            'Inisialisasi Master Dokter',
            "Menyiapkan profil {$dokter1->nama} (Fee 60%) dan {$dokter2->nama} (Fee 65%).",
            Dokter::class,
            $dokter1->id,
            $admin->id,
            'admin'
        );

        AuditLogger::log(
            'Master Data',
            'Inisialisasi Stok Farmasi',
            "Mencatat stok awal {$obat1->nama_obat} (50 {$obat1->satuan}), {$obat2->nama_obat} (50 {$obat2->satuan}), dan {$obat3->nama_obat} (0 {$obat3->satuan}).",
            Obat::class,
            $obat1->id,
            $admin->id,
            'admin'
        );

        // 10. Riwayat Kunjungan Selesai Lengkap (TTV, Diagnosis + Revisi, Tindakan, Resep Ditebus, Klaim, Pembayaran & Audit Log)
        // Ditempatkan pada 1-2 hari lalu agar data Laporan & Riwayat Pasien langsung informatif tanpa mengganggu antrean/tagihan hari ini.
        $now = now('Asia/Jakarta');
        $waktuKunjungan1 = $now->copy()->subDays(2)->setTime(9, 30);
        $waktuKunjungan2 = $now->copy()->subDays(1)->setTime(14, 15);

        // --- Kunjungan 1: Ahmad Fauzi -> dr. Budi Santoso, Sp.PD (Lunas, Asuransi + Tunai, Revisi Diagnosis) ---
        $pendaftaran1 = Pendaftaran::create([
            'pasien_id' => $pasien1->id,
            'dokter_id' => $dokter1->id,
            'tanggal_daftar' => $waktuKunjungan1->toDateString(),
            'nomor_antrean' => 1,
            'status' => 'selesai',
        ]);

        $pemeriksaan1 = Pemeriksaan::create([
            'pendaftaran_id' => $pendaftaran1->id,
            'dokter_id' => $dokter1->id,
            'waktu_pemeriksaan' => $waktuKunjungan1,
            'tekanan_darah' => '130/85',
            'suhu_tubuh' => 37.4,
            'nadi' => 84,
            'berat_badan' => 68.50,
            'keluhan' => 'Nyeri ulu hati disertai demam ringan dan rasa berdebar sejak 2 hari',
            'hasil_pemeriksaan' => 'Nyeri tekan epigastrium (+), irama jantung sinus reguler pada EKG',
            'catatan_tambahan' => 'Hindari makanan pedas dan asam, kontrol ulang 5 hari',
        ]);

        // Diagnosis awal (direvisi) & diagnosis aktif
        DiagnosisPemeriksaan::create([
            'pemeriksaan_id' => $pemeriksaan1->id,
            'diagnosis_id' => $diagIspa->id,
            'waktu_catat' => $waktuKunjungan1,
            'aktif' => false,
        ]);

        DiagnosisPemeriksaan::create([
            'pemeriksaan_id' => $pemeriksaan1->id,
            'diagnosis_id' => $diagGastritis->id,
            'waktu_catat' => $waktuKunjungan1->copy()->addMinutes(20),
            'aktif' => true,
        ]);

        DiagnosisPemeriksaan::create([
            'pemeriksaan_id' => $pemeriksaan1->id,
            'diagnosis_id' => $diagHipertensi->id,
            'waktu_catat' => $waktuKunjungan1->copy()->addMinutes(20),
            'aktif' => true,
        ]);

        // Tindakan medis: Konsultasi (50.000) + EKG (125.000) = 175.000
        TindakanPemeriksaan::create([
            'pemeriksaan_id' => $pemeriksaan1->id,
            'tindakan_id' => $tindKonsul->id,
            'jumlah' => 1,
            'tarif_saat_itu' => $tindKonsul->tarif,
        ]);

        TindakanPemeriksaan::create([
            'pemeriksaan_id' => $pemeriksaan1->id,
            'tindakan_id' => $tindEkg->id,
            'jumlah' => 1,
            'tarif_saat_itu' => $tindEkg->tarif,
        ]);

        // Resep ditebus: 3 Strip Paracetamol (30.000)
        $resep1 = Resep::create([
            'pemeriksaan_id' => $pemeriksaan1->id,
            'tanggal_resep' => $waktuKunjungan1->toDateString(),
            'status' => 'ditebus',
        ]);

        DetailResep::create([
            'resep_id' => $resep1->id,
            'obat_id' => $obat1->id,
            'jumlah' => 3,
            'aturan_pakai' => '3x1 tablet bila demam/nyeri',
            'tersedia_saat_resep' => true,
        ]);

        $obat1->decrement('stok', 3);
        StokObatLog::create([
            'obat_id' => $obat1->id,
            'user_id' => $kasir->id,
            'tipe' => 'keluar',
            'jumlah' => 3,
            'stok_sebelum' => 50,
            'stok_sesudah' => 47,
            'keterangan' => "Penebusan resep #{$resep1->id} pasien {$pasien1->nama} ({$pasien1->no_rm})",
        ]);

        // Pembayaran 1: Total 280.000 (Daftar 25k + Periksa 50k + Tindakan 175k + Obat 30k)
        $pembayaran1 = Pembayaran::create([
            'pendaftaran_id' => $pendaftaran1->id,
            'tanggal_bayar' => $waktuKunjungan1->copy()->addMinutes(40),
            'total_biaya' => 280000.00,
            'total_ditanggung_asuransi' => 200000.00,
            'total_ditanggung_pasien' => 0.00,
            'status' => 'lunas',
            'is_closed' => true,
        ]);

        KomponenBiaya::create([
            'pembayaran_id' => $pembayaran1->id,
            'jenis' => 'pendaftaran',
            'jumlah' => 25000.00,
            'ditanggung_asuransi' => 25000.00,
            'ditanggung_pasien' => 0.00,
            'status_bayar' => 'lunas',
        ]);
        KomponenBiaya::create([
            'pembayaran_id' => $pembayaran1->id,
            'jenis' => 'pemeriksaan',
            'jumlah' => 50000.00,
            'ditanggung_asuransi' => 50000.00,
            'ditanggung_pasien' => 0.00,
            'status_bayar' => 'lunas',
        ]);
        KomponenBiaya::create([
            'pembayaran_id' => $pembayaran1->id,
            'jenis' => 'tindakan',
            'jumlah' => 175000.00,
            'ditanggung_asuransi' => 125000.00,
            'ditanggung_pasien' => 50000.00,
            'status_bayar' => 'lunas',
        ]);
        KomponenBiaya::create([
            'pembayaran_id' => $pembayaran1->id,
            'jenis' => 'obat',
            'jumlah' => 30000.00,
            'ditanggung_asuransi' => 0.00,
            'ditanggung_pasien' => 30000.00,
            'status_bayar' => 'lunas',
        ]);

        Klaim::create([
            'pembayaran_id' => $pembayaran1->id,
            'perusahaan_asuransi_id' => $asuransiBpjs->id,
            'prioritas' => '1',
            'jumlah_diajukan' => 200000.00,
            'jumlah_disetujui' => 200000.00,
            'status' => 'disetujui',
        ]);

        RevisiTagihan::create([
            'pembayaran_id' => $pembayaran1->id,
            'waktu' => $waktuKunjungan1->copy()->addMinutes(20),
            'selisih' => 0.00,
            'alasan' => 'Revisi Diagnosis Klinis: Penyesuaian diagnosis gastritis dan hipertensi berdasarkan hasil EKG.',
        ]);

        AuditLogger::log('Pendaftaran', 'Daftar Pasien', "Mendaftarkan {$pasien1->nama} ke {$dokter1->nama} (Antrean #1).", Pendaftaran::class, $pendaftaran1->id, $admin->id, 'admin');
        AuditLogger::log('Pemeriksaan', 'Simpan Pemeriksaan', "Menyelesaikan pemeriksaan klinis pasien {$pasien1->nama} (RM: {$pasien1->no_rm}).", Pemeriksaan::class, $pemeriksaan1->id, $dokterUser1->id, 'dokter');
        AuditLogger::log('Pemeriksaan', 'Revisi Diagnosis', "Merevisi diagnosis pasien {$pasien1->nama} (RM: {$pasien1->no_rm}). Alasan: Penyesuaian hasil EKG.", Pemeriksaan::class, $pemeriksaan1->id, $dokterUser1->id, 'dokter');
        AuditLogger::log('Resep', 'Tebus Resep', "Menebus resep #{$resep1->id} untuk pasien {$pasien1->nama} ({$pasien1->no_rm}).", Resep::class, $resep1->id, $kasir->id, 'kasir');
        AuditLogger::log('Kasir', 'Tutup Transaksi', "Menutup dan mengunci transaksi #{$pembayaran1->id} pasien {$pasien1->nama}.", Pembayaran::class, $pembayaran1->id, $kasir->id, 'kasir');

        // --- Kunjungan 2: Dewi Lestari -> dr. Siti Rahma, Sp.A (Belum Lunas / Piutang Pasien, Klaim Sebagian) ---
        $pendaftaran2 = Pendaftaran::create([
            'pasien_id' => $pasien2->id,
            'dokter_id' => $dokter2->id,
            'tanggal_daftar' => $waktuKunjungan2->toDateString(),
            'nomor_antrean' => 1,
            'status' => 'selesai',
        ]);

        $pemeriksaan2 = Pemeriksaan::create([
            'pendaftaran_id' => $pendaftaran2->id,
            'dokter_id' => $dokter2->id,
            'waktu_pemeriksaan' => $waktuKunjungan2,
            'tekanan_darah' => '115/75',
            'suhu_tubuh' => 36.8,
            'nadi' => 78,
            'berat_badan' => 54.00,
            'keluhan' => 'Batuk berdahak dan sesak napas ringan sejak 3 hari',
            'hasil_pemeriksaan' => 'Faring sedikit hiperemis, ronki basah halus minimal',
            'catatan_tambahan' => 'Istirahat cukup dan perbanyak minum air hangat',
        ]);

        DiagnosisPemeriksaan::create([
            'pemeriksaan_id' => $pemeriksaan2->id,
            'diagnosis_id' => $diagIspa->id,
            'waktu_catat' => $waktuKunjungan2,
            'aktif' => true,
        ]);

        // Tindakan medis: Nebulisasi (75.000)
        TindakanPemeriksaan::create([
            'pemeriksaan_id' => $pemeriksaan2->id,
            'tindakan_id' => $tindNebul->id,
            'jumlah' => 1,
            'tarif_saat_itu' => $tindNebul->tarif,
        ]);

        // Resep ditebus: 2 Strip Amoxicillin (30.000)
        $resep2 = Resep::create([
            'pemeriksaan_id' => $pemeriksaan2->id,
            'tanggal_resep' => $waktuKunjungan2->toDateString(),
            'status' => 'ditebus',
        ]);

        DetailResep::create([
            'resep_id' => $resep2->id,
            'obat_id' => $obat2->id,
            'jumlah' => 2,
            'aturan_pakai' => '3x1 kaplet sesudah makan (habiskan)',
            'tersedia_saat_resep' => true,
        ]);

        $obat2->decrement('stok', 2);
        StokObatLog::create([
            'obat_id' => $obat2->id,
            'user_id' => $kasir->id,
            'tipe' => 'keluar',
            'jumlah' => 2,
            'stok_sebelum' => 50,
            'stok_sesudah' => 48,
            'keterangan' => "Penebusan resep #{$resep2->id} pasien {$pasien2->nama} ({$pasien2->no_rm})",
        ]);

        // Pembayaran 2: Total 180.000 (Daftar 25k + Periksa 50k + Tindakan 75k + Obat 30k)
        // BPJS menyetujui sebagian 100.000; sisa 80.000 belum dilunasi pasien (Piutang)
        $pembayaran2 = Pembayaran::create([
            'pendaftaran_id' => $pendaftaran2->id,
            'tanggal_bayar' => null,
            'total_biaya' => 180000.00,
            'total_ditanggung_asuransi' => 100000.00,
            'total_ditanggung_pasien' => 80000.00,
            'status' => 'belum_lunas',
            'is_closed' => false,
        ]);

        KomponenBiaya::create([
            'pembayaran_id' => $pembayaran2->id,
            'jenis' => 'pendaftaran',
            'jumlah' => 25000.00,
            'ditanggung_asuransi' => 25000.00,
            'ditanggung_pasien' => 0.00,
            'status_bayar' => 'lunas',
        ]);
        KomponenBiaya::create([
            'pembayaran_id' => $pembayaran2->id,
            'jenis' => 'pemeriksaan',
            'jumlah' => 50000.00,
            'ditanggung_asuransi' => 50000.00,
            'ditanggung_pasien' => 0.00,
            'status_bayar' => 'lunas',
        ]);
        KomponenBiaya::create([
            'pembayaran_id' => $pembayaran2->id,
            'jenis' => 'tindakan',
            'jumlah' => 75000.00,
            'ditanggung_asuransi' => 25000.00,
            'ditanggung_pasien' => 50000.00,
            'status_bayar' => 'belum_lunas',
        ]);
        KomponenBiaya::create([
            'pembayaran_id' => $pembayaran2->id,
            'jenis' => 'obat',
            'jumlah' => 30000.00,
            'ditanggung_asuransi' => 0.00,
            'ditanggung_pasien' => 30000.00,
            'status_bayar' => 'belum_lunas',
        ]);

        Klaim::create([
            'pembayaran_id' => $pembayaran2->id,
            'perusahaan_asuransi_id' => $asuransiBpjs->id,
            'prioritas' => '1',
            'jumlah_diajukan' => 150000.00,
            'jumlah_disetujui' => 100000.00,
            'status' => 'sebagian',
        ]);

        AuditLogger::log('Pendaftaran', 'Daftar Pasien', "Mendaftarkan {$pasien2->nama} ke {$dokter2->nama} (Antrean #1).", Pendaftaran::class, $pendaftaran2->id, $admin->id, 'admin');
        AuditLogger::log('Pemeriksaan', 'Simpan Pemeriksaan', "Menyelesaikan pemeriksaan klinis pasien {$pasien2->nama} (RM: {$pasien2->no_rm}).", Pemeriksaan::class, $pemeriksaan2->id, $dokterUser2->id, 'dokter');
        AuditLogger::log('Resep', 'Tebus Resep', "Menebus resep #{$resep2->id} untuk pasien {$pasien2->nama} ({$pasien2->no_rm}).", Resep::class, $resep2->id, $kasir->id, 'kasir');
        AuditLogger::log('Kasir', 'Keputusan Klaim', "Memproses keputusan klaim sebagian Rp 100.000 untuk {$pasien2->nama}.", Pembayaran::class, $pembayaran2->id, $kasir->id, 'kasir');
    }
}
