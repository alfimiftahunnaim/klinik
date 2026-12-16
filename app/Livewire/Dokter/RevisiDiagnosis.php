<?php

namespace App\Livewire\Dokter;

use App\Models\ActivityLog;
use App\Models\DiagnosisPemeriksaan;
use App\Models\KatalogDiagnosis;
use App\Models\Pembayaran;
use App\Models\Pemeriksaan;
use App\Models\Pendaftaran;
use App\Models\RevisiTagihan;
use App\Services\AuditLogger;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Riwayat & Revisi Diagnosis')]
class RevisiDiagnosis extends Component
{
    public Pendaftaran $pendaftaran;

    // Form Revisi Diagnosis
    public array $newDiagnosisList = [];

    public string $alasan_revisi = '';

    public function mount(Pendaftaran $pendaftaran): void
    {
        $user = Auth::user();
        $dokter = $user->dokter;

        if (! $dokter || $pendaftaran->dokter_id !== $dokter->id) {
            abort(403, 'Akses ditolak. Anda hanya berhak melihat riwayat pemeriksaan pasien Anda.');
        }

        $this->pendaftaran = $pendaftaran->load([
            'pasien.asuransiPasiens.perusahaanAsuransi',
            'pemeriksaan.diagnosisPemeriksaans.katalogDiagnosis',
            'pemeriksaan.tindakanPemeriksaans.katalogTindakan',
            'pemeriksaan.reseps.detailReseps.obat',
            'pembayaran.revisiTagihans',
        ]);

        $this->inisialisasiDiagnosisForm();
    }

    public function inisialisasiDiagnosisForm(): void
    {
        // Ambil diagnosis yang saat ini aktif
        $aktifDiagnoses = $this->pendaftaran->pemeriksaan?->diagnosisPemeriksaans
            ->where('aktif', true)
            ->pluck('diagnosis_id')
            ->toArray() ?? [];

        if (count($aktifDiagnoses) > 0) {
            $this->newDiagnosisList = array_map(fn ($id) => ['diagnosis_id' => $id], $aktifDiagnoses);
        } else {
            $this->newDiagnosisList = [['diagnosis_id' => '']];
        }
    }

    public function tambahDiagnosis(): void
    {
        $this->newDiagnosisList[] = ['diagnosis_id' => ''];
    }

    public function hapusDiagnosis(int $index): void
    {
        if (count($this->newDiagnosisList) > 1) {
            unset($this->newDiagnosisList[$index]);
            $this->newDiagnosisList = array_values($this->newDiagnosisList);
        }
    }

    /**
     * Simpan Revisi Diagnosis (Kondisi Khusus 6)
     */
    public function simpanRevisiDiagnosis(): void
    {
        $this->validate([
            'newDiagnosisList' => ['required', 'array', 'min:1'],
            'newDiagnosisList.*.diagnosis_id' => ['required', 'exists:katalog_diagnosis,id'],
            'alasan_revisi' => ['required', 'string', 'min:5', 'max:500'],
        ], [
            'newDiagnosisList.*.diagnosis_id.required' => 'Pilih diagnosis pada setiap baris.',
            'alasan_revisi.required' => 'Wajib mengisi alasan revisi diagnosis klinis.',
        ]);

        $pemeriksaan = $this->pendaftaran->pemeriksaan;

        if (! $pemeriksaan) {
            session()->flash('error', 'Pemeriksaan belum tersedia.');

            return;
        }

        DB::transaction(function () use ($pemeriksaan) {
            // 1. Nonaktifkan diagnosis lama (aktif = false)
            DiagnosisPemeriksaan::where('pemeriksaan_id', $pemeriksaan->id)
                ->where('aktif', true)
                ->update(['aktif' => false]);

            // 2. Simpan daftar diagnosis baru dengan aktif = true dan waktu_catat = now('Asia/Jakarta')
            $waktuCatat = now('Asia/Jakarta');
            foreach ($this->newDiagnosisList as $d) {
                DiagnosisPemeriksaan::create([
                    'pemeriksaan_id' => $pemeriksaan->id,
                    'diagnosis_id' => $d['diagnosis_id'],
                    'waktu_catat' => $waktuCatat,
                    'aktif' => true,
                ]);
            }

            // 3. Kondisi Khusus 6: Cek apakah transaksi pembayaran sudah dibuat di tabel pembayarans
            $pembayaran = Pembayaran::where('pendaftaran_id', $this->pendaftaran->id)->first();

            if ($pembayaran) {
                // Catat log perubahan diagnosis ke tabel revisi_tagihans agar kasir mengetahuinya
                RevisiTagihan::create([
                    'pembayaran_id' => $pembayaran->id,
                    'waktu' => $waktuCatat,
                    'selisih' => 0.00,
                    'alasan' => 'Revisi Diagnosis Klinis: '.$this->alasan_revisi,
                ]);
            }
        });

        // Refresh model data
        $this->pendaftaran->load([
            'pemeriksaan.diagnosisPemeriksaans.katalogDiagnosis',
            'pembayaran.revisiTagihans',
        ]);

        AuditLogger::log(
            'Pemeriksaan',
            'Revisi Diagnosis',
            "Merevisi diagnosis pasien {$this->pendaftaran->pasien->nama} (RM: {$this->pendaftaran->pasien->no_rm}). Alasan: {$this->alasan_revisi}",
            Pemeriksaan::class,
            $pemeriksaan->id
        );

        $this->inisialisasiDiagnosisForm();
        $this->alasan_revisi = '';

        session()->flash('success', 'Diagnosis berhasil diperbarui. Riwayat diagnosis lama telah diarsipkan dan log audit tersimpan.');
    }

    public function render()
    {
        $katalogDiagnoses = KatalogDiagnosis::orderBy('kode_icd')->get();

        // Pisahkan diagnosis aktif dan riwayat lama
        $semuaDiagnosis = $this->pendaftaran->pemeriksaan?->diagnosisPemeriksaans ?? collect();
        $diagnosisAktif = $semuaDiagnosis->where('aktif', true);
        $riwayatDiagnosisLama = $semuaDiagnosis->where('aktif', false)->sortByDesc('waktu_catat');

        $pembayaran = $this->pendaftaran->pembayaran;

        $logRevisi = collect();
        if ($this->pendaftaran->pemeriksaan) {
            $logRevisi = ActivityLog::with('user')
                ->where('referensi_tipe', Pemeriksaan::class)
                ->where('referensi_id', $this->pendaftaran->pemeriksaan->id)
                ->orderByDesc('created_at')
                ->orderByDesc('id')
                ->get();
        }

        return view('livewire.dokter.revisi-diagnosis', [
            'katalogDiagnoses' => $katalogDiagnoses,
            'diagnosisAktif' => $diagnosisAktif,
            'riwayatDiagnosisLama' => $riwayatDiagnosisLama,
            'pembayaran' => $pembayaran,
            'logRevisi' => $logRevisi,
        ]);
    }
}
