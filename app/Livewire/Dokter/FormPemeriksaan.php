<?php

namespace App\Livewire\Dokter;

use App\Models\DetailResep;
use App\Models\DiagnosisPemeriksaan;
use App\Models\KatalogDiagnosis;
use App\Models\KatalogTindakan;
use App\Models\Obat;
use App\Models\Pemeriksaan;
use App\Models\Pendaftaran;
use App\Models\Resep;
use App\Models\TindakanPemeriksaan;
use App\Services\AuditLogger;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Form Pemeriksaan Klinis')]
class FormPemeriksaan extends Component
{
    public Pendaftaran $pendaftaran;

    public string $tabAktif = 'form';

    // Tanda-Tanda Vital (TTV) Opsional
    public ?string $tekananDarah = null;

    public ?string $suhuTubuh = null;

    public ?string $nadi = null;

    public ?string $beratBadan = null;

    // Data Klinis
    public string $keluhan = '';

    public string $hasil_pemeriksaan = '';

    public ?string $catatan_tambahan = null;

    // Multi-Diagnosis Dinamis
    public array $diagnosisList = [];

    // Multi-Tindakan Dinamis
    public array $tindakanList = [];

    // Resep Obat Dinamis
    public bool $berikanResep = false;

    public array $resepList = [];

    public function mount(Pendaftaran $pendaftaran): void
    {
        $user = Auth::user();
        $dokter = $user->dokter;

        // 1. Keamanan: Pastikan user memiliki profil dokter dan sesuai dokter tujuan pendaftaran
        if (! $dokter || $pendaftaran->dokter_id !== $dokter->id) {
            abort(403, 'Akses ditolak. Anda hanya berhak memeriksa pasien di antrean Anda sendiri.');
        }

        // 2. Keamanan: Status harus 'terdaftar'
        if ($pendaftaran->status === 'selesai') {
            session()->flash('info', 'Pemeriksaan untuk pasien ini sudah selesai dilakukan.');
            $this->redirect(route('dokter.riwayat', $pendaftaran->id), navigate: true);

            return;
        }

        if ($pendaftaran->status === 'dibatalkan') {
            session()->flash('error', 'Pendaftaran pasien ini telah dibatalkan.');
            $this->redirect(route('dokter.dashboard'), navigate: true);

            return;
        }

        $this->pendaftaran = $pendaftaran->load([
            'pasien.asuransiPasiens.perusahaanAsuransi',
            'pemindahanDokters.dokterAsal',
        ]);

        // Inisialisasi baris pertama diagnosis & tindakan
        $this->diagnosisList = [
            ['diagnosis_id' => ''],
        ];

        $this->tindakanList = [
            ['tindakan_id' => '', 'jumlah' => 1],
        ];

        $this->resepList = [
            ['obat_id' => '', 'jumlah' => 10, 'aturan_pakai' => '3x1 tablet sesudah makan'],
        ];
    }

    public function tambahDiagnosis(): void
    {
        $this->diagnosisList[] = ['diagnosis_id' => ''];
    }

    public function hapusDiagnosis(int $index): void
    {
        if (count($this->diagnosisList) > 1) {
            unset($this->diagnosisList[$index]);
            $this->diagnosisList = array_values($this->diagnosisList);
        }
    }

    public function tambahTindakan(): void
    {
        $this->tindakanList[] = ['tindakan_id' => '', 'jumlah' => 1];
    }

    public function hapusTindakan(int $index): void
    {
        if (count($this->tindakanList) > 1) {
            unset($this->tindakanList[$index]);
            $this->tindakanList = array_values($this->tindakanList);
        }
    }

    public function tambahObat(): void
    {
        $this->resepList[] = [
            'obat_id' => '',
            'jumlah' => 10,
            'aturan_pakai' => '3x1 tablet sesudah makan',
        ];
    }

