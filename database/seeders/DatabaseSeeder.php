<?php

namespace Database\Seeders;

use App\Models\AsuransiPasien;
use App\Models\Dokter;
use App\Models\JadwalPraktek;
use App\Models\KatalogDiagnosis;
use App\Models\KatalogTindakan;
use App\Models\Obat;
use App\Models\Pasien;
use App\Models\PerusahaanAsuransi;
use App\Models\User;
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
        // Diberikan jadwal praktek pada hari yang sama (Senin) untuk pengujian skenario dokter pengganti
        $dokter1 = Dokter::create([
            'user_id' => $dokterUser1->id,
            'kode_dokter' => 'DOK001',
            'nama' => 'dr. Budi Santoso, Sp.PD',
            'spesialis' => 'Spesialis Penyakit Dalam',
            'no_telepon' => '081234567801',
        ]);

        JadwalPraktek::create([
            'dokter_id' => $dokter1->id,
            'hari' => 'Senin',
            'jam_mulai' => '08:00:00',
            'jam_selesai' => '12:00:00',
        ]);

        JadwalPraktek::create([
            'dokter_id' => $dokter1->id,
            'hari' => 'Rabu',
            'jam_mulai' => '08:00:00',
            'jam_selesai' => '12:00:00',
        ]);

        $dokter2 = Dokter::create([
            'user_id' => $dokterUser2->id,
            'kode_dokter' => 'DOK002',
            'nama' => 'dr. Siti Rahma, Sp.A',
            'spesialis' => 'Spesialis Anak',
            'no_telepon' => '081234567802',
        ]);

        JadwalPraktek::create([
            'dokter_id' => $dokter2->id,
            'hari' => 'Senin',
            'jam_mulai' => '13:00:00',
            'jam_selesai' => '17:00:00',
        ]);

        JadwalPraktek::create([
            'dokter_id' => $dokter2->id,
            'hari' => 'Kamis',
            'jam_mulai' => '13:00:00',
            'jam_selesai' => '17:00:00',
        ]);

        // 3. Perusahaan Asuransi (2 perusahaan)
        $asuransiBpjs = PerusahaanAsuransi::create([
            'kode_asuransi' => 'BPJS-001',
            'nama' => 'BPJS Kesehatan',
        ]);

        $asuransiMandiri = PerusahaanAsuransi::create([
            'kode_asuransi' => 'INH-002',
            'nama' => 'Mandiri Inhealth',
        ]);

        // 4. Data Pasien (2 pasien, pasien 1 memiliki 2 asuransi sekaligus untuk skenario COB / 2 asuransi)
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
        KatalogDiagnosis::create([
            'kode_icd' => 'J06.9',
            'nama_diagnosis' => 'Acute upper respiratory infection, unspecified (ISPA)',
        ]);

        KatalogDiagnosis::create([
            'kode_icd' => 'K29.7',
            'nama_diagnosis' => 'Gastritis, unspecified',
        ]);

        KatalogDiagnosis::create([
            'kode_icd' => 'I10',
            'nama_diagnosis' => 'Essential (primary) hypertension',
        ]);

        // 6. Katalog Tindakan & Tarif (3 tindakan)
        KatalogTindakan::create([
            'kode_tindakan' => 'TND01',
            'nama_tindakan' => 'Pemeriksaan Dokter & Konsultasi Medis',
            'tarif' => 50000.00,
        ]);

        KatalogTindakan::create([
            'kode_tindakan' => 'TND02',
            'nama_tindakan' => 'Elektrokardiogram (EKG 12-Lead)',
            'tarif' => 125000.00,
        ]);

        KatalogTindakan::create([
            'kode_tindakan' => 'TND03',
            'nama_tindakan' => 'Nebulisasi Terapi Inhalasi Pernapasan',
            'tarif' => 75000.00,
        ]);

        // 7. Data Obat (3 obat: 2 stok tersedia, 1 stok habis/0 untuk pengujian skenario obat habis)
        Obat::create([
            'kode_obat' => 'OBT01',
            'nama_obat' => 'Paracetamol 500mg Tablet',
            'satuan' => 'Strip',
            'harga' => 10000.00,
            'stok' => 50,
        ]);

        Obat::create([
            'kode_obat' => 'OBT02',
            'nama_obat' => 'Amoxicillin 500mg Kaplet',
            'satuan' => 'Strip',
            'harga' => 15000.00,
            'stok' => 50,
        ]);

        Obat::create([
            'kode_obat' => 'OBT03',
            'nama_obat' => 'Cetirizine 10mg Tablet',
            'satuan' => 'Strip',
            'harga' => 12000.00,
            'stok' => 0,
        ]);
    }
}
