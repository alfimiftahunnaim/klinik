<?php

namespace App\Livewire\Dokter;

use App\Models\Pasien;
use App\Models\Pendaftaran;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Riwayat Pemeriksaan Pasien')]
class RiwayatPasien extends Component
{
    public string $search = '';

    #[Url(as: 'pasien')]
    public ?int $selectedPasienId = null;

    public function mount(): void
    {
        $dokter = Auth::user()->dokter;

        if ($this->selectedPasienId === null && $dokter) {
            $firstPasien = Pasien::whereHas('pendaftarans', function ($q) use ($dokter) {
                $q->where('dokter_id', $dokter->id)
                    ->where('status', 'selesai')
                    ->whereHas('pemeriksaan');
            })->orderBy('nama')->first();

            $this->selectedPasienId = $firstPasien?->id;
        }
    }

    public function pilihPasien(int $pasienId): void
    {
        $this->selectedPasienId = $pasienId;
    }

    public function render()
    {
        $dokter = Auth::user()->dokter;
        $pasiens = collect();
        $selectedPasien = null;
        $riwayatKunjungan = collect();

        if ($dokter) {
            $searchTerm = mb_strtolower(trim($this->search));

            $pasiens = Pasien::withCount([
                'pendaftarans as jumlah_kunjungan_dokter' => function ($q) use ($dokter) {
                    $q->where('dokter_id', $dokter->id)
                        ->where('status', 'selesai')
                        ->whereHas('pemeriksaan');
                },
            ])
                ->with([
                    'pendaftarans' => function ($q) use ($dokter) {
                        $q->where('dokter_id', $dokter->id)
                            ->where('status', 'selesai')
                            ->whereHas('pemeriksaan')
                            ->orderByDesc('tanggal_daftar')
                            ->orderByDesc('id');
                    },
                ])
                ->whereHas('pendaftarans', function ($q) use ($dokter) {
                    $q->where('dokter_id', $dokter->id)
                        ->where('status', 'selesai')
                        ->whereHas('pemeriksaan');
                })
                ->when($searchTerm !== '', function ($q) use ($searchTerm, $dokter) {
                    $q->where(function ($sub) use ($searchTerm, $dokter) {
                        $sub->whereRaw('LOWER(nama) LIKE ?', ["%{$searchTerm}%"])
                            ->orWhereRaw('LOWER(no_rm) LIKE ?', ["%{$searchTerm}%"])
                            ->orWhereRaw('LOWER(nomor_identitas) LIKE ?', ["%{$searchTerm}%"])
                            ->orWhereHas('pendaftarans.pemeriksaan', function ($p) use ($searchTerm, $dokter) {
                                $p->where('dokter_id', $dokter->id)
                                    ->where(function ($pm) use ($searchTerm) {
                                        $pm->whereRaw('LOWER(keluhan) LIKE ?', ["%{$searchTerm}%"])
                                            ->orWhereHas('diagnosisPemeriksaans.katalogDiagnosis', function ($d) use ($searchTerm) {
                                                $d->whereRaw('LOWER(nama_diagnosis) LIKE ?', ["%{$searchTerm}%"])
                                                    ->orWhereRaw('LOWER(kode_icd) LIKE ?', ["%{$searchTerm}%"]);
                                            });
                                    });
                            });
                    });
                })
                ->orderBy('nama')
                ->get();

            if ($this->selectedPasienId !== null && ! $pasiens->contains('id', $this->selectedPasienId)) {
                // Tetap cek apakah pasien memang pernah ditangani dokter ini ketika pencarian aktif atau URL parameter diset
                $pasienValid = Pasien::where('id', $this->selectedPasienId)
                    ->whereHas('pendaftarans', function ($q) use ($dokter) {
                        $q->where('dokter_id', $dokter->id)
                            ->where('status', 'selesai')
                            ->whereHas('pemeriksaan');
                    })
                    ->exists();

                if (! $pasienValid) {
                    $this->selectedPasienId = $pasiens->first()?->id;
                }
            } elseif ($this->selectedPasienId === null) {
                $this->selectedPasienId = $pasiens->first()?->id;
            }

            if ($this->selectedPasienId !== null) {
                $selectedPasien = Pasien::with('asuransiPasiens.perusahaanAsuransi')->find($this->selectedPasienId);

                if ($selectedPasien) {
                    $riwayatKunjungan = Pendaftaran::with([
                        'dokter',
                        'pemeriksaan.diagnosisPemeriksaans.katalogDiagnosis',
                        'pemeriksaan.tindakanPemeriksaans.katalogTindakan',
                        'pemeriksaan.reseps.detailReseps.obat',
                    ])
                        ->where('pasien_id', $selectedPasien->id)
                        ->where('status', 'selesai')
                        ->whereHas('pemeriksaan')
                        ->orderByDesc('tanggal_daftar')
                        ->orderByDesc('id')
                        ->get();
                }
            }
        }

        return view('livewire.dokter.riwayat-pasien', [
            'dokter' => $dokter,
            'pasiens' => $pasiens,
            'selectedPasien' => $selectedPasien,
            'riwayatKunjungan' => $riwayatKunjungan,
        ]);
    }
}
