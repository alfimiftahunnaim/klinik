<?php

namespace App\Livewire\Admin;

use App\Models\AsuransiPasien;
use App\Models\Pasien;
use App\Models\PerusahaanAsuransi;
use App\Services\AuditLogger;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
#[Title('Master Pasien & Asuransi')]
class MasterPasien extends Component
{
    use WithPagination;

    public string $search = '';

    // Modal Tambah/Edit Pasien
    public bool $showModalPasien = false;

    public ?int $editingPasienId = null;

    public string $no_rm = '';

    public string $nomor_identitas = '';

    public string $nama = '';

    public string $tanggal_lahir = '';

    public string $no_telepon = '';

    public string $alamat = '';

    // Modal Kelola Asuransi
    public bool $showModalAsuransi = false;

    public ?int $selectedPasienId = null;

    public ?int $perusahaan_asuransi_id = null;

    public string $nomor_polis = '';

    public string $prioritas = '1';

    // Modal Riwayat Kunjungan
    public bool $showModalRiwayat = false;

    public ?int $riwayatPasienId = null;

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function bukaModalTambah(): void
    {
        $this->resetFormPasien();
        $this->resetValidation();
        $this->showModalPasien = true;
    }

    public function bukaModalEdit(int $pasienId): void
    {
        $pasien = Pasien::findOrFail($pasienId);
        $this->resetValidation();

        $this->editingPasienId = $pasien->id;
        $this->no_rm = $pasien->no_rm;
        $this->nomor_identitas = $pasien->nomor_identitas;
        $this->nama = $pasien->nama;
        $this->tanggal_lahir = $pasien->tanggal_lahir?->format('Y-m-d') ?? '';
        $this->no_telepon = $pasien->no_telepon;
        $this->alamat = $pasien->alamat;
        $this->showModalPasien = true;
    }

    public function tutupModalPasien(): void
    {
        $this->showModalPasien = false;
        $this->resetFormPasien();
        $this->resetValidation();
    }

    public function simpanPasien(): void
    {
        $this->nomor_identitas = trim($this->nomor_identitas);
        $this->nama = trim($this->nama);
        $this->no_telepon = trim($this->no_telepon);
        $this->alamat = trim($this->alamat);

        $this->validate([
            'nomor_identitas' => [
                'required',
                'string',
                'min:5',
                'max:20',
                Rule::unique('pasiens', 'nomor_identitas')->ignore($this->editingPasienId),
            ],
            'nama' => ['required', 'string', 'max:255'],
            'tanggal_lahir' => ['required', 'date'],
            'no_telepon' => ['required', 'string', 'max:20'],
            'alamat' => ['required', 'string'],
        ], [
            'nomor_identitas.required' => 'NIK / Nomor identitas wajib diisi.',
            'nomor_identitas.unique' => 'NIK tersebut sudah terdaftar pada pasien lain.',
            'nama.required' => 'Nama lengkap pasien wajib diisi.',
            'tanggal_lahir.required' => 'Tanggal lahir wajib diisi.',
            'no_telepon.required' => 'Nomor telepon wajib diisi.',
            'alamat.required' => 'Alamat domisili wajib diisi.',
        ]);

        $isEdit = $this->editingPasienId !== null;

        DB::transaction(function () use ($isEdit) {
            if ($isEdit) {
                $pasien = Pasien::findOrFail($this->editingPasienId);
                $pasien->update([
                    'nomor_identitas' => $this->nomor_identitas,
                    'nama' => $this->nama,
                    'tanggal_lahir' => $this->tanggal_lahir,
                    'no_telepon' => $this->no_telepon,
                    'alamat' => $this->alamat,
                ]);

                AuditLogger::log(
                    'Master Data',
                    'Edit Pasien',
                    "Memperbarui data pasien {$pasien->nama} ({$pasien->no_rm}).",
                    Pasien::class,
                    $pasien->id
                );
            } else {
                $pasien = Pasien::create([
                    'no_rm' => $this->generateNoRm(),
                    'nomor_identitas' => $this->nomor_identitas,
                    'nama' => $this->nama,
                    'tanggal_lahir' => $this->tanggal_lahir,
                    'no_telepon' => $this->no_telepon,
                    'alamat' => $this->alamat,
                ]);

                AuditLogger::log(
                    'Master Data',
                    'Tambah Pasien',
                    "Menambahkan master pasien baru {$pasien->nama} ({$pasien->no_rm}).",
                    Pasien::class,
                    $pasien->id
                );
            }
        });

        session()->flash('success', $isEdit ? 'Data pasien berhasil diperbarui.' : 'Pasien baru berhasil ditambahkan.');
        $this->tutupModalPasien();
    }

    public function hapusPasien(int $pasienId): void
    {
        $pasien = Pasien::findOrFail($pasienId);

        if ($pasien->pendaftarans()->exists()) {
            session()->flash('error', "Pasien {$pasien->nama} tidak dapat dihapus karena sudah memiliki riwayat pendaftaran/kunjungan.");

            return;
        }

        $nama = $pasien->nama;
        $noRm = $pasien->no_rm;

        DB::transaction(function () use ($pasien) {
            $pasien->asuransiPasiens()->delete();
            $pasien->delete();
        });

        AuditLogger::log(
            'Master Data',
            'Hapus Pasien',
            "Menghapus data pasien {$nama} ({$noRm}).",
            Pasien::class,
            $pasienId
        );

        session()->flash('success', "Pasien {$nama} ({$noRm}) berhasil dihapus.");
    }

    public function bukaModalAsuransi(int $pasienId): void
    {
        $this->resetValidation();
        $this->selectedPasienId = $pasienId;
        $this->perusahaan_asuransi_id = null;
        $this->nomor_polis = '';
        $this->prioritas = '1';
        $this->showModalAsuransi = true;
    }

