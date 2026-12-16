<div class="space-y-6">
    <!-- TOP BAR -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-[#E2E8F0]/60">
        <div>
            <h1 class="text-[28px] font-semibold text-[#0F172A] tracking-tight">Master Obat &amp; Stok</h1>
            <p class="text-xs text-[#475569] mt-0.5">Manajemen katalog obat farmasi klinik, pengadaan restok, dan audit mutasi keluar-masuk stok</p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5 shrink-0">
            @if($totalStokMenipis > 0)
                <button type="button"
                    wire:click="$toggle('hanyaStokMenipis')"
                    class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg text-xs font-semibold border transition-colors cursor-pointer {{ $hanyaStokMenipis ? 'bg-[#B45309] text-white border-[#B45309]' : 'bg-[#FFFBEB] text-[#B45309] border-[#FDE68A]' }}">
                    <span class="material-symbols-outlined text-[16px]">warning</span>
                    <span>{{ $totalStokMenipis }} Stok Menipis</span>
                </button>
            @endif
            <button type="button"
                wire:click="bukaModalTambah"
                class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-lg bg-[#0F766E] hover:bg-[#115E59] text-white text-xs font-semibold transition-colors shadow-xs cursor-pointer">
                <span class="material-symbols-outlined text-[18px]">add</span>
                <span>Tambah Obat</span>
            </button>
        </div>
    </div>

    @if (session('success'))
        <div class="p-4 rounded-xl bg-[#F0FDF4] border border-[#BBF7D0] text-xs text-[#166534] flex items-center gap-2.5 shadow-xs">
            <span class="material-symbols-outlined text-[18px] text-[#16A34A] shrink-0">check_circle</span>
            <div>{{ session('success') }}</div>
        </div>
    @endif

    @if (session('error'))
        <div class="p-4 rounded-xl bg-[#FFF1F2] border border-[#FECDD3] text-xs text-[#BE123C] flex items-center gap-2.5 shadow-xs">
            <span class="material-symbols-outlined text-[18px] text-[#E11D48] shrink-0">error</span>
            <div>{{ session('error') }}</div>
        </div>
    @endif

    <!-- TABS: KATALOG OBAT vs RIWAYAT MUTASI STOK -->
    <div class="inline-flex p-1 rounded-xl bg-[#F1F5F9] border border-[#E2E8F0] gap-1">
        <button type="button"
            wire:click="$set('tabAktif', 'katalog')"
            class="px-4 py-2 rounded-lg text-xs font-semibold transition-colors cursor-pointer {{ $tabAktif === 'katalog' ? 'bg-white text-[#0F766E] shadow-xs' : 'text-[#475569] hover:text-[#0F172A]' }}">
            Katalog Obat
        </button>
        <button type="button"
            wire:click="$set('tabAktif', 'mutasi')"
            class="px-4 py-2 rounded-lg text-xs font-semibold transition-colors cursor-pointer {{ $tabAktif === 'mutasi' ? 'bg-white text-[#0F766E] shadow-xs' : 'text-[#475569] hover:text-[#0F172A]' }}">
            Riwayat Mutasi Stok
        </button>
    </div>

    @if($tabAktif === 'katalog')
        <section class="bg-white border border-[#E2E8F0] rounded-xl shadow-sm overflow-hidden">
            <div class="p-5 border-b border-[#E2E8F0] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="relative flex-1 max-w-md">
                    <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-[#475569] material-symbols-outlined text-[19px] pointer-events-none">search</span>
                    <input type="text"
                        wire:model.live.debounce.300ms="search"
                        placeholder="Cari kode atau nama obat..."
                        class="w-full pl-10 pr-4 py-2.5 rounded-lg bg-white border border-[#E2E8F0] text-[#0F172A] text-[13px] focus:border-[#0F766E] focus:ring-1 focus:ring-[#0F766E] focus:outline-none">
                </div>
                <span class="text-xs text-[#475569] font-medium bg-[#F8FAFC] border border-[#E2E8F0] px-3 py-1 rounded-full tabular-nums self-start sm:self-auto">
                    {{ $obats->total() }} Item Obat
                </span>
            </div>

            <div class="w-full overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-[#E2E8F0] bg-[#F8FAFC] text-[#475569] text-xs font-semibold">
                            <th class="py-3.5 px-6">Kode &amp; Nama Obat</th>
                            <th class="py-3.5 px-6">Satuan</th>
                            <th class="py-3.5 px-6 text-right">Harga</th>
                            <th class="py-3.5 px-6 text-center">Stok</th>
                            <th class="py-3.5 px-6 text-center">Min.</th>
                            <th class="py-3.5 px-6 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E2E8F0] text-[13px]">
                        @forelse($obats as $obat)
                            @php
                                $isLow = $obat->stok <= $obat->stok_minimum;
                            @endphp
                            <tr class="hover:bg-[#F8FAFC] transition-colors">
                                <td class="py-4 px-6">
                                    <div class="font-semibold text-[#0F172A]">{{ $obat->nama_obat }}</div>
                                    <div class="text-xs font-mono text-[#64748B] mt-0.5">{{ $obat->kode_obat }}</div>
                                </td>
                                <td class="py-4 px-6 text-xs text-[#475569]">{{ $obat->satuan }}</td>
                                <td class="py-4 px-6 text-right font-medium text-[#0F172A] tabular-nums">
                                    Rp {{ number_format($obat->harga, 0, ',', '.') }}
                                </td>
                                <td class="py-4 px-6 text-center">
                                    @if($obat->stok <= 0)
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-[#FFF1F2] text-[#BE123C] tabular-nums">
                                            0 (Habis)
                                        </span>
                                    @elseif($isLow)
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-[#FFFBEB] text-[#B45309] border border-[#FDE68A] tabular-nums">
                                            {{ $obat->stok }} (Menipis)
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-[#ECFDF5] text-[#047857] tabular-nums">
                                            {{ $obat->stok }}
                                        </span>
                                    @endif
                                </td>
                                <td class="py-4 px-6 text-center text-xs text-[#64748B] tabular-nums">
                                    {{ $obat->stok_minimum }}
                                </td>
                                <td class="py-4 px-6">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <button type="button"
                                            wire:click="bukaModalRestok({{ $obat->id }})"
                                            class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg border border-[#0F766E]/30 bg-[#F0FDFA] hover:bg-[#CCFBF1] text-[#0F766E] text-xs font-medium transition-colors cursor-pointer">
                                            <span class="material-symbols-outlined text-[15px]">inventory</span>
                                            <span>Restok</span>
                                        </button>
                                        <button type="button"
                                            wire:click="lihatMutasiObat({{ $obat->id }})"
                                            title="Riwayat Mutasi"
                                            class="p-1.5 rounded-lg border border-[#E2E8F0] bg-white hover:bg-[#F8FAFC] text-[#475569] transition-colors cursor-pointer">
                                            <span class="material-symbols-outlined text-[16px]">history</span>
                                        </button>
                                        <button type="button"
                                            wire:click="bukaModalEdit({{ $obat->id }})"
                                            title="Edit Obat"
                                            class="p-1.5 rounded-lg border border-[#E2E8F0] bg-white hover:bg-[#F0FDFA] hover:border-[#0F766E]/40 text-[#475569] hover:text-[#0F766E] transition-colors cursor-pointer">
                                            <span class="material-symbols-outlined text-[16px]">edit</span>
                                        </button>
                                        <button type="button"
                                            wire:click="hapusObat({{ $obat->id }})"
                                            wire:confirm="Yakin ingin menghapus obat {{ $obat->nama_obat }}?"
                                            title="Hapus Obat"
                                            class="p-1.5 rounded-lg border border-[#E2E8F0] bg-white hover:bg-[#FFF1F2] hover:border-[#FECDD3] text-[#475569] hover:text-[#BE123C] transition-colors cursor-pointer">
                                            <span class="material-symbols-outlined text-[16px]">delete</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-12 text-center text-[#64748B] text-sm">Belum ada data obat.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($obats->hasPages())
                <div class="p-4 border-t border-[#E2E8F0] bg-[#F8FAFC]">
                    {{ $obats->links() }}
                </div>
            @endif
        </section>
    @else
        <!-- TAB MUTASI STOK OBAT -->
        <section class="bg-white border border-[#E2E8F0] rounded-xl shadow-sm overflow-hidden">
            <div class="p-5 border-b border-[#E2E8F0] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <label class="text-xs font-medium text-[#475569]">Filter Obat:</label>
                    <select wire:model.live="filterMutasiObatId" class="px-3 py-2 rounded-lg border border-[#E2E8F0] text-xs text-[#0F172A] focus:border-[#0F766E] focus:outline-none">
                        <option value="">Semua Obat</option>
                        @foreach($semuaObat as $itemObat)
                            <option value="{{ $itemObat->id }}">{{ $itemObat->kode_obat }} — {{ $itemObat->nama_obat }}</option>
                        @endforeach
                    </select>
                </div>
                <span class="text-xs text-[#475569] font-medium bg-[#F8FAFC] border border-[#E2E8F0] px-3 py-1 rounded-full tabular-nums">
                    {{ $mutasiLogs->count() }} Log Mutasi Terbaru
                </span>
            </div>

            <div class="w-full overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-[#E2E8F0] bg-[#F8FAFC] text-[#475569] text-xs font-semibold">
                            <th class="py-3.5 px-6">Waktu</th>
                            <th class="py-3.5 px-6">Obat</th>
                            <th class="py-3.5 px-6">Tipe</th>
                            <th class="py-3.5 px-6 text-center">Jumlah</th>
                            <th class="py-3.5 px-6 text-center">Stok</th>
                            <th class="py-3.5 px-6">Keterangan &amp; Petugas</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E2E8F0] text-[13px]">
                        @forelse($mutasiLogs as $log)
                            <tr class="hover:bg-[#F8FAFC]">
                                <td class="py-3.5 px-6 text-xs text-[#475569] tabular-nums whitespace-nowrap">
                                    {{ $log->created_at?->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB
                                </td>
                                <td class="py-3.5 px-6">
                                    <div class="font-medium text-[#0F172A]">{{ $log->obat?->nama_obat ?? '-' }}</div>
                                    <div class="text-xs font-mono text-[#64748B]">{{ $log->obat?->kode_obat ?? '-' }}</div>
                                </td>
                                <td class="py-3.5 px-6">
                                    @if($log->tipe === 'masuk')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-[#ECFDF5] text-[#047857]">Masuk</span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-[#FFF1F2] text-[#BE123C]">Keluar</span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-6 text-center font-semibold tabular-nums {{ $log->tipe === 'masuk' ? 'text-[#047857]' : 'text-[#BE123C]' }}">
                                    {{ $log->tipe === 'masuk' ? '+' : '-' }}{{ $log->jumlah }}
                                </td>
                                <td class="py-3.5 px-6 text-center text-xs text-[#475569] tabular-nums">
                                    {{ $log->stok_sebelum }} &rarr; <strong class="text-[#0F172A]">{{ $log->stok_sesudah }}</strong>
                                </td>
                                <td class="py-3.5 px-6 text-xs">
                                    <div class="text-[#0F172A]">{{ $log->keterangan }}</div>
                                    <div class="text-[#64748B] mt-0.5">Petugas: {{ $log->user?->name ?? 'Sistem' }}</div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-12 text-center text-[#64748B] text-sm">Belum ada riwayat mutasi stok obat.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    @endif

    <!-- MODAL TAMBAH / EDIT OBAT -->
    @if($showModalObat)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/45 p-4">
            <div class="bg-white border border-[#E2E8F0] rounded-2xl p-6 shadow-2xl max-w-lg w-full space-y-5">
                <div class="flex items-center justify-between pb-3 border-b border-[#E2E8F0]">
                    <h2 class="font-semibold text-[#0F172A] text-lg">
                        {{ $editingObatId ? 'Edit Data Obat' : 'Tambah Obat Baru' }}
                    </h2>
                    <button type="button" wire:click="tutupModalObat" class="text-[#475569] hover:text-[#0F172A] p-1 rounded-lg cursor-pointer">
                        <span class="material-symbols-outlined text-[20px]">close</span>
                    </button>
                </div>

                <form wire:submit="simpanObat" class="space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <label class="block">
                            <span class="block text-xs font-medium text-[#0F172A] mb-1">Kode Obat (Opsional)</span>
                            <input type="text" wire:model="kode_obat" placeholder="Otomatis (OBTxx)" class="w-full px-3.5 py-2 rounded-lg border border-[#E2E8F0] text-[13px] font-mono focus:border-[#0F766E] focus:outline-none">
                            @error('kode_obat') <span class="text-xs text-[#BE123C] mt-1 block">{{ $message }}</span> @enderror
                        </label>

                        <label class="block">
                            <span class="block text-xs font-medium text-[#0F172A] mb-1">Satuan *</span>
                            <input type="text" wire:model="satuan" placeholder="Strip / Tablet / Botol" class="w-full px-3.5 py-2 rounded-lg border border-[#E2E8F0] text-[13px] focus:border-[#0F766E] focus:outline-none">
                            @error('satuan') <span class="text-xs text-[#BE123C] mt-1 block">{{ $message }}</span> @enderror
                        </label>

                        <label class="block sm:col-span-2">
                            <span class="block text-xs font-medium text-[#0F172A] mb-1">Nama Obat *</span>
                            <input type="text" wire:model="nama_obat" class="w-full px-3.5 py-2 rounded-lg border border-[#E2E8F0] text-[13px] focus:border-[#0F766E] focus:outline-none">
                            @error('nama_obat') <span class="text-xs text-[#BE123C] mt-1 block">{{ $message }}</span> @enderror
                        </label>

                        <label class="block">
                            <span class="block text-xs font-medium text-[#0F172A] mb-1">Harga Jual (Rp) *</span>
                            <input type="number" wire:model="harga" min="0" step="100" class="w-full px-3.5 py-2 rounded-lg border border-[#E2E8F0] text-[13px] tabular-nums focus:border-[#0F766E] focus:outline-none">
                            @error('harga') <span class="text-xs text-[#BE123C] mt-1 block">{{ $message }}</span> @enderror
                        </label>

                        <label class="block">
                            <span class="block text-xs font-medium text-[#0F172A] mb-1">Stok Minimum *</span>
                            <input type="number" wire:model="stok_minimum" min="0" class="w-full px-3.5 py-2 rounded-lg border border-[#E2E8F0] text-[13px] tabular-nums focus:border-[#0F766E] focus:outline-none">
                            @error('stok_minimum') <span class="text-xs text-[#BE123C] mt-1 block">{{ $message }}</span> @enderror
                        </label>

                        @if(! $editingObatId)
                            <label class="block sm:col-span-2">
                                <span class="block text-xs font-medium text-[#0F172A] mb-1">Stok Awal *</span>
                                <input type="number" wire:model="stok" min="0" class="w-full px-3.5 py-2 rounded-lg border border-[#E2E8F0] text-[13px] tabular-nums focus:border-[#0F766E] focus:outline-none">
                                @error('stok') <span class="text-xs text-[#BE123C] mt-1 block">{{ $message }}</span> @enderror
                            </label>
                        @endif
                    </div>

                    <div class="pt-3 border-t border-[#E2E8F0] flex items-center justify-end gap-2.5">
                        <button type="button" wire:click="tutupModalObat" class="px-4 py-2 rounded-lg border border-[#E2E8F0] bg-white text-[#475569] text-xs font-medium cursor-pointer">
                            Batal
                        </button>
                        <button type="submit" class="px-4 py-2 rounded-lg bg-[#0F766E] hover:bg-[#115E59] text-white text-xs font-semibold cursor-pointer">
                            Simpan Obat
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- MODAL RESTOK OBAT -->
    @if($showModalRestok && $restokObatObj)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/45 p-4">
            <div class="bg-white border border-[#E2E8F0] rounded-2xl p-6 shadow-2xl max-w-md w-full space-y-5">
                <div class="flex items-center justify-between pb-3 border-b border-[#E2E8F0]">
                    <div>
                        <h2 class="font-semibold text-[#0F172A] text-lg">Restok Obat</h2>
                        <p class="text-xs text-[#475569]">{{ $restokObatObj->nama_obat }} ({{ $restokObatObj->kode_obat }})</p>
                    </div>
                    <button type="button" wire:click="tutupModalRestok" class="text-[#475569] hover:text-[#0F172A] p-1 rounded-lg cursor-pointer">
                        <span class="material-symbols-outlined text-[20px]">close</span>
                    </button>
                </div>

                <div class="p-3 rounded-lg bg-[#F8FAFC] border border-[#E2E8F0] flex items-center justify-between text-xs">
                    <span class="text-[#475569]">Stok Saat Ini:</span>
                    <strong class="text-[#0F766E] tabular-nums">{{ $restokObatObj->stok }} {{ $restokObatObj->satuan }}</strong>
                </div>

                <form wire:submit="simpanRestok" class="space-y-4">
                    <label class="block">
                        <span class="block text-xs font-medium text-[#0F172A] mb-1">Jumlah Tambahan ({{ $restokObatObj->satuan }}) *</span>
                        <input type="number" wire:model="jumlahRestok" min="1" class="w-full px-3.5 py-2 rounded-lg border border-[#E2E8F0] text-[13px] tabular-nums focus:border-[#0F766E] focus:outline-none">
                        @error('jumlahRestok') <span class="text-xs text-[#BE123C] mt-1 block">{{ $message }}</span> @enderror
                    </label>

                    <label class="block">
                        <span class="block text-xs font-medium text-[#0F172A] mb-1">Keterangan Pengadaan *</span>
                        <input type="text" wire:model="keteranganRestok" class="w-full px-3.5 py-2 rounded-lg border border-[#E2E8F0] text-[13px] focus:border-[#0F766E] focus:outline-none">
                        @error('keteranganRestok') <span class="text-xs text-[#BE123C] mt-1 block">{{ $message }}</span> @enderror
                    </label>

                    <div class="pt-3 border-t border-[#E2E8F0] flex items-center justify-end gap-2.5">
                        <button type="button" wire:click="tutupModalRestok" class="px-4 py-2 rounded-lg border border-[#E2E8F0] bg-white text-[#475569] text-xs font-medium cursor-pointer">
                            Batal
                        </button>
                        <button type="submit" class="px-4 py-2 rounded-lg bg-[#0F766E] hover:bg-[#115E59] text-white text-xs font-semibold cursor-pointer">
                            Simpan Restok
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
