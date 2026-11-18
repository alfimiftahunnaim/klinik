<?php

namespace App\Livewire\Admin;

use App\Models\Dokter;
use App\Models\KehadiranDokter as KehadiranDokterModel;
use App\Models\PemindahanDokter;
use App\Models\Pendaftaran;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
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

    public function mount(): void
    {
        $this->tanggal = Carbon::today()->toDateString();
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

            session()->flash('success', "Status {$dokter->nama} diubah menjadi TIDAK HADIR pada tanggal {$this->tanggal}.");
        } else {
            // Ubah status menjadi hadir
            KehadiranDokterModel::updateOrCreate(
                ['dokter_id' => $dokterId, 'tanggal' => $this->tanggal],
                ['status' => 'hadir', 'updated_by' => auth()->id()]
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

            $waktuPindah = now();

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
        $dokters = Dokter::with(['jadwalPrakteks' => function ($q) use ($hariIndonesia) {
            $q->where('hari', $hariIndonesia);
        }, 'kehadiranDokters' => function ($q) {
            $q->whereDate('tanggal', $this->tanggal);
        }])->whereHas('jadwalPrakteks', function ($q) use ($hariIndonesia) {
            $q->where('hari', $hariIndonesia);
        })->get()->map(function ($dokter) {
            $kehadiran = $dokter->kehadiranDokters->first();
            $dokter->status_kehadiran = $kehadiran ? $kehadiran->status : 'hadir';
            $dokter->jumlah_antrean = Pendaftaran::where('dokter_id', $dokter->id)
                ->whereDate('tanggal_daftar', $this->tanggal)
                ->where('status', 'terdaftar')
                ->count();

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

        $dokterAsalObj = $this->selectedDokterId ? Dokter::find($this->selectedDokterId) : null;

        return view('livewire.admin.kehadiran-dokter', [
            'hariIndonesia' => $hariIndonesia,
            'dokters' => $dokters,
            'dokterPenggantis' => $dokterPenggantis,
            'riwayatPemindahan' => $riwayatPemindahan,
            'dokterAsalObj' => $dokterAsalObj,
        ]);
    }
}
