<div class="space-y-6">
    <!-- TOP BAR -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-[#E2E8F0]/60">
        <div>
            <h1 class="text-[28px] font-semibold text-[#0F172A] tracking-tight">Master Pasien &amp; Asuransi</h1>
            <p class="text-xs text-[#475569] mt-0.5">Kelola data induk pasien, nomor rekam medis, polis asuransi, dan ringkasan riwayat kunjungan</p>
        </div>
        <button type="button"
            wire:click="bukaModalTambah"
            class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-lg bg-[#0F766E] hover:bg-[#115E59] text-white text-xs font-semibold transition-colors shadow-xs cursor-pointer shrink-0">
            <span class="material-symbols-outlined text-[18px]">person_add</span>
            <span>Tambah Pasien</span>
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

    <!-- FILTER & TABLE CARD -->
    <section class="bg-white border border-[#E2E8F0] rounded-xl shadow-sm overflow-hidden">
        <div class="p-5 border-b border-[#E2E8F0] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="relative flex-1 max-w-md">
                <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-[#475569] material-symbols-outlined text-[19px] pointer-events-none">search</span>
                <input type="text"
                    wire:model.live.debounce.300ms="search"
                    placeholder="Cari nama pasien, No. RM, atau NIK..."
                    class="w-full pl-10 pr-4 py-2.5 rounded-lg bg-white border border-[#E2E8F0] text-[#0F172A] text-[13px] focus:border-[#0F766E] focus:ring-1 focus:ring-[#0F766E] focus:outline-none">
            </div>
            <span class="text-xs text-[#475569] font-medium bg-[#F8FAFC] border border-[#E2E8F0] px-3 py-1 rounded-full tabular-nums self-start sm:self-auto">
                Total: {{ $pasiens->total() }} Pasien
            </span>
        </div>

        <div class="w-full overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-[#E2E8F0] bg-[#F8FAFC] text-[#475569] text-xs font-semibold">
                        <th class="py-3.5 px-6">No. RM &amp; Pasien</th>
                        <th class="py-3.5 px-6">NIK / Tgl. Lahir</th>
                        <th class="py-3.5 px-6">Kontak &amp; Alamat</th>
                        <th class="py-3.5 px-6">Polis Asuransi</th>
                        <th class="py-3.5 px-6 text-center">Kunjungan</th>
                        <th class="py-3.5 px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E2E8F0] text-[13px]">
                    @forelse($pasiens as $pasien)
                        <tr class="hover:bg-[#F8FAFC] transition-colors">
                            <td class="py-4 px-6">
                                <div class="font-semibold text-[#0F172A]">{{ $pasien->nama }}</div>
                                <div class="text-xs font-mono text-[#0F766E] mt-0.5">{{ $pasien->no_rm }}</div>
                            </td>
                            <td class="py-4 px-6">
                                <div class="font-mono text-xs text-[#0F172A] tabular-nums">{{ $pasien->nomor_identitas }}</div>
                                <div class="text-xs text-[#64748B] tabular-nums mt-0.5">
                                    {{ $pasien->tanggal_lahir?->format('d/m/Y') ?? '-' }}
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <div class="text-xs font-medium text-[#0F172A] tabular-nums">{{ $pasien->no_telepon }}</div>
                                <div class="text-xs text-[#64748B] max-w-xs truncate mt-0.5">{{ $pasien->alamat }}</div>
                            </td>
                            <td class="py-4 px-6">
                                @if($pasien->asuransiPasiens->isNotEmpty())
                                    <div class="flex flex-col gap-1">
                                        @foreach($pasien->asuransiPasiens->sortBy('prioritas') as $asuransi)
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-[#F0FDFA] text-[#0F766E] border border-[#0F766E]/20 w-fit">
                                                <span>P{{ $asuransi->prioritas }}:</span>
                                                <span>{{ $asuransi->perusahaanAsuransi?->nama }}</span>
                                                <span class="font-mono text-[#475569]">({{ $asuransi->nomor_polis }})</span>
                                            </span>
                                        @endforeach
                                    </div>
                                @else
                                    <span class="text-xs text-[#94A3B8] italic">Umum / Mandiri</span>
                                @endif
                            </td>
                            <td class="py-4 px-6 text-center">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-[#F1F5F9] text-[#0F172A] tabular-nums">
                                    {{ $pasien->pendaftarans_count }}
                                </span>
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex items-center justify-end gap-1.5">
                                    <button type="button"
                                        wire:click="bukaModalAsuransi({{ $pasien->id }})"
                                        title="Kelola Polis Asuransi"
                                        class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg border border-[#0F766E]/30 bg-[#F0FDFA] hover:bg-[#CCFBF1] text-[#0F766E] text-xs font-medium transition-colors cursor-pointer">
                                        <span class="material-symbols-outlined text-[15px]">health_and_safety</span>
                                        <span>Polis</span>
                                    </button>
                                    <button type="button"
                                        wire:click="bukaModalRiwayat({{ $pasien->id }})"
                                        title="Riwayat Kunjungan"
                                        class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg border border-[#E2E8F0] bg-white hover:bg-[#F8FAFC] text-[#475569] text-xs font-medium transition-colors cursor-pointer">
                                        <span class="material-symbols-outlined text-[15px]">history</span>
                                        <span>Riwayat</span>
                                    </button>
                                    <button type="button"
                                        wire:click="bukaModalEdit({{ $pasien->id }})"
                                        title="Edit Pasien"
                                        class="p-1.5 rounded-lg border border-[#E2E8F0] bg-white hover:bg-[#F0FDFA] hover:border-[#0F766E]/40 text-[#475569] hover:text-[#0F766E] transition-colors cursor-pointer">
                                        <span class="material-symbols-outlined text-[16px]">edit</span>
                                    </button>
                                    <button type="button"
                                        wire:click="hapusPasien({{ $pasien->id }})"
                                        wire:confirm="Yakin ingin menghapus pasien {{ $pasien->nama }}?"
                                        title="Hapus Pasien"
                                        class="p-1.5 rounded-lg border border-[#E2E8F0] bg-white hover:bg-[#FFF1F2] hover:border-[#FECDD3] text-[#475569] hover:text-[#BE123C] transition-colors cursor-pointer">
                                        <span class="material-symbols-outlined text-[16px]">delete</span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-[#64748B]">
                                <p class="font-medium text-[#0F172A] text-sm">Data pasien tidak ditemukan</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($pasiens->hasPages())
            <div class="p-4 border-t border-[#E2E8F0] bg-[#F8FAFC]">
                {{ $pasiens->links() }}
            </div>
        @endif
    </section>

    <!-- MODAL TAMBAH / EDIT PASIEN -->
    @if($showModalPasien)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/45 p-4">
            <div class="bg-white border border-[#E2E8F0] rounded-2xl p-6 shadow-2xl max-w-lg w-full space-y-5">
                <div class="flex items-center justify-between pb-3 border-b border-[#E2E8F0]">
                    <h2 class="font-semibold text-[#0F172A] text-lg">
                        {{ $editingPasienId ? 'Edit Data Pasien' : 'Tambah Pasien Baru' }}
                    </h2>
                    <button type="button" wire:click="tutupModalPasien" class="text-[#475569] hover:text-[#0F172A] p-1 rounded-lg cursor-pointer">
                        <span class="material-symbols-outlined text-[20px]">close</span>
                    </button>
                </div>

                <form wire:submit="simpanPasien" class="space-y-4">
                    @if($editingPasienId)
                        <div class="px-3.5 py-2 rounded-lg bg-[#F8FAFC] border border-[#E2E8F0] text-xs text-[#475569]">
                            No. Rekam Medis: <strong class="font-mono text-[#0F766E]">{{ $no_rm }}</strong>
                        </div>
                    @endif

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <label class="block">
                            <span class="block text-xs font-medium text-[#0F172A] mb-1">NIK (16 Digit) *</span>
                            <input type="text" wire:model="nomor_identitas" maxlength="20" class="w-full px-3.5 py-2 rounded-lg border border-[#E2E8F0] text-[13px] focus:border-[#0F766E] focus:ring-1 focus:ring-[#0F766E] focus:outline-none">
                            @error('nomor_identitas') <span class="text-xs text-[#BE123C] mt-1 block">{{ $message }}</span> @enderror
                        </label>

                        <label class="block">
                            <span class="block text-xs font-medium text-[#0F172A] mb-1">Nama Lengkap *</span>
                            <input type="text" wire:model="nama" class="w-full px-3.5 py-2 rounded-lg border border-[#E2E8F0] text-[13px] focus:border-[#0F766E] focus:ring-1 focus:ring-[#0F766E] focus:outline-none">
                            @error('nama') <span class="text-xs text-[#BE123C] mt-1 block">{{ $message }}</span> @enderror
                        </label>

                        <label class="block">
                            <span class="block text-xs font-medium text-[#0F172A] mb-1">Tanggal Lahir *</span>
                            <input type="date" wire:model="tanggal_lahir" class="w-full px-3.5 py-2 rounded-lg border border-[#E2E8F0] text-[13px] focus:border-[#0F766E] focus:ring-1 focus:ring-[#0F766E] focus:outline-none">
                            @error('tanggal_lahir') <span class="text-xs text-[#BE123C] mt-1 block">{{ $message }}</span> @enderror
                        </label>

                        <label class="block">
                            <span class="block text-xs font-medium text-[#0F172A] mb-1">No. Telepon *</span>
                            <input type="text" wire:model="no_telepon" class="w-full px-3.5 py-2 rounded-lg border border-[#E2E8F0] text-[13px] focus:border-[#0F766E] focus:ring-1 focus:ring-[#0F766E] focus:outline-none">
                            @error('no_telepon') <span class="text-xs text-[#BE123C] mt-1 block">{{ $message }}</span> @enderror
                        </label>
                    </div>

                    <label class="block">
                        <span class="block text-xs font-medium text-[#0F172A] mb-1">Alamat Domisili *</span>
                        <textarea rows="2" wire:model="alamat" class="w-full px-3.5 py-2 rounded-lg border border-[#E2E8F0] text-[13px] focus:border-[#0F766E] focus:ring-1 focus:ring-[#0F766E] focus:outline-none"></textarea>
                        @error('alamat') <span class="text-xs text-[#BE123C] mt-1 block">{{ $message }}</span> @enderror
                    </label>

                    <div class="pt-3 border-t border-[#E2E8F0] flex items-center justify-end gap-2.5">
                        <button type="button" wire:click="tutupModalPasien" class="px-4 py-2 rounded-lg border border-[#E2E8F0] bg-white hover:bg-[#F8FAFC] text-[#475569] text-xs font-medium cursor-pointer">
                            Batal
                        </button>
                        <button type="submit" class="px-4 py-2 rounded-lg bg-[#0F766E] hover:bg-[#115E59] text-white text-xs font-semibold cursor-pointer">
                            Simpan Data
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- MODAL KELOLA POLIS ASURANSI -->
    @if($showModalAsuransi && $selectedPasien)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/45 p-4">
            <div class="bg-white border border-[#E2E8F0] rounded-2xl p-6 shadow-2xl max-w-lg w-full space-y-5">
                <div class="flex items-center justify-between pb-3 border-b border-[#E2E8F0]">
                    <div>
                        <h2 class="font-semibold text-[#0F172A] text-lg">Polis Asuransi Pasien</h2>
                        <p class="text-xs text-[#475569]">{{ $selectedPasien->nama }} ({{ $selectedPasien->no_rm }})</p>
                    </div>
                    <button type="button" wire:click="tutupModalAsuransi" class="text-[#475569] hover:text-[#0F172A] p-1 rounded-lg cursor-pointer">
                        <span class="material-symbols-outlined text-[20px]">close</span>
                    </button>
                </div>

                <!-- Daftar Polis Terdaftar -->
                <div class="space-y-2">
                    <span class="text-xs font-semibold text-[#475569] block">Polis Terdaftar (Maks. 2)</span>
                    @forelse($selectedPasien->asuransiPasiens->sortBy('prioritas') as $polis)
                        <div class="flex items-center justify-between gap-3 p-3 rounded-lg bg-[#F8FAFC] border border-[#E2E8F0]">
                            <div>
                                <div class="text-xs font-semibold text-[#0F172A]">
                                    {{ $polis->perusahaanAsuransi?->nama }}
                                    <span class="ml-1 px-2 py-0.5 rounded-full text-[10px] bg-[#F0FDFA] text-[#0F766E] border border-[#0F766E]/20">Prioritas {{ $polis->prioritas }}</span>
                                </div>
                                <div class="text-xs font-mono text-[#475569] mt-0.5">No. Polis: {{ $polis->nomor_polis }}</div>
                            </div>
                            <button type="button"
                                wire:click="hapusPolis({{ $polis->id }})"
                                wire:confirm="Hapus polis {{ $polis->nomor_polis }}?"
                                class="px-2.5 py-1.5 rounded-lg border border-[#FECDD3] bg-white hover:bg-[#FFF1F2] text-[#BE123C] text-xs font-medium cursor-pointer">
                                Hapus
                            </button>
                        </div>
                    @empty
                        <p class="text-xs text-[#64748B] italic p-3 rounded-lg border border-dashed border-[#E2E8F0]">Belum ada polis asuransi terdaftar.</p>
                    @endforelse
                </div>

                <!-- Form Tambah Polis -->
                <form wire:submit="tambahPolis" class="pt-4 border-t border-[#E2E8F0] space-y-3">
                    <span class="text-xs font-semibold text-[#0F172A] block">Tambah Polis Baru</span>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <label class="block sm:col-span-2">
                            <span class="block text-xs font-medium text-[#475569] mb-1">Perusahaan Asuransi *</span>
                            <select wire:model="perusahaan_asuransi_id" class="w-full px-3 py-2 rounded-lg border border-[#E2E8F0] text-xs focus:border-[#0F766E] focus:ring-1 focus:ring-[#0F766E] focus:outline-none">
                                <option value="">-- Pilih Perusahaan --</option>
                                @foreach($perusahaanAsuransis as $perusahaan)
                                    <option value="{{ $perusahaan->id }}">{{ $perusahaan->nama }} ({{ $perusahaan->kode_asuransi }})</option>
                                @endforeach
                            </select>
                            @error('perusahaan_asuransi_id') <span class="text-xs text-[#BE123C] mt-1 block">{{ $message }}</span> @enderror
                        </label>

                        <label class="block">
                            <span class="block text-xs font-medium text-[#475569] mb-1">Nomor Polis *</span>
                            <input type="text" wire:model="nomor_polis" placeholder="Nomor kartu/polis" class="w-full px-3 py-2 rounded-lg border border-[#E2E8F0] text-xs font-mono focus:border-[#0F766E] focus:ring-1 focus:ring-[#0F766E] focus:outline-none">
                            @error('nomor_polis') <span class="text-xs text-[#BE123C] mt-1 block">{{ $message }}</span> @enderror
                        </label>

                        <label class="block">
                            <span class="block text-xs font-medium text-[#475569] mb-1">Prioritas *</span>
                            <select wire:model="prioritas" class="w-full px-3 py-2 rounded-lg border border-[#E2E8F0] text-xs focus:border-[#0F766E] focus:ring-1 focus:ring-[#0F766E] focus:outline-none">
                                <option value="1">1 (Utama / Primer)</option>
                                <option value="2">2 (Sekunder)</option>
                            </select>
                            @error('prioritas') <span class="text-xs text-[#BE123C] mt-1 block">{{ $message }}</span> @enderror
                        </label>
                    </div>

                    <div class="pt-2 flex items-center justify-end gap-2">
                        <button type="button" wire:click="tutupModalAsuransi" class="px-4 py-2 rounded-lg border border-[#E2E8F0] bg-white text-[#475569] text-xs font-medium cursor-pointer">
                            Tutup
                        </button>
                        <button type="submit" class="px-4 py-2 rounded-lg bg-[#0F766E] hover:bg-[#115E59] text-white text-xs font-semibold cursor-pointer">
                            Tambah Polis
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- MODAL RINGKASAN RIWAYAT KUNJUNGAN -->
    @if($showModalRiwayat && $riwayatPasien)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/45 p-4">
            <div class="bg-white border border-[#E2E8F0] rounded-2xl p-6 shadow-2xl max-w-2xl w-full space-y-5 max-h-[85vh] flex flex-col">
                <div class="flex items-center justify-between pb-3 border-b border-[#E2E8F0] shrink-0">
                    <div>
                        <h2 class="font-semibold text-[#0F172A] text-lg">Ringkasan Riwayat Kunjungan</h2>
                        <p class="text-xs text-[#475569]">{{ $riwayatPasien->nama }} ({{ $riwayatPasien->no_rm }})</p>
                    </div>
                    <button type="button" wire:click="tutupModalRiwayat" class="text-[#475569] hover:text-[#0F172A] p-1 rounded-lg cursor-pointer">
                        <span class="material-symbols-outlined text-[20px]">close</span>
                    </button>
                </div>

                <div class="overflow-y-auto space-y-3 pr-1">
                    @forelse($riwayatPasien->pendaftarans as $kunjungan)
                        <div class="p-4 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0] space-y-2 text-xs">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div class="font-semibold text-[#0F172A] tabular-nums">
                                    {{ $kunjungan->tanggal_daftar?->format('d/m/Y') }} &bull; Antrean #{{ $kunjungan->nomor_antrean }}
                                </div>
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-medium capitalize
                                    {{ $kunjungan->status === 'selesai' ? 'bg-[#ECFDF5] text-[#047857]' : ($kunjungan->status === 'terdaftar' ? 'bg-[#F0FDFA] text-[#0F766E]' : 'bg-[#FFF1F2] text-[#BE123C]') }}">
                                    {{ $kunjungan->status }}
                                </span>
                            </div>
                            <div class="text-[#475569]">
                                Dokter: <span class="font-medium text-[#0F172A]">{{ $kunjungan->dokter?->nama ?? '-' }}</span>
                            </div>
                            @if($kunjungan->pemeriksaan)
                                <div class="text-[#475569]">
                                    Diagnosis:
                                    @forelse($kunjungan->pemeriksaan->diagnosisPemeriksaans as $diag)
                                        <span class="inline-block px-2 py-0.5 rounded bg-white border border-[#E2E8F0] text-[#0F172A] mr-1">
                                            [{{ $diag->katalogDiagnosis?->kode_icd }}] {{ $diag->katalogDiagnosis?->nama_diagnosis }}
                                        </span>
                                    @empty
                                        <span>-</span>
                                    @endforelse
                                </div>
                            @endif
                            @if($kunjungan->pembayaran)
                                <div class="flex items-center justify-between pt-2 border-t border-[#E2E8F0] text-[#475569]">
                                    <span>Total Tagihan: <strong class="text-[#0F172A] tabular-nums">Rp {{ number_format($kunjungan->pembayaran->total_biaya, 0, ',', '.') }}</strong></span>
                                    <span class="uppercase font-semibold {{ $kunjungan->pembayaran->status === 'lunas' ? 'text-[#047857]' : 'text-[#B45309]' }}">
                                        {{ str_replace('_', ' ', $kunjungan->pembayaran->status) }}
                                    </span>
                                </div>
                            @endif
                        </div>
                    @empty
                        <p class="text-xs text-[#64748B] text-center py-8">Pasien ini belum memiliki riwayat kunjungan.</p>
                    @endforelse
                </div>
            </div>
        </div>
    @endif
</div>
