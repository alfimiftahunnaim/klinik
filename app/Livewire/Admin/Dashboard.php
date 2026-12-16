<?php

namespace App\Livewire\Admin;

use App\Livewire\Concerns\HasRentangWaktuFilter;
use App\Models\Dokter;
use App\Models\Pendaftaran;
use App\Services\AuditLogger;
use Carbon\Carbon;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Dashboard Loket')]
class Dashboard extends Component
{
    use HasRentangWaktuFilter;

    public string $filterStatus = 'semua';

    public string $filterDokterId = '';

    public string $search = '';

    public function mount(): void
    {
        $this->initRentangWaktu('hari_ini');
    }

    public function resetFilter(): void
    {
        $this->setPresetRentang('hari_ini');
        $this->filterStatus = 'semua';
        $this->filterDokterId = '';
        $this->search = '';
    }

    /**
     * Batalkan pendaftaran pasien (Kondisi Khusus 5: Pasien membatalkan pemeriksaan).
     */
    public function batalkanPendaftaran(int $pendaftaranId): void
    {
        $pendaftaran = Pendaftaran::with('pasien')->findOrFail($pendaftaranId);

        if ($pendaftaran->status === 'terdaftar') {
            $pendaftaran->update(['status' => 'dibatalkan']);
            AuditLogger::log(
                'Pendaftaran',
                'Batalkan Pendaftaran',
                "Membatalkan pendaftaran {$pendaftaran->pasien->nama} (Antrean #{$pendaftaran->nomor_antrean}).",
                Pendaftaran::class,
                $pendaftaran->id
            );
            session()->flash('success', "Pendaftaran pasien {$pendaftaran->pasien->nama} (Antrean #{$pendaftaran->nomor_antrean}) berhasil dibatalkan.");
        } else {
            session()->flash('error', 'Hanya pendaftaran dengan status terdaftar yang dapat dibatalkan.');
        }
    }

    public function render()
    {
        [$startDate, $endDate] = $this->resolveRentangTanggal();
        $tanggalAcuanDokter = ($startDate === $endDate) ? $startDate : now('Asia/Jakarta')->toDateString();

        // 1. Hari dalam Bahasa Indonesia untuk cek jadwal dokter
        $dayEnglish = Carbon::parse($tanggalAcuanDokter)->format('l');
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

        // 2. Ambil seluruh antrean pada rentang tanggal terpilih
        $allAntreansInRange = Pendaftaran::with(['pasien', 'dokter', 'pemindahanDokters.dokterAsal'])
            ->whereDate('tanggal_daftar', '>=', $startDate)
            ->whereDate('tanggal_daftar', '<=', $endDate)
            ->orderByDesc('tanggal_daftar')
            ->orderBy('nomor_antrean')
            ->get();

        // 3. Distribusi Antrean per Dokter (menggunakan data rentang waktu + status hadir hari acuan)
        $dokters = Dokter::with([
            'jadwalPrakteks',
            'kehadiranDokters' => fn ($q) => $q->whereDate('tanggal', $tanggalAcuanDokter),
        ])->orderBy('nama')->get();

        $distribusiDokter = $dokters->map(function (Dokter $dokter) use ($allAntreansInRange, $hariIndonesia) {
            $antreanDokter = $allAntreansInRange->where('dokter_id', $dokter->id);
            $kehadiranHariIni = $dokter->kehadiranDokters->first();
            $punyaJadwalHariIni = $dokter->jadwalPrakteks->contains('hari', $hariIndonesia);

            if ($kehadiranHariIni?->status === 'tidak_hadir') {
                $statusHadir = 'tidak_hadir';
                $labelHadir = 'Tidak Hadir';
            } elseif ($kehadiranHariIni?->status === 'hadir' || $punyaJadwalHariIni) {
                $statusHadir = 'hadir';
                $labelHadir = $kehadiranHariIni?->status === 'hadir' ? 'Hadir' : 'Hadir (Jadwal)';
            } else {
                $statusHadir = 'libur';
                $labelHadir = 'Tidak Terjadwal';
            }

            return [
                'dokter_id' => $dokter->id,
                'nama' => $dokter->nama,
                'spesialis' => $dokter->spesialis,
                'status_hadir' => $statusHadir,
                'label_hadir' => $labelHadir,
                'terdaftar' => $antreanDokter->where('status', 'terdaftar')->count(),
                'selesai' => $antreanDokter->where('status', 'selesai')->count(),
                'dibatalkan' => $antreanDokter->where('status', 'dibatalkan')->count(),
                'total' => $antreanDokter->count(),
            ];
        });

        // 4. Filter per Dokter & Pencarian Pasien (Nama / No. RM / NIK)
        $searchTerm = mb_strtolower(trim($this->search));
        $filteredBeforeStatus = $allAntreansInRange->filter(function (Pendaftaran $item) use ($searchTerm) {
            if ($this->filterDokterId !== '' && (int) $this->filterDokterId !== $item->dokter_id) {
                return false;
            }

            if ($searchTerm !== '') {
                $nama = mb_strtolower($item->pasien->nama ?? '');
                $noRm = mb_strtolower($item->pasien->no_rm ?? '');
                $nik = mb_strtolower($item->pasien->nomor_identitas ?? '');

                return str_contains($nama, $searchTerm)
                    || str_contains($noRm, $searchTerm)
                    || str_contains($nik, $searchTerm);
            }

            return true;
        });

        // 5. Statistik KPI (sebelum filterStatus diterapkan)
        $totalTerdaftar = $filteredBeforeStatus->where('status', 'terdaftar')->count();
        $totalSelesai = $filteredBeforeStatus->where('status', 'selesai')->count();
        $totalDibatalkan = $filteredBeforeStatus->where('status', 'dibatalkan')->count();

        // 6. Filter Status Antrean
        $antreans = $filteredBeforeStatus->when(
            $this->filterStatus !== 'semua',
            fn ($collection) => $collection->where('status', $this->filterStatus)
        )->values();

        $dokterBertugas = $distribusiDokter->where('status_hadir', 'hadir')->count();

        return view('livewire.admin.dashboard', [
            'antreans' => $antreans,
            'totalTerdaftar' => $totalTerdaftar,
            'totalSelesai' => $totalSelesai,
            'totalDibatalkan' => $totalDibatalkan,
            'dokterBertugas' => $dokterBertugas,
            'hariIndonesia' => $hariIndonesia,
            'dokters' => $dokters,
            'distribusiDokter' => $distribusiDokter,
            'startDate' => $startDate,
            'endDate' => $endDate,
        ]);
    }
}
