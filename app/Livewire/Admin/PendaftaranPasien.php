<?php

namespace App\Livewire\Admin;

use App\Models\AsuransiPasien;
use App\Models\Dokter;
use App\Models\Pasien;
use App\Models\Pendaftaran;
use App\Models\PerusahaanAsuransi;
use App\Services\AuditLogger;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Pendaftaran Pasien')]
class PendaftaranPasien extends Component
{
    // Search NIK / No RM
    public string $search = '';

    // State Pasien
    public bool $isPasienLama = false;

    public ?int $selectedPasienId = null;

    // Form Pasien Baru
    public string $nomor_identitas = '';

    public string $nama = '';

    public string $tanggal_lahir = '';

    public string $alamat = '';

    public string $no_telepon = '';

    // Asuransi Pasien Baru (Maksimal 2 asuransi)
    public ?int $asuransi_1_id = null;

    public string $nomor_polis_1 = '';

    public ?int $asuransi_2_id = null;

    public string $nomor_polis_2 = '';

    // Pilihan Pendaftaran
    public string $tanggal_daftar;

    public ?int $dokter_id = null;

    // Tiket antrean sukses
    public ?array $tiketAntrean = null;

    public function mount(): void
    {
        $this->tanggal_daftar = now('Asia/Jakarta')->toDateString();
    }

    public function updatedSearch(): void
    {
        $query = trim($this->search);

        if (empty($query)) {
            $this->resetPasien();

            return;
        }

        $pasien = Pasien::with(['asuransiPasiens.perusahaanAsuransi'])
            ->where('nomor_identitas', $query)
            ->orWhere('no_rm', $query)
            ->first();

        if ($pasien) {
            $this->isPasienLama = true;
            $this->selectedPasienId = $pasien->id;
        } else {
            $this->isPasienLama = false;
            $this->selectedPasienId = null;
            // Jika search berupa angka 16 digit, jadikan default NIK pasien baru
            if (is_numeric($query) && strlen($query) === 16) {
                $this->nomor_identitas = $query;
            }
        }
    }

    public function resetPasien(): void
    {
        $this->isPasienLama = false;
        $this->selectedPasienId = null;
        $this->nomor_identitas = '';
        $this->nama = '';
        $this->tanggal_lahir = '';
        $this->alamat = '';
        $this->no_telepon = '';
        $this->asuransi_1_id = null;
        $this->nomor_polis_1 = '';
        $this->asuransi_2_id = null;
        $this->nomor_polis_2 = '';
    }

    /**
     * Generate format No RM: RM-YYYY-XXXX
     */
    protected function generateNoRm(): string
    {
        $year = now('Asia/Jakarta')->format('Y');
        $prefix = "RM-{$year}-";

        $latestPatient = Pasien::where('no_rm', 'like', "{$prefix}%")
            ->orderByDesc('id')
            ->first();

        if ($latestPatient) {
            $lastNumber = (int) substr($latestPatient->no_rm, strlen($prefix));
            $nextNumber = str_pad((string) ($lastNumber + 1), 4, '0', STR_PAD_LEFT);
        } else {
            $nextNumber = '0001';
        }

        return "{$prefix}{$nextNumber}";
    }

