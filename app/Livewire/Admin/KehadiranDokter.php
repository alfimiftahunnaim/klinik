<?php

namespace App\Livewire\Admin;

use App\Models\Dokter;
use App\Models\JadwalPraktek;
use App\Models\KehadiranDokter as KehadiranDokterModel;
use App\Models\PemindahanDokter;
use App\Models\Pendaftaran;
use App\Models\User;
use App\Services\AuditLogger;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Kehadiran & Pemindahan Dokter')]
class KehadiranDokter extends Component
{
    public string $tanggal;

    // State Modal Pemindahan Pasien Terdampak
    public bool $showModalPemindahan = false;

    public ?int $selectedDokterId = null;

    public ?int $dokterPenggantiId = null;

    public string $alasanPemindahan = 'Dokter utama berhalangan hadir / izin dinas';

    public int $jumlahPasienTerdampak = 0;

    // State Modal Tambah / Edit Dokter & Jadwal Praktik
    public bool $showModalDokter = false;

    public ?int $editingDokterId = null;

    public string $namaDokter = '';

    public string $spesialis = '';

    public string $emailDokter = '';

    public string $kodeDokter = '';

    public string $noTelepon = '';

    /** @var array<int, string> */
    public array $hariPraktik = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

    public string $jamMulai = '08:00';

    public string $jamSelesai = '12:00';

    public function mount(): void
    {
        $this->tanggal = now('Asia/Jakarta')->toDateString();
    }

    /**
     * Ubah status kehadiran dokter untuk tanggal yang dipilih.
     */
    public function ubahStatusKehadiran(int $dokterId, string $statusTarget): void
    {
        $dokter = Dokter::findOrFail($dokterId);

        if ($statusTarget === 'tidak_hadir') {
            // Cek apakah ada pasien yang sudah terdaftar pada tanggal tersebut
            $pasienTerdampak = Pendaftaran::where('dokter_id', $dokterId)
                ->whereDate('tanggal_daftar', $this->tanggal)
                ->where('status', 'terdaftar')
                ->count();

            if ($pasienTerdampak > 0) {
                // Munculkan Modal Pemindahan Wajib sesuai aturan bisnis
                $this->selectedDokterId = $dokterId;
                $this->jumlahPasienTerdampak = $pasienTerdampak;
                $this->showModalPemindahan = true;

                return;
            }

            // Jika tidak ada pasien terdampak, langsung ubah status menjadi tidak hadir
            KehadiranDokterModel::updateOrCreate(
                ['dokter_id' => $dokterId, 'tanggal' => $this->tanggal],
                ['status' => 'tidak_hadir', 'updated_by' => auth()->id()]
            );

            AuditLogger::log(
                'Kehadiran Dokter',
                'Ubah Status Kehadiran',
                "Mengubah status {$dokter->nama} menjadi TIDAK HADIR pada {$this->tanggal}.",
                Dokter::class,
                $dokter->id
            );

            session()->flash('success', "Status {$dokter->nama} diubah menjadi TIDAK HADIR pada tanggal {$this->tanggal}.");
        } else {
            // Ubah status menjadi hadir
            KehadiranDokterModel::updateOrCreate(
                ['dokter_id' => $dokterId, 'tanggal' => $this->tanggal],
                ['status' => 'hadir', 'updated_by' => auth()->id()]
            );

            AuditLogger::log(
                'Kehadiran Dokter',
                'Ubah Status Kehadiran',
                "Mengubah status {$dokter->nama} menjadi HADIR pada {$this->tanggal}.",
                Dokter::class,
                $dokter->id
            );

            session()->flash('success', "Status {$dokter->nama} diubah menjadi HADIR pada tanggal {$this->tanggal}.");
        }
    }

