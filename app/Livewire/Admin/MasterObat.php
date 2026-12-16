<?php

namespace App\Livewire\Admin;

use App\Models\Obat;
use App\Models\StokObatLog;
use App\Services\AuditLogger;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
#[Title('Master Obat & Stok')]
class MasterObat extends Component
{
    use WithPagination;

    public string $search = '';

    public bool $hanyaStokMenipis = false;

    public string $tabAktif = 'katalog'; // katalog | mutasi

    public ?int $filterMutasiObatId = null;

    // Modal Tambah/Edit Obat
    public bool $showModalObat = false;

    public ?int $editingObatId = null;

    public string $kode_obat = '';

    public string $nama_obat = '';

    public string $satuan = 'Strip/Tablet';

    public string $harga = '';

    public string $stok = '0';

    public string $stok_minimum = '10';

    // Modal Restok Obat
    public bool $showModalRestok = false;

    public ?int $restokObatId = null;

    public string $jumlahRestok = '10';

    public string $keteranganRestok = 'Restok / Pengadaan Gudang Farmasi';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedHanyaStokMenipis(): void
    {
        $this->resetPage();
    }

    public function bukaModalTambah(): void
    {
        $this->resetFormObat();
        $this->resetValidation();
        $this->showModalObat = true;
    }

    public function bukaModalEdit(int $obatId): void
    {
        $obat = Obat::findOrFail($obatId);
        $this->resetValidation();

        $this->editingObatId = $obat->id;
        $this->kode_obat = $obat->kode_obat;
        $this->nama_obat = $obat->nama_obat;
        $this->satuan = $obat->satuan;
        $this->harga = (string) (int) $obat->harga;
        $this->stok = (string) $obat->stok;
        $this->stok_minimum = (string) $obat->stok_minimum;
        $this->showModalObat = true;
    }

    public function tutupModalObat(): void
    {
        $this->showModalObat = false;
        $this->resetFormObat();
        $this->resetValidation();
    }

    public function simpanObat(): void
    {
        $this->kode_obat = strtoupper(trim($this->kode_obat));
        $this->nama_obat = trim($this->nama_obat);
        $this->satuan = trim($this->satuan) !== '' ? trim($this->satuan) : 'Strip/Tablet';

        $this->validate([
            'kode_obat' => [
                'nullable',
                'string',
                'max:30',
                Rule::unique('obats', 'kode_obat')->ignore($this->editingObatId),
            ],
            'nama_obat' => ['required', 'string', 'max:255'],
            'satuan' => ['required', 'string', 'max:50'],
            'harga' => ['required', 'numeric', 'min:0'],
            'stok' => ['required', 'integer', 'min:0'],
            'stok_minimum' => ['required', 'integer', 'min:0'],
        ], [
            'kode_obat.unique' => 'Kode obat sudah digunakan.',
            'nama_obat.required' => 'Nama obat wajib diisi.',
            'satuan.required' => 'Satuan obat wajib diisi.',
            'harga.required' => 'Harga jual obat wajib diisi.',
            'stok.required' => 'Stok wajib diisi.',
            'stok_minimum.required' => 'Stok minimum wajib diisi.',
        ]);

        $isEdit = $this->editingObatId !== null;

        DB::transaction(function () use ($isEdit) {
            if ($isEdit) {
                $obat = Obat::findOrFail($this->editingObatId);
                $kodeFinal = $this->kode_obat !== '' ? $this->kode_obat : $obat->kode_obat;

                $obat->update([
                    'kode_obat' => $kodeFinal,
                    'nama_obat' => $this->nama_obat,
                    'satuan' => $this->satuan,
                    'harga' => (float) $this->harga,
                    'stok_minimum' => (int) $this->stok_minimum,
                ]);

                AuditLogger::log(
                    'Master Data',
                    'Edit Obat',
                    "Memperbarui master obat {$obat->nama_obat} ({$obat->kode_obat}).",
                    Obat::class,
                    $obat->id
                );
            } else {
                $kodeFinal = $this->kode_obat !== '' ? $this->kode_obat : $this->generateKodeObat();
                $stokAwal = (int) $this->stok;

                $obat = Obat::create([
                    'kode_obat' => $kodeFinal,
                    'nama_obat' => $this->nama_obat,
                    'satuan' => $this->satuan,
                    'harga' => (float) $this->harga,
                    'stok' => $stokAwal,
                    'stok_minimum' => (int) $this->stok_minimum,
                ]);

                if ($stokAwal > 0) {
                    StokObatLog::create([
                        'obat_id' => $obat->id,
                        'user_id' => Auth::id(),
                        'tipe' => 'masuk',
                        'jumlah' => $stokAwal,
                        'stok_sebelum' => 0,
                        'stok_sesudah' => $stokAwal,
                        'keterangan' => 'Stok awal pendaftaran katalog obat',
                    ]);
                }

                AuditLogger::log(
                    'Master Data',
                    'Tambah Obat',
                    "Menambahkan obat baru {$obat->nama_obat} ({$obat->kode_obat}) dengan stok awal {$stokAwal} {$obat->satuan}.",
                    Obat::class,
                    $obat->id
                );
            }
        });

        session()->flash('success', $isEdit ? 'Data obat berhasil diperbarui.' : 'Obat baru berhasil ditambahkan ke katalog.');
        $this->tutupModalObat();
    }