    public function simpanPendaftaran(): void
    {
        $this->validate([
            'tanggal_daftar' => ['required', 'date'],
            'dokter_id' => ['required', 'exists:dokters,id'],
        ]);

        DB::transaction(function () {
            $isPasienBaru = false;

            // 1. Tentukan Pasien (Lama / Baru)
            if ($this->isPasienLama && $this->selectedPasienId) {
                $pasien = Pasien::findOrFail($this->selectedPasienId);
            } else {
                $this->validate([
                    'nomor_identitas' => ['required', 'string', 'min:5', 'max:20', 'unique:pasiens,nomor_identitas'],
                    'nama' => ['required', 'string', 'max:255'],
                    'tanggal_lahir' => ['required', 'date'],
                    'alamat' => ['required', 'string'],
                    'no_telepon' => ['required', 'string', 'max:20'],
                ]);

                $noRm = $this->generateNoRm();

                $pasien = Pasien::create([
                    'no_rm' => $noRm,
                    'nomor_identitas' => $this->nomor_identitas,
                    'nama' => $this->nama,
                    'tanggal_lahir' => $this->tanggal_lahir,
                    'alamat' => $this->alamat,
                    'no_telepon' => $this->no_telepon,
                ]);
                $isPasienBaru = true;

                // Asuransi 1 (Prioritas 1)
                if ($this->asuransi_1_id && ! empty($this->nomor_polis_1)) {
                    AsuransiPasien::create([
                        'pasien_id' => $pasien->id,
                        'perusahaan_asuransi_id' => $this->asuransi_1_id,
                        'nomor_polis' => $this->nomor_polis_1,
                        'prioritas' => '1',
                    ]);
                }

                // Asuransi 2 (Prioritas 2)
                if ($this->asuransi_2_id && ! empty($this->nomor_polis_2)) {
                    AsuransiPasien::create([
                        'pasien_id' => $pasien->id,
                        'perusahaan_asuransi_id' => $this->asuransi_2_id,
                        'nomor_polis' => $this->nomor_polis_2,
                        'prioritas' => '2',
                    ]);
                }
            }

            // 2. Generate Nomor Antrean (Monotonik berurutan per dokter per tanggal tanpa filter status)
            $tanggalDaftar = Carbon::parse($this->tanggal_daftar)->toDateString();
            $lastAntrean = Pendaftaran::where('dokter_id', $this->dokter_id)
                ->whereDate('tanggal_daftar', $tanggalDaftar)
                ->lockForUpdate()
                ->max('nomor_antrean');

            $nomorAntrean = ((int) ($lastAntrean ?? 0)) + 1;

            // 3. Simpan Pendaftaran
            $pendaftaran = Pendaftaran::create([
                'pasien_id' => $pasien->id,
                'dokter_id' => $this->dokter_id,
                'tanggal_daftar' => $this->tanggal_daftar,
                'nomor_antrean' => $nomorAntrean,
                'status' => 'terdaftar',
            ]);

            $dokter = Dokter::findOrFail($this->dokter_id);

            if ($isPasienBaru) {
                AuditLogger::log(
                    'Pendaftaran',
                    'Pasien Baru',
                    "Mendaftarkan pasien baru {$pasien->nama} ({$pasien->no_rm}).",
                    Pasien::class,
                    $pasien->id
                );
            }

            AuditLogger::log(
                'Pendaftaran',
                'Pendaftaran Baru',
                "Mendaftarkan {$pasien->nama} ({$pasien->no_rm}) ke {$dokter->nama} pada {$tanggalDaftar} dengan antrean #{$nomorAntrean}.",
                Pendaftaran::class,
                $pendaftaran->id
            );

            $this->tiketAntrean = [
                'id' => $pendaftaran->id,
                'nomor_antrean' => $nomorAntrean,
                'tanggal' => Carbon::parse($this->tanggal_daftar)->translatedFormat('l, d F Y'),
                'dokter' => $dokter->nama,
                'spesialis' => $dokter->spesialis,
                'pasien_nama' => $pasien->nama,
                'no_rm' => $pasien->no_rm,
            ];
        });

        session()->flash('success', "Pendaftaran berhasil! Pasien mendapat nomor antrean #{$this->tiketAntrean['nomor_antrean']}.");
        $this->search = '';
        $this->resetPasien();
        $this->dokter_id = null;
    }

    public function tutupTiket(): void
    {
        $this->tiketAntrean = null;
    }

    public function render()
    {
        // 1. Hari Bahasa Indonesia dari tanggal daftar terpilih
        $dayEnglish = Carbon::parse($this->tanggal_daftar)->format('l');
        $dayMap = [
            'Sunday' => 'Minggu',
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu',
        ];
        $hariPilihan = $dayMap[$dayEnglish] ?? 'Senin';

        // 2. Dokter yang memiliki jadwal di hari tersebut & tidak berstatus tidak_hadir
        $doktersTersedia = Dokter::with(['jadwalPrakteks' => function ($q) use ($hariPilihan) {
            $q->where('hari', $hariPilihan);
        }])->whereHas('jadwalPrakteks', function ($q) use ($hariPilihan) {
            $q->where('hari', $hariPilihan);
        })->whereDoesntHave('kehadiranDokters', function ($q) {
            $q->whereDate('tanggal', $this->tanggal_daftar)->where('status', 'tidak_hadir');
        })->get();

        // 3. Pasien lama terpilih jika ada
        $pasienLama = $this->selectedPasienId
            ? Pasien::with(['asuransiPasiens.perusahaanAsuransi'])->find($this->selectedPasienId)
            : null;

        $perusahaanAsuransis = PerusahaanAsuransi::all();

        return view('livewire.admin.pendaftaran-pasien', [
            'hariPilihan' => $hariPilihan,
            'doktersTersedia' => $doktersTersedia,
            'pasienLama' => $pasienLama,
            'perusahaanAsuransis' => $perusahaanAsuransis,
        ]);
    }
}
