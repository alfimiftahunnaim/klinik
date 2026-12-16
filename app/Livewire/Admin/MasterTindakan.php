<?php

namespace App\Livewire\Admin;

use App\Models\KatalogTindakan;
use App\Models\PengaturanKlinik;
use App\Services\AuditLogger;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Master Tindakan & Tarif')]
class MasterTindakan extends Component
{
    public string $search = '';

    // Pengaturan Tarif Dasar Layanan Klinik
    public string $biayaPendaftaran = '25000';

    public string $biayaPemeriksaan = '50000';

    // Modal Tambah/Edit Tindakan
    public bool $showModalTindakan = false;

    public ?int $editingTindakanId = null;

    public string $kode_tindakan = '';

    public string $nama_tindakan = '';

    public string $tarif = '';

    public bool $aktif = true;

    public function mount(): void
    {
        $this->biayaPendaftaran = (string) (int) PengaturanKlinik::getNilaiFloat('biaya_pendaftaran', 25000);
        $this->biayaPemeriksaan = (string) (int) PengaturanKlinik::getNilaiFloat('biaya_pemeriksaan', 50000);
    }

    public function simpanTarifDasar(): void
    {
        $this->validate([
            'biayaPendaftaran' => ['required', 'numeric', 'min:0'],
            'biayaPemeriksaan' => ['required', 'numeric', 'min:0'],
        ], [
            'biayaPendaftaran.required' => 'Tarif pendaftaran wajib diisi.',
            'biayaPemeriksaan.required' => 'Tarif pemeriksaan dokter dasar wajib diisi.',
        ]);

        DB::transaction(function () {
            PengaturanKlinik::updateOrCreate(
                ['kunci' => 'biaya_pendaftaran'],
                ['nilai' => (string) (float) $this->biayaPendaftaran, 'keterangan' => 'Tarif Biaya Pendaftaran Loket']
            );

            PengaturanKlinik::updateOrCreate(
                ['kunci' => 'biaya_pemeriksaan'],
                ['nilai' => (string) (float) $this->biayaPemeriksaan, 'keterangan' => 'Tarif Biaya Pemeriksaan & Konsultasi Dokter Dasar']
            );
        });

        AuditLogger::log(
            'Master Data',
            'Update Tarif Dasar',
            'Memperbarui tarif dasar: Pendaftaran Rp '.number_format((float) $this->biayaPendaftaran, 0, ',', '.').', Pemeriksaan Rp '.number_format((float) $this->biayaPemeriksaan, 0, ',', '.').'.',
            PengaturanKlinik::class,
            null
        );

        session()->flash('success', 'Tarif dasar pendaftaran dan pemeriksaan berhasil disimpan.');
    }

    public function bukaModalTambah(): void
    {
        $this->resetFormTindakan();
        $this->resetValidation();
        $this->showModalTindakan = true;
    }

    public function bukaModalEdit(int $tindakanId): void
    {
        $tindakan = KatalogTindakan::findOrFail($tindakanId);
        $this->resetValidation();

        $this->editingTindakanId = $tindakan->id;
        $this->kode_tindakan = $tindakan->kode_tindakan;
        $this->nama_tindakan = $tindakan->nama_tindakan;
        $this->tarif = (string) (int) $tindakan->tarif;
        $this->aktif = (bool) $tindakan->aktif;
        $this->showModalTindakan = true;
    }

    public function tutupModalTindakan(): void
    {
        $this->showModalTindakan = false;
        $this->resetFormTindakan();
        $this->resetValidation();
    }