    public function hapusObat(int $obatId): void
    {
        $obat = Obat::findOrFail($obatId);

        if ($obat->detailReseps()->exists()) {
            session()->flash('error', "Obat {$obat->nama_obat} tidak dapat dihapus karena sudah tercatat pada resep pasien.");

            return;
        }

        $nama = $obat->nama_obat;
        $kode = $obat->kode_obat;

        DB::transaction(function () use ($obat) {
            $obat->stokObatLogs()->delete();
            $obat->delete();
        });

        AuditLogger::log(
            'Master Data',
            'Hapus Obat',
            "Menghapus obat {$nama} ({$kode}) dari katalog.",
            Obat::class,
            $obatId
        );

        session()->flash('success', "Obat {$nama} berhasil dihapus.");
    }

    public function bukaModalRestok(int $obatId): void
    {
        $this->resetValidation();
        $this->restokObatId = $obatId;
        $this->jumlahRestok = '10';
        $this->keteranganRestok = 'Restok / Pengadaan Gudang Farmasi';
        $this->showModalRestok = true;
    }

    public function tutupModalRestok(): void
    {
        $this->showModalRestok = false;
        $this->restokObatId = null;
        $this->jumlahRestok = '10';
        $this->keteranganRestok = 'Restok / Pengadaan Gudang Farmasi';
        $this->resetValidation();
    }

    public function simpanRestok(): void
    {
        $this->keteranganRestok = trim($this->keteranganRestok);

        $this->validate([
            'restokObatId' => ['required', 'exists:obats,id'],
            'jumlahRestok' => ['required', 'integer', 'min:1', 'max:100000'],
            'keteranganRestok' => ['required', 'string', 'max:255'],
        ], [
            'jumlahRestok.required' => 'Jumlah restok wajib diisi.',
            'jumlahRestok.min' => 'Jumlah restok minimal 1.',
            'keteranganRestok.required' => 'Keterangan mutasi stok wajib diisi.',
        ]);

        $jumlah = (int) $this->jumlahRestok;

        $obat = DB::transaction(function () use ($jumlah) {
            $obat = Obat::lockForUpdate()->findOrFail($this->restokObatId);
            $stokSebelum = (int) $obat->stok;
            $stokSesudah = $stokSebelum + $jumlah;

            $obat->update(['stok' => $stokSesudah]);

            StokObatLog::create([
                'obat_id' => $obat->id,
                'user_id' => Auth::id(),
                'tipe' => 'masuk',
                'jumlah' => $jumlah,
                'stok_sebelum' => $stokSebelum,
                'stok_sesudah' => $stokSesudah,
                'keterangan' => $this->keteranganRestok,
            ]);

            AuditLogger::log(
                'Master Data',
                'Restok Obat',
                "Menambah stok {$obat->nama_obat} sebanyak +{$jumlah} {$obat->satuan} ({$stokSebelum} → {$stokSesudah}). Keterangan: {$this->keteranganRestok}",
                Obat::class,
                $obat->id
            );

            return $obat;
        });

        session()->flash('success', "Restok {$obat->nama_obat} sebanyak +{$jumlah} {$obat->satuan} berhasil dicatat.");
        $this->tutupModalRestok();
    }

    public function lihatMutasiObat(?int $obatId = null): void
    {
        $this->filterMutasiObatId = $obatId;
        $this->tabAktif = 'mutasi';
    }

    private function resetFormObat(): void
    {
        $this->editingObatId = null;
        $this->kode_obat = '';
        $this->nama_obat = '';
        $this->satuan = 'Strip/Tablet';
        $this->harga = '';
        $this->stok = '0';
        $this->stok_minimum = '10';
    }

    private function generateKodeObat(): string
    {
        $nextNumber = 1;
        foreach (Obat::pluck('kode_obat') as $code) {
            if (preg_match('/^OBT(\d+)$/i', $code, $matches)) {
                $nextNumber = max($nextNumber, ((int) $matches[1]) + 1);
            }
        }

        do {
            $candidate = 'OBT'.str_pad((string) $nextNumber, 2, '0', STR_PAD_LEFT);
            $nextNumber++;
        } while (Obat::where('kode_obat', $candidate)->exists());

        return $candidate;
    }

    public function render()
    {
        $keyword = trim($this->search);

        $obats = Obat::query()
            ->when($keyword !== '', function ($query) use ($keyword) {
                $query->where(function ($q) use ($keyword) {
                    $q->where('nama_obat', 'like', "%{$keyword}%")
                        ->orWhere('kode_obat', 'like', "%{$keyword}%");
                });
            })
            ->when($this->hanyaStokMenipis, function ($query) {
                $query->whereColumn('stok', '<=', 'stok_minimum');
            })
            ->orderBy('kode_obat')
            ->paginate(12);

        $totalStokMenipis = Obat::whereColumn('stok', '<=', 'stok_minimum')->count();

        $mutasiLogs = StokObatLog::with(['obat', 'user'])
            ->when($this->filterMutasiObatId, function ($query) {
                $query->where('obat_id', $this->filterMutasiObatId);
            })
            ->latest('id')
            ->take(50)
            ->get();

        $restokObatObj = $this->restokObatId ? Obat::find($this->restokObatId) : null;
        $semuaObat = Obat::orderBy('nama_obat')->get();

        return view('livewire.admin.master-obat', [
            'obats' => $obats,
            'totalStokMenipis' => $totalStokMenipis,
            'mutasiLogs' => $mutasiLogs,
            'restokObatObj' => $restokObatObj,
            'semuaObat' => $semuaObat,
        ]);
    }
}