    /**
     * Eksekusi pemindahan pasien ke dokter pengganti (DB::transaction).
     */
    public function eksekusiPemindahan(): void
    {
        $this->validate([
            'dokterPenggantiId' => ['required', 'exists:dokters,id', 'different:selectedDokterId'],
            'alasanPemindahan' => ['required', 'string', 'max:500'],
        ], [
            'dokterPenggantiId.required' => 'Pilih dokter pengganti yang bertugas hari ini.',
            'dokterPenggantiId.different' => 'Dokter pengganti harus berbeda dengan dokter yang berhalangan hadir.',
        ]);

        DB::transaction(function () {
            // 1. Catat dokter asal sebagai tidak_hadir
            KehadiranDokterModel::updateOrCreate(
                ['dokter_id' => $this->selectedDokterId, 'tanggal' => $this->tanggal],
                ['status' => 'tidak_hadir', 'updated_by' => auth()->id()]
            );

            // 2. Ambil semua pendaftaran yang terdampak (status = terdaftar)
            $pendaftarans = Pendaftaran::where('dokter_id', $this->selectedDokterId)
                ->whereDate('tanggal_daftar', $this->tanggal)
                ->where('status', 'terdaftar')
                ->get();

            $waktuPindah = now('Asia/Jakarta');

            foreach ($pendaftarans as $pendaftaran) {
                // Update dokter_id ke dokter pengganti
                $pendaftaran->update([
                    'dokter_id' => $this->dokterPenggantiId,
                ]);

                // Simpan log audit ke tabel pemindahan_dokters
                PemindahanDokter::create([
                    'pendaftaran_id' => $pendaftaran->id,
                    'dokter_asal_id' => $this->selectedDokterId,
                    'dokter_tujuan_id' => $this->dokterPenggantiId,
                    'waktu_pindah' => $waktuPindah,
                    'alasan' => $this->alasanPemindahan,
                    'petugas_id' => auth()->id(),
                ]);
            }
        });

        $dokterAsal = Dokter::find($this->selectedDokterId);
        $dokterTujuan = Dokter::find($this->dokterPenggantiId);

        AuditLogger::log(
            'Kehadiran Dokter',
            'Pemindahan Pasien',
            "Memindahkan {$this->jumlahPasienTerdampak} pasien dari {$dokterAsal->nama} ke {$dokterTujuan->nama} pada {$this->tanggal}. Alasan: {$this->alasanPemindahan}",
            Dokter::class,
            $dokterTujuan->id
        );

        session()->flash('success', "Berhasil memindahkan {$this->jumlahPasienTerdampak} pasien dari {$dokterAsal->nama} ke {$dokterTujuan->nama} beserta pencatatan riwayat pemindahan.");

        $this->tutupModal();
    }

    /**
     * Opsi pembatalan jika tidak ada dokter pengganti yang tersedia.
     */
    public function batalkanSemuaPasienTerdampak(): void
    {
        DB::transaction(function () {
            // Catat tidak hadir
            KehadiranDokterModel::updateOrCreate(
                ['dokter_id' => $this->selectedDokterId, 'tanggal' => $this->tanggal],
                ['status' => 'tidak_hadir', 'updated_by' => auth()->id()]
            );

            // Batalkan semua antrean
            Pendaftaran::where('dokter_id', $this->selectedDokterId)
                ->whereDate('tanggal_daftar', $this->tanggal)
                ->where('status', 'terdaftar')
                ->update(['status' => 'dibatalkan']);
        });

        $dokter = Dokter::find($this->selectedDokterId);
        AuditLogger::log(
            'Kehadiran Dokter',
            'Batalkan Antrean Dokter',
            "Menandai {$dokter->nama} tidak hadir dan membatalkan {$this->jumlahPasienTerdampak} antrean pada {$this->tanggal}.",
            Dokter::class,
            $dokter->id
        );
        session()->flash('warning', "Status {$dokter->nama} diubah menjadi TIDAK HADIR. Sebanyak {$this->jumlahPasienTerdampak} antrean pasien telah dibatalkan.");

        $this->tutupModal();
    }

    public function tutupModal(): void
    {
        $this->showModalPemindahan = false;
        $this->selectedDokterId = null;
        $this->dokterPenggantiId = null;
        $this->jumlahPasienTerdampak = 0;
        $this->alasanPemindahan = 'Dokter utama berhalangan hadir / izin dinas';
    }

    public function bukaModalTambahDokter(): void
    {
        $this->resetFormDokter();
        $this->resetValidation();
        $this->showModalDokter = true;
    }