    public function simpanTindakan(): void
    {
        $this->kode_tindakan = strtoupper(trim($this->kode_tindakan));
        $this->nama_tindakan = trim($this->nama_tindakan);

        $this->validate([
            'kode_tindakan' => [
                'nullable',
                'string',
                'max:30',
                Rule::unique('katalog_tindakans', 'kode_tindakan')->ignore($this->editingTindakanId),
            ],
            'nama_tindakan' => ['required', 'string', 'max:255'],
            'tarif' => ['required', 'numeric', 'min:0'],
            'aktif' => ['boolean'],
        ], [
            'kode_tindakan.unique' => 'Kode tindakan sudah digunakan.',
            'nama_tindakan.required' => 'Nama tindakan medis wajib diisi.',
            'tarif.required' => 'Tarif tindakan wajib diisi.',
        ]);

        $isEdit = $this->editingTindakanId !== null;

        DB::transaction(function () use ($isEdit) {
            if ($isEdit) {
                $tindakan = KatalogTindakan::findOrFail($this->editingTindakanId);
                $kodeFinal = $this->kode_tindakan !== '' ? $this->kode_tindakan : $tindakan->kode_tindakan;

                $tindakan->update([
                    'kode_tindakan' => $kodeFinal,
                    'nama_tindakan' => $this->nama_tindakan,
                    'tarif' => (float) $this->tarif,
                    'aktif' => $this->aktif,
                ]);

                AuditLogger::log(
                    'Master Data',
                    'Edit Tindakan',
                    "Memperbarui tindakan {$tindakan->nama_tindakan} ({$tindakan->kode_tindakan}) tarif Rp ".number_format((float) $this->tarif, 0, ',', '.').'.',
                    KatalogTindakan::class,
                    $tindakan->id
                );
            } else {
                $kodeFinal = $this->kode_tindakan !== '' ? $this->kode_tindakan : $this->generateKodeTindakan();

                $tindakan = KatalogTindakan::create([
                    'kode_tindakan' => $kodeFinal,
                    'nama_tindakan' => $this->nama_tindakan,
                    'tarif' => (float) $this->tarif,
                    'aktif' => $this->aktif,
                ]);

                AuditLogger::log(
                    'Master Data',
                    'Tambah Tindakan',
                    "Menambahkan tindakan baru {$tindakan->nama_tindakan} ({$tindakan->kode_tindakan}) tarif Rp ".number_format((float) $this->tarif, 0, ',', '.').'.',
                    KatalogTindakan::class,
                    $tindakan->id
                );
            }
        });

        session()->flash('success', $isEdit ? 'Data tindakan berhasil diperbarui.' : 'Tindakan medis baru berhasil ditambahkan.');
        $this->tutupModalTindakan();
    }

    public function toggleAktif(int $tindakanId): void
    {
        $tindakan = KatalogTindakan::findOrFail($tindakanId);
        $statusBaru = ! $tindakan->aktif;
        $tindakan->update(['aktif' => $statusBaru]);

        AuditLogger::log(
            'Master Data',
            'Toggle Status Tindakan',
            'Mengubah status tindakan '.$tindakan->nama_tindakan.' menjadi '.($statusBaru ? 'Aktif' : 'Nonaktif').'.',
            KatalogTindakan::class,
            $tindakan->id
        );

        session()->flash('success', "Status tindakan {$tindakan->nama_tindakan} diubah menjadi ".($statusBaru ? 'Aktif' : 'Nonaktif').'.');
    }

    public function hapusTindakan(int $tindakanId): void
    {
        $tindakan = KatalogTindakan::findOrFail($tindakanId);

        if ($tindakan->tindakanPemeriksaans()->exists()) {
            session()->flash('error', "Tindakan {$tindakan->nama_tindakan} tidak dapat dihapus karena sudah digunakan pada riwayat pemeriksaan. Gunakan status Nonaktif jika ingin menyembunyikan.");

            return;
        }

        $nama = $tindakan->nama_tindakan;
        $kode = $tindakan->kode_tindakan;
        $tindakan->delete();

        AuditLogger::log(
            'Master Data',
            'Hapus Tindakan',
            "Menghapus tindakan {$nama} ({$kode}) dari katalog.",
            KatalogTindakan::class,
            $tindakanId
        );

        session()->flash('success', "Tindakan {$nama} berhasil dihapus.");
    }

    private function resetFormTindakan(): void
    {
        $this->editingTindakanId = null;
        $this->kode_tindakan = '';
        $this->nama_tindakan = '';
        $this->tarif = '';
        $this->aktif = true;
    }

    private function generateKodeTindakan(): string
    {
        $nextNumber = 1;
        foreach (KatalogTindakan::pluck('kode_tindakan') as $code) {
            if (preg_match('/^TND(\d+)$/i', $code, $matches)) {
                $nextNumber = max($nextNumber, ((int) $matches[1]) + 1);
            }
        }

        do {
            $candidate = 'TND'.str_pad((string) $nextNumber, 2, '0', STR_PAD_LEFT);
            $nextNumber++;
        } while (KatalogTindakan::where('kode_tindakan', $candidate)->exists());

        return $candidate;
    }

    public function render()
    {
        $keyword = trim($this->search);

        $tindakans = KatalogTindakan::query()
            ->when($keyword !== '', function ($query) use ($keyword) {
                $query->where(function ($q) use ($keyword) {
                    $q->where('nama_tindakan', 'like', "%{$keyword}%")
                        ->orWhere('kode_tindakan', 'like', "%{$keyword}%");
                });
            })
            ->orderBy('kode_tindakan')
            ->get();

        return view('livewire.admin.master-tindakan', [
            'tindakans' => $tindakans,
        ]);
    }
}