    public function hapusObat(int $index): void
    {
        if (count($this->resepList) > 1) {
            unset($this->resepList[$index]);
            $this->resepList = array_values($this->resepList);
        }
    }

    public function simpanPemeriksaan()
    {
        // Validasi input
        $rules = [
            'tekananDarah' => ['nullable', 'string', 'max:30'],
            'suhuTubuh' => ['nullable', 'numeric', 'min:30', 'max:45'],
            'nadi' => ['nullable', 'integer', 'min:20', 'max:250'],
            'beratBadan' => ['nullable', 'numeric', 'min:1', 'max:400'],
            'keluhan' => ['required', 'string', 'min:3'],
            'hasil_pemeriksaan' => ['required', 'string', 'min:3'],
            'catatan_tambahan' => ['nullable', 'string'],
            'diagnosisList' => ['required', 'array', 'min:1'],
            'diagnosisList.*.diagnosis_id' => ['required', 'exists:katalog_diagnosis,id'],
            'tindakanList' => ['required', 'array', 'min:1'],
            'tindakanList.*.tindakan_id' => ['required', 'exists:katalog_tindakans,id'],
            'tindakanList.*.jumlah' => ['required', 'integer', 'min:1'],
        ];

        if ($this->berikanResep) {
            $rules['resepList'] = ['required', 'array', 'min:1'];
            $rules['resepList.*.obat_id'] = ['required', 'exists:obats,id'];
            $rules['resepList.*.jumlah'] = ['required', 'integer', 'min:1'];
            $rules['resepList.*.aturan_pakai'] = ['required', 'string', 'max:255'];
        }

        $this->validate($rules, [
            'suhuTubuh.numeric' => 'Suhu tubuh harus berupa angka.',
            'nadi.integer' => 'Denyut nadi harus berupa bilangan bulat.',
            'beratBadan.numeric' => 'Berat badan harus berupa angka.',
            'diagnosisList.*.diagnosis_id.required' => 'Pilih diagnosis pada setiap baris diagnosis.',
            'tindakanList.*.tindakan_id.required' => 'Pilih tindakan medis pada setiap baris tindakan.',
            'tindakanList.*.jumlah.min' => 'Jumlah tindakan minimal 1.',
            'resepList.*.obat_id.required' => 'Pilih obat pada setiap baris resep.',
            'resepList.*.jumlah.min' => 'Jumlah obat minimal 1.',
            'resepList.*.aturan_pakai.required' => 'Tuliskan aturan pakai obat.',
        ]);

        $dokter = Auth::user()->dokter;
        $savedPemeriksaanId = null;
        $savedResepId = null;

        DB::transaction(function () use ($dokter, &$savedPemeriksaanId, &$savedResepId) {
            // 1. Simpan Pemeriksaan beserta TTV
            $pemeriksaan = Pemeriksaan::create([
                'pendaftaran_id' => $this->pendaftaran->id,
                'dokter_id' => $dokter->id,
                'waktu_pemeriksaan' => now('Asia/Jakarta'),
                'tekanan_darah' => filled($this->tekananDarah) ? trim($this->tekananDarah) : null,
                'suhu_tubuh' => filled($this->suhuTubuh) ? (float) $this->suhuTubuh : null,
                'nadi' => filled($this->nadi) ? (int) $this->nadi : null,
                'berat_badan' => filled($this->beratBadan) ? (float) $this->beratBadan : null,
                'keluhan' => $this->keluhan,
                'hasil_pemeriksaan' => $this->hasil_pemeriksaan,
                'catatan_tambahan' => $this->catatan_tambahan,
            ]);
            $savedPemeriksaanId = $pemeriksaan->id;

            // 2. Simpan Multi-Diagnosis
            $waktuCatat = now('Asia/Jakarta');
            foreach ($this->diagnosisList as $d) {
                DiagnosisPemeriksaan::create([
                    'pemeriksaan_id' => $pemeriksaan->id,
                    'diagnosis_id' => $d['diagnosis_id'],
                    'waktu_catat' => $waktuCatat,
                    'aktif' => true,
                ]);
            }

            // 3. Simpan Multi-Tindakan (kunci tarif saat itu)
            foreach ($this->tindakanList as $t) {
                $katalog = KatalogTindakan::findOrFail($t['tindakan_id']);

                TindakanPemeriksaan::create([
                    'pemeriksaan_id' => $pemeriksaan->id,
                    'tindakan_id' => $katalog->id,
                    'jumlah' => $t['jumlah'],
                    'tarif_saat_itu' => $katalog->tarif,
                ]);
            }

            // 4. Simpan Resep (Kondisi Khusus 2: Resep dengan penanganan stok obat habis)
            if ($this->berikanResep && count($this->resepList) > 0) {
                $resep = Resep::create([
                    'pemeriksaan_id' => $pemeriksaan->id,
                    'tanggal_resep' => now('Asia/Jakarta')->toDateString(),
                    'status' => 'dibuat',
                ]);
                $savedResepId = $resep->id;

                foreach ($this->resepList as $r) {
                    $obat = Obat::findOrFail($r['obat_id']);
                    $tersedia = ($obat->stok >= $r['jumlah'] && $obat->stok > 0);

                    DetailResep::create([
                        'resep_id' => $resep->id,
                        'obat_id' => $obat->id,
                        'jumlah' => $r['jumlah'],
                        'aturan_pakai' => $r['aturan_pakai'],
                        'tersedia_saat_resep' => $tersedia,
                    ]);
                }
            }

            // 5. Ubah status pendaftaran menjadi 'selesai'
            $this->pendaftaran->update(['status' => 'selesai']);
        });

        AuditLogger::log(
            'Pemeriksaan',
            'Simpan Pemeriksaan',
            "Menyelesaikan pemeriksaan klinis pasien {$this->pendaftaran->pasien->nama} (RM: {$this->pendaftaran->pasien->no_rm}).",
            Pemeriksaan::class,
            $savedPemeriksaanId
        );

        if ($savedResepId !== null) {
            AuditLogger::log(
                'Resep',
                'Buat Resep',
                "Menerbitkan resep obat untuk pasien {$this->pendaftaran->pasien->nama} (RM: {$this->pendaftaran->pasien->no_rm}).",
                Resep::class,
                $savedResepId
            );
        }

        session()->flash('success', "Pemeriksaan untuk pasien {$this->pendaftaran->pasien->nama} (RM: {$this->pendaftaran->pasien->no_rm}) berhasil diselesaikan.");

        return redirect()->route('dokter.dashboard');
    }

    public function render()
    {
        $katalogDiagnoses = KatalogDiagnosis::orderBy('kode_icd')->get();
        $katalogTindakans = KatalogTindakan::where('aktif', true)->orderBy('nama_tindakan')->get();
        $obats = Obat::orderBy('nama_obat')->get();

        // Riwayat Rekam Medis Lintas Kunjungan untuk Pasien Ini
        $riwayatKunjungan = Pendaftaran::with([
            'dokter',
            'pemeriksaan.diagnosisPemeriksaans.katalogDiagnosis',
            'pemeriksaan.tindakanPemeriksaans.katalogTindakan',
            'pemeriksaan.reseps.detailReseps.obat',
        ])
            ->where('pasien_id', $this->pendaftaran->pasien_id)
            ->where('id', '!=', $this->pendaftaran->id)
            ->whereHas('pemeriksaan')
            ->orderByDesc('tanggal_daftar')
            ->orderByDesc('id')
            ->get();

        return view('livewire.dokter.form-pemeriksaan', [
            'katalogDiagnoses' => $katalogDiagnoses,
            'katalogTindakans' => $katalogTindakans,
            'obats' => $obats,
            'riwayatKunjungan' => $riwayatKunjungan,
        ]);
    }
}