    public function tutupModalAsuransi(): void
    {
        $this->showModalAsuransi = false;
        $this->selectedPasienId = null;
        $this->perusahaan_asuransi_id = null;
        $this->nomor_polis = '';
        $this->prioritas = '1';
        $this->resetValidation();
    }

    public function tambahPolis(): void
    {
        $pasien = Pasien::with('asuransiPasiens')->findOrFail($this->selectedPasienId);

        $this->nomor_polis = trim($this->nomor_polis);

        $this->validate([
            'perusahaan_asuransi_id' => ['required', 'exists:perusahaan_asuransis,id'],
            'nomor_polis' => ['required', 'string', 'max:100'],
            'prioritas' => ['required', Rule::in(['1', '2'])],
        ], [
            'perusahaan_asuransi_id.required' => 'Pilih perusahaan asuransi.',
            'nomor_polis.required' => 'Nomor polis wajib diisi.',
        ]);

        if ($pasien->asuransiPasiens->count() >= 2) {
            $this->addError('perusahaan_asuransi_id', 'Maksimal 2 polis asuransi aktif per pasien.');

            return;
        }

        if ($pasien->asuransiPasiens->where('prioritas', $this->prioritas)->isNotEmpty()) {
            $this->addError('prioritas', "Prioritas {$this->prioritas} sudah digunakan oleh polis lain.");

            return;
        }

        $polis = AsuransiPasien::create([
            'pasien_id' => $pasien->id,
            'perusahaan_asuransi_id' => $this->perusahaan_asuransi_id,
            'nomor_polis' => $this->nomor_polis,
            'prioritas' => $this->prioritas,
        ]);

        $perusahaan = PerusahaanAsuransi::find($this->perusahaan_asuransi_id);

        AuditLogger::log(
            'Master Data',
            'Tambah Polis Asuransi',
            "Menambahkan polis {$perusahaan?->nama} ({$this->nomor_polis}, P{$this->prioritas}) untuk {$pasien->nama}.",
            AsuransiPasien::class,
            $polis->id
        );

        $this->perusahaan_asuransi_id = null;
        $this->nomor_polis = '';
        $this->prioritas = $pasien->asuransiPasiens()->where('prioritas', '1')->exists() ? '2' : '1';
        session()->flash('success', 'Polis asuransi berhasil ditambahkan.');
    }

    public function hapusPolis(int $polisId): void
    {
        $polis = AsuransiPasien::with(['pasien', 'perusahaanAsuransi'])
            ->where('pasien_id', $this->selectedPasienId)
            ->findOrFail($polisId);

        $deskripsi = "Menghapus polis {$polis->perusahaanAsuransi?->nama} ({$polis->nomor_polis}) milik {$polis->pasien->nama}.";
        $polis->delete();

        AuditLogger::log(
            'Master Data',
            'Hapus Polis Asuransi',
            $deskripsi,
            AsuransiPasien::class,
            $polisId
        );

        session()->flash('success', 'Polis asuransi berhasil dihapus.');
    }

    public function bukaModalRiwayat(int $pasienId): void
    {
        $this->riwayatPasienId = $pasienId;
        $this->showModalRiwayat = true;
    }

    public function tutupModalRiwayat(): void
    {
        $this->showModalRiwayat = false;
        $this->riwayatPasienId = null;
    }

    private function resetFormPasien(): void
    {
        $this->editingPasienId = null;
        $this->no_rm = '';
        $this->nomor_identitas = '';
        $this->nama = '';
        $this->tanggal_lahir = '';
        $this->no_telepon = '';
        $this->alamat = '';
    }

    private function generateNoRm(): string
    {
        $year = now('Asia/Jakarta')->format('Y');
        $prefix = "RM-{$year}-";

        $latest = Pasien::where('no_rm', 'like', "{$prefix}%")
            ->orderByDesc('id')
            ->first();

        $nextNumber = $latest
            ? ((int) substr($latest->no_rm, strlen($prefix))) + 1
            : 1;

        do {
            $candidate = $prefix.str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
            $nextNumber++;
        } while (Pasien::where('no_rm', $candidate)->exists());

        return $candidate;
    }

    public function render()
    {
        $keyword = trim($this->search);

        $pasiens = Pasien::with(['asuransiPasiens.perusahaanAsuransi'])
            ->withCount('pendaftarans')
            ->when($keyword !== '', function ($query) use ($keyword) {
                $query->where(function ($q) use ($keyword) {
                    $q->where('nama', 'like', "%{$keyword}%")
                        ->orWhere('no_rm', 'like', "%{$keyword}%")
                        ->orWhere('nomor_identitas', 'like', "%{$keyword}%");
                });
            })
            ->orderByDesc('id')
            ->paginate(12);

        $selectedPasien = $this->selectedPasienId
            ? Pasien::with(['asuransiPasiens.perusahaanAsuransi'])->find($this->selectedPasienId)
            : null;

        $riwayatPasien = $this->riwayatPasienId
            ? Pasien::with([
                'pendaftarans' => fn ($q) => $q->latest('tanggal_daftar')->latest('id'),
                'pendaftarans.dokter',
                'pendaftarans.pemeriksaan.diagnosisPemeriksaans' => fn ($q) => $q->where('aktif', true)->with('katalogDiagnosis'),
                'pendaftarans.pembayaran',
            ])->find($this->riwayatPasienId)
            : null;

        $perusahaanAsuransis = PerusahaanAsuransi::orderBy('nama')->get();

        return view('livewire.admin.master-pasien', [
            'pasiens' => $pasiens,
            'selectedPasien' => $selectedPasien,
            'riwayatPasien' => $riwayatPasien,
            'perusahaanAsuransis' => $perusahaanAsuransis,
        ]);
    }
}