    public function bukaModalEditDokter(int $dokterId): void
    {
        $dokter = Dokter::with(['user', 'jadwalPrakteks'])->findOrFail($dokterId);

        $this->resetValidation();
        $this->editingDokterId = $dokter->id;
        $this->namaDokter = $dokter->nama;
        $this->spesialis = $dokter->spesialis;
        $this->kodeDokter = $dokter->kode_dokter;
        $this->noTelepon = $dokter->no_telepon === '-' ? '' : $dokter->no_telepon;
        $this->emailDokter = $dokter->user?->email ?? '';
        $this->hariPraktik = $dokter->jadwalPrakteks->pluck('hari')->values()->all();

        $firstJadwal = $dokter->jadwalPrakteks->first();
        $this->jamMulai = $firstJadwal ? substr($firstJadwal->jam_mulai, 0, 5) : '08:00';
        $this->jamSelesai = $firstJadwal ? substr($firstJadwal->jam_selesai, 0, 5) : '12:00';

        $this->showModalDokter = true;
    }

    public function tutupModalDokter(): void
    {
        $this->showModalDokter = false;
        $this->resetFormDokter();
        $this->resetValidation();
    }

    public function simpanDokter(): void
    {
        $this->namaDokter = trim($this->namaDokter);
        $this->spesialis = trim($this->spesialis);
        $this->emailDokter = trim($this->emailDokter);
        $this->kodeDokter = trim($this->kodeDokter);
        $this->noTelepon = trim($this->noTelepon);
        $this->jamMulai = substr(trim($this->jamMulai), 0, 5);
        $this->jamSelesai = substr(trim($this->jamSelesai), 0, 5);

        $dokter = $this->editingDokterId
            ? Dokter::with('user')->findOrFail($this->editingDokterId)
            : null;

        $emailRules = $dokter === null
            ? ['required', 'email', 'max:255', 'unique:users,email']
            : [
                $dokter->user_id ? 'required' : 'nullable',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($dokter->user_id),
            ];

        $kodeRules = [
            'nullable',
            'string',
            'max:20',
            Rule::unique('dokters', 'kode_dokter')->ignore($this->editingDokterId),
        ];

        $this->validate([
            'namaDokter' => ['required', 'string', 'max:255'],
            'spesialis' => ['required', 'string', 'max:255'],
            'emailDokter' => $emailRules,
            'kodeDokter' => $kodeRules,
            'noTelepon' => ['nullable', 'string', 'max:20'],
            'hariPraktik' => ['required', 'array', 'min:1'],
            'hariPraktik.*' => ['string', Rule::in(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'])],
            'jamMulai' => ['required', 'date_format:H:i'],
            'jamSelesai' => ['required', 'date_format:H:i', 'after:jamMulai'],
        ], [
            'namaDokter.required' => 'Nama dokter wajib diisi.',
            'spesialis.required' => 'Spesialisasi / Poli wajib diisi.',
            'emailDokter.required' => 'Email login dokter wajib diisi.',
            'emailDokter.email' => 'Format email login tidak valid.',
            'emailDokter.unique' => 'Email tersebut sudah terdaftar pada akun lain.',
            'kodeDokter.unique' => 'Kode dokter sudah digunakan oleh dokter lain.',
            'hariPraktik.required' => 'Pilih minimal satu hari praktik.',
            'hariPraktik.min' => 'Pilih minimal satu hari praktik.',
            'jamMulai.required' => 'Jam mulai praktik wajib diisi.',
            'jamSelesai.required' => 'Jam selesai praktik wajib diisi.',
            'jamSelesai.after' => 'Jam selesai harus lebih akhir dari jam mulai.',
        ]);

        $isEdit = $dokter !== null;
        $namaTersimpan = $this->namaDokter;
        $savedDokterId = null;

        DB::transaction(function () use ($dokter, &$savedDokterId) {
            $kodeFinal = $this->kodeDokter !== ''
                ? $this->kodeDokter
                : ($dokter?->kode_dokter ?: $this->generateKodeDokter());

            $teleponFinal = $this->noTelepon !== '' ? $this->noTelepon : '-';

            if ($dokter === null) {
                $user = User::create([
                    'name' => $this->namaDokter,
                    'email' => $this->emailDokter,
                    'password' => Hash::make('password'),
                    'role' => 'dokter',
                ]);

                $targetDokter = Dokter::create([
                    'user_id' => $user->id,
                    'kode_dokter' => $kodeFinal,
                    'nama' => $this->namaDokter,
                    'spesialis' => $this->spesialis,
                    'no_telepon' => $teleponFinal,
                ]);
            } else {
                if ($dokter->user) {
                    $dokter->user->update([
                        'name' => $this->namaDokter,
                        'email' => $this->emailDokter,
                    ]);
                } elseif ($this->emailDokter !== '') {
                    $user = User::create([
                        'name' => $this->namaDokter,
                        'email' => $this->emailDokter,
                        'password' => Hash::make('password'),
                        'role' => 'dokter',
                    ]);
                    $dokter->user_id = $user->id;
                }

                $dokter->update([
                    'user_id' => $dokter->user_id,
                    'kode_dokter' => $kodeFinal,
                    'nama' => $this->namaDokter,
                    'spesialis' => $this->spesialis,
                    'no_telepon' => $teleponFinal,
                ]);

                $targetDokter = $dokter;
                $targetDokter->jadwalPrakteks()->delete();
            }

            foreach (array_unique($this->hariPraktik) as $hari) {
                JadwalPraktek::create([
                    'dokter_id' => $targetDokter->id,
                    'hari' => $hari,
                    'jam_mulai' => $this->jamMulai.':00',
                    'jam_selesai' => $this->jamSelesai.':00',
                ]);
            }

            $savedDokterId = $targetDokter->id;
        });

        AuditLogger::log(
            'Kehadiran Dokter',
            $isEdit ? 'Edit Dokter' : 'Tambah Dokter',
            ($isEdit ? 'Memperbarui' : 'Menambahkan')." data & jadwal praktik {$namaTersimpan}.",
            Dokter::class,
            $savedDokterId
        );

        session()->flash(
            'success',
            $isEdit
                ? "Data dan jadwal praktik {$namaTersimpan} berhasil diperbarui."
                : "Dokter {$namaTersimpan} dan akun login berhasil ditambahkan (password default: password)."
        );

        $this->tutupModalDokter();
    }

    public function hapusDokter(int $dokterId): void
    {
        $dokter = Dokter::with('user')->findOrFail($dokterId);

        if ($dokter->pendaftarans()->where('status', 'terdaftar')->exists()) {
            session()->flash('error', "Dokter {$dokter->nama} tidak dapat dihapus karena masih memiliki pendaftaran/antrean aktif.");

            return;
        }

        if ($dokter->pemeriksaans()->exists() || $dokter->pendaftarans()->where('status', 'selesai')->exists()) {
            session()->flash('error', "Dokter {$dokter->nama} tidak dapat dihapus karena sudah memiliki riwayat pemeriksaan pasien.");

            return;
        }

        if ($dokter->pemindahanAsal()->exists() || $dokter->pemindahanTujuan()->exists()) {
            session()->flash('error', "Dokter {$dokter->nama} tidak dapat dihapus karena tercatat dalam riwayat pemindahan dokter.");

            return;
        }

        $namaDokter = $dokter->nama;

        DB::transaction(function () use ($dokter) {
            $user = $dokter->user;

            $dokter->jadwalPrakteks()->delete();
            $dokter->kehadiranDokters()->delete();
            $dokter->delete();

            if ($user) {
                $user->delete();
            }
        });

        AuditLogger::log(
            'Kehadiran Dokter',
            'Hapus Dokter',
            "Menghapus dokter {$namaDokter} beserta jadwal praktik dan akun login terkait.",
            Dokter::class,
            $dokterId
        );

        session()->flash('success', "Dokter {$namaDokter} beserta jadwal praktik dan akun login terkait berhasil dihapus.");
    }

    private function resetFormDokter(): void
    {
        $this->editingDokterId = null;
        $this->namaDokter = '';
        $this->spesialis = '';
        $this->emailDokter = '';
        $this->kodeDokter = '';
        $this->noTelepon = '';
        $this->hariPraktik = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        $this->jamMulai = '08:00';
        $this->jamSelesai = '12:00';
    }

    private function generateKodeDokter(): string
    {
        $nextNumber = 1;
        foreach (Dokter::pluck('kode_dokter') as $code) {
            if (preg_match('/^DOK(\d+)$/i', $code, $matches)) {
                $nextNumber = max($nextNumber, (int) $matches[1] + 1);
            }
        }

        do {
            $candidate = 'DOK'.str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);
            $nextNumber++;
        } while (Dokter::where('kode_dokter', $candidate)->exists());

        return $candidate;
    }

    public function render()
    {
        // 1. Hari Bahasa Indonesia
        $dayEnglish = Carbon::parse($this->tanggal)->format('l');
        $dayMap = [
            'Sunday' => 'Minggu',
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu',
        ];
        $hariIndonesia = $dayMap[$dayEnglish] ?? 'Senin';

        // 2. Dokter yang memiliki jadwal di hari tersebut
        $hariIni = now('Asia/Jakarta')->toDateString();

        $dokters = Dokter::with(['jadwalPrakteks' => function ($q) use ($hariIndonesia) {
            $q->where('hari', $hariIndonesia);
        }, 'kehadiranDokters' => function ($q) {
            $q->whereDate('tanggal', $this->tanggal);
        }])
            ->withCount([
                'pendaftarans as jumlah_antrean' => function ($q) {
                    $q->whereDate('tanggal_daftar', $this->tanggal)
                        ->where('status', 'terdaftar');
                },
                'pendaftarans as jumlah_antrean_hari_ini' => function ($q) use ($hariIni) {
                    $q->whereDate('tanggal_daftar', $hariIni)
                        ->where('status', 'terdaftar');
                },
            ])
            ->whereHas('jadwalPrakteks', function ($q) use ($hariIndonesia) {
                $q->where('hari', $hariIndonesia);
            })
            ->get()
            ->map(function ($dokter) {
                $kehadiran = $dokter->kehadiranDokters->first();
                $dokter->status_kehadiran = $kehadiran ? $kehadiran->status : 'hadir';

                return $dokter;
            });

        // 3. Pilihan Dokter Pengganti (berjadwal di hari yang sama, bukan dokter asal, dan status hadir)
        $dokterPenggantis = [];
        if ($this->selectedDokterId) {
            $dokterPenggantis = Dokter::where('id', '!=', $this->selectedDokterId)
                ->whereHas('jadwalPrakteks', function ($q) use ($hariIndonesia) {
                    $q->where('hari', $hariIndonesia);
                })
                ->whereDoesntHave('kehadiranDokters', function ($q) {
                    $q->whereDate('tanggal', $this->tanggal)->where('status', 'tidak_hadir');
                })
                ->get();
        }

        // 4. Riwayat audit pemindahan dokter
        $riwayatPemindahan = PemindahanDokter::with(['pendaftaran.pasien', 'dokterAsal', 'dokterTujuan', 'petugas'])
            ->whereDate('waktu_pindah', $this->tanggal)
            ->latest('waktu_pindah')
            ->get();

        // 5. Semua dokter terdaftar untuk daftar ringkas CRUD
        $urutanHari = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
        $semuaDokters = Dokter::with(['user', 'jadwalPrakteks'])
            ->orderBy('kode_dokter')
            ->get()
            ->map(function ($dokter) use ($urutanHari) {
                $dokter->setRelation(
                    'jadwalPrakteks',
                    $dokter->jadwalPrakteks->sortBy(fn ($j) => array_search($j->hari, $urutanHari, true))->values()
                );

                return $dokter;
            });

        $dokterAsalObj = $this->selectedDokterId ? Dokter::find($this->selectedDokterId) : null;

        return view('livewire.admin.kehadiran-dokter', [
            'hariIndonesia' => $hariIndonesia,
            'dokters' => $dokters,
            'semuaDokters' => $semuaDokters,
            'dokterPenggantis' => $dokterPenggantis,
            'riwayatPemindahan' => $riwayatPemindahan,
            'dokterAsalObj' => $dokterAsalObj,
        ]);
    }
}
