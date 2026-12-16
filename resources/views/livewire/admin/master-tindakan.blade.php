<div class="space-y-6">
    <!-- TOP BAR -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-[#E2E8F0]/60">
        <div>
            <h1 class="text-[28px] font-semibold text-[#0F172A] tracking-tight">Master Tindakan &amp; Tarif</h1>
            <p class="text-xs text-[#475569] mt-0.5">Pengaturan tarif dasar pendaftaran/konsultasi serta katalog tindakan medis klinik</p>
        </div>
        <button type="button"
            wire:click="bukaModalTambah"
            class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-lg bg-[#0F766E] hover:bg-[#115E59] text-white text-xs font-semibold transition-colors shadow-xs cursor-pointer shrink-0">
            <span class="material-symbols-outlined text-[18px]">add</span>
            <span>Tambah Tindakan</span>
        </button>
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

    <!-- PENGATURAN TARIF DASAR -->
    <section class="bg-white border border-[#E2E8F0] rounded-xl p-6 shadow-sm space-y-4">
        <div>
            <h2 class="text-base font-semibold text-[#0F172A]">Tarif Dasar Layanan Klinik</h2>
            <p class="text-xs text-[#64748B] mt-0.5">Nilai default komponen biaya pendaftaran &amp; pemeriksaan dokter di kasir</p>
        </div>

        <form wire:submit="simpanTarifDasar" class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-end">
            <label class="block">
                <span class="block text-xs font-medium text-[#0F172A] mb-1">Biaya Pendaftaran Loket (Rp)</span>
                <input type="number" wire:model="biayaPendaftaran" min="0" step="1000" class="w-full px-3.5 py-2.5 rounded-lg border border-[#E2E8F0] text-[13px] tabular-nums focus:border-[#0F766E] focus:outline-none">
                @error('biayaPendaftaran') <span class="text-xs text-[#BE123C] mt-1 block">{{ $message }}</span> @enderror
            </label>

            <label class="block">
                <span class="block text-xs font-medium text-[#0F172A] mb-1">Biaya Pemeriksaan Dasar (Rp)</span>
                <input type="number" wire:model="biayaPemeriksaan" min="0" step="1000" class="w-full px-3.5 py-2.5 rounded-lg border border-[#E2E8F0] text-[13px] tabular-nums focus:border-[#0F766E] focus:outline-none">
                @error('biayaPemeriksaan') <span class="text-xs text-[#BE123C] mt-1 block">{{ $message }}</span> @enderror
            </label>

            <div>
                <button type="submit" class="w-full sm:w-auto px-5 py-2.5 rounded-lg bg-[#0F766E] hover:bg-[#115E59] text-white text-xs font-semibold transition-colors cursor-pointer">
                    Simpan Tarif Dasar
                </button>
            </div>
        </form>
    </section>

    <!-- KATALOG TINDAKAN MEDIS -->
    <section class="bg-white border border-[#E2E8F0] rounded-xl shadow-sm overflow-hidden">
        <div class="p-5 border-b border-[#E2E8F0] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="relative flex-1 max-w-md">
                <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-[#475569] material-symbols-outlined text-[19px] pointer-events-none">search</span>
                <input type="text"
                    wire:model.live.debounce.300ms="search"
                    placeholder="Cari kode atau nama tindakan..."
                    class="w-full pl-10 pr-4 py-2.5 rounded-lg bg-white border border-[#E2E8F0] text-[#0F172A] text-[13px] focus:border-[#0F766E] focus:ring-1 focus:ring-[#0F766E] focus:outline-none">
            </div>
            <span class="text-xs text-[#475569] font-medium bg-[#F8FAFC] border border-[#E2E8F0] px-3 py-1 rounded-full tabular-nums self-start sm:self-auto">
                {{ $tindakans->count() }} Tindakan
            </span>
        </div>

        <div class="w-full overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-[#E2E8F0] bg-[#F8FAFC] text-[#475569] text-xs font-semibold">
                        <th class="py-3.5 px-6">Kode</th>
                        <th class="py-3.5 px-6">Nama Tindakan Medis</th>
                        <th class="py-3.5 px-6 text-right">Tarif</th>
                        <th class="py-3.5 px-6 text-center">Status</th>
                        <th class="py-3.5 px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E2E8F0] text-[13px]">
                    @forelse($tindakans as $tindakan)
                        <tr class="hover:bg-[#F8FAFC] transition-colors">
                            <td class="py-4 px-6 font-mono text-xs text-[#0F766E] font-semibold">{{ $tindakan->kode_tindakan }}</td>
                            <td class="py-4 px-6 font-medium text-[#0F172A]">{{ $tindakan->nama_tindakan }}</td>
                            <td class="py-4 px-6 text-right font-semibold text-[#0F172A] tabular-nums">
                                Rp {{ number_format($tindakan->tarif, 0, ',', '.') }}
                            </td>
                            <td class="py-4 px-6 text-center">
                                <button type="button"
                                    wire:click="toggleAktif({{ $tindakan->id }})"
                                    class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium cursor-pointer {{ $tindakan->aktif ? 'bg-[#ECFDF5] text-[#047857]' : 'bg-[#F1F5F9] text-[#64748B]' }}">
                                    {{ $tindakan->aktif ? 'Aktif' : 'Nonaktif' }}
                                </button>
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex items-center justify-end gap-1.5">
                                    <button type="button"
                                        wire:click="bukaModalEdit({{ $tindakan->id }})"
                                        title="Edit Tindakan"
                                        class="p-1.5 rounded-lg border border-[#E2E8F0] bg-white hover:bg-[#F0FDFA] hover:border-[#0F766E]/40 text-[#475569] hover:text-[#0F766E] transition-colors cursor-pointer">
                                        <span class="material-symbols-outlined text-[16px]">edit</span>
                                    </button>
                                    <button type="button"
                                        wire:click="hapusTindakan({{ $tindakan->id }})"
                                        wire:confirm="Yakin ingin menghapus tindakan {{ $tindakan->nama_tindakan }}?"
                                        title="Hapus Tindakan"
                                        class="p-1.5 rounded-lg border border-[#E2E8F0] bg-white hover:bg-[#FFF1F2] hover:border-[#FECDD3] text-[#475569] hover:text-[#BE123C] transition-colors cursor-pointer">
                                        <span class="material-symbols-outlined text-[16px]">delete</span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-[#64748B] text-sm">Belum ada katalog tindakan medis.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <!-- MODAL TAMBAH / EDIT TINDAKAN -->
    @if($showModalTindakan)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/45 p-4">
            <div class="bg-white border border-[#E2E8F0] rounded-2xl p-6 shadow-2xl max-w-md w-full space-y-5">
                <div class="flex items-center justify-between pb-3 border-b border-[#E2E8F0]">
                    <h2 class="font-semibold text-[#0F172A] text-lg">
                        {{ $editingTindakanId ? 'Edit Tindakan Medis' : 'Tambah Tindakan Medis' }}
                    </h2>
                    <button type="button" wire:click="tutupModalTindakan" class="text-[#475569] hover:text-[#0F172A] p-1 rounded-lg cursor-pointer">
                        <span class="material-symbols-outlined text-[20px]">close</span>
                    </button>
                </div>

                <form wire:submit="simpanTindakan" class="space-y-4">
                    <label class="block">
                        <span class="block text-xs font-medium text-[#0F172A] mb-1">Kode Tindakan (Opsional)</span>
                        <input type="text" wire:model="kode_tindakan" placeholder="Otomatis (TNDxx)" class="w-full px-3.5 py-2 rounded-lg border border-[#E2E8F0] text-[13px] font-mono focus:border-[#0F766E] focus:outline-none">
                        @error('kode_tindakan') <span class="text-xs text-[#BE123C] mt-1 block">{{ $message }}</span> @enderror
                    </label>

                    <label class="block">
                        <span class="block text-xs font-medium text-[#0F172A] mb-1">Nama Tindakan Medis *</span>
                        <input type="text" wire:model="nama_tindakan" class="w-full px-3.5 py-2 rounded-lg border border-[#E2E8F0] text-[13px] focus:border-[#0F766E] focus:outline-none">
                        @error('nama_tindakan') <span class="text-xs text-[#BE123C] mt-1 block">{{ $message }}</span> @enderror
                    </label>

                    <label class="block">
                        <span class="block text-xs font-medium text-[#0F172A] mb-1">Tarif (Rp) *</span>
                        <input type="number" wire:model="tarif" min="0" step="500" class="w-full px-3.5 py-2 rounded-lg border border-[#E2E8F0] text-[13px] tabular-nums focus:border-[#0F766E] focus:outline-none">
                        @error('tarif') <span class="text-xs text-[#BE123C] mt-1 block">{{ $message }}</span> @enderror
                    </label>

                    <label class="inline-flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" wire:model="aktif" class="w-4 h-4 rounded text-[#0F766E] border-[#E2E8F0] focus:ring-[#0F766E]">
                        <span class="text-xs font-medium text-[#0F172A]">Tindakan Aktif (Tersedia di Form Dokter)</span>
                    </label>

                    <div class="pt-3 border-t border-[#E2E8F0] flex items-center justify-end gap-2.5">
                        <button type="button" wire:click="tutupModalTindakan" class="px-4 py-2 rounded-lg border border-[#E2E8F0] bg-white text-[#475569] text-xs font-medium cursor-pointer">
                            Batal
                        </button>
                        <button type="submit" class="px-4 py-2 rounded-lg bg-[#0F766E] hover:bg-[#115E59] text-white text-xs font-semibold cursor-pointer">
                            Simpan Tindakan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
