<div class="space-y-6">
    <!-- TOP BAR -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-2 border-b border-[#E2E8F0]/60">
        <div>
            <h1 class="text-[28px] font-semibold text-[#0F172A] tracking-tight">Antrean Pasien</h1>
            <p class="text-xs text-[#475569] mt-0.5">
                Daftar antrean dan riwayat pemeriksaan
                (<span class="font-medium text-[#0F172A] tabular-nums">{{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }}</span>
                @if($startDate !== $endDate)
                    &ndash; <span class="font-medium text-[#0F172A] tabular-nums">{{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}</span>
                @endif)
            </p>
        </div>

        <a href="{{ route('dokter.riwayat-pasien') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg border border-[#E2E8F0] bg-white hover:bg-[#F8FAFC] text-[#0F172A] font-medium text-[13px] transition-colors shrink-0">
            <span class="material-symbols-outlined text-[18px] text-[#0F766E]">folder_shared</span>
            <span>Semua Riwayat Pasien</span>
        </a>
    </div>

    <!-- FILTER TOOLBAR -->
    <section class="bg-white border border-[#E2E8F0] rounded-xl p-4 shadow-sm">
        <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2">
                <span class="text-xs font-semibold text-[#475569] mr-1">Rentang:</span>
                @foreach(['hari_ini' => 'Hari Ini', 'minggu_ini' => 'Minggu Ini', 'bulan_ini' => 'Bulan Ini', 'kustom' => 'Kustom'] as $key => $label)
                    <button type="button"
                        wire:click="setPresetRentang('{{ $key }}')"
                        class="px-3 py-1.5 rounded-lg text-xs font-medium border transition-colors cursor-pointer {{ $presetRentang === $key ? 'bg-[#0F766E] text-white border-[#0F766E]' : 'bg-[#F8FAFC] text-[#475569] border-[#E2E8F0] hover:bg-[#F1F5F9]' }}">
                        {{ $label }}
                    </button>
                @endforeach

                @if($presetRentang === 'hari_ini')
                    <div class="relative flex items-center ml-1">
                        <span class="absolute left-3 text-[#475569] material-symbols-outlined text-[16px] pointer-events-none">calendar_month</span>
                        <input
                            type="date"
                            wire:model.live="tanggal"
                            aria-label="Pilih tanggal antrean"
                            class="pl-8 pr-2.5 py-1.5 rounded-lg bg-white border border-[#E2E8F0] text-[#0F172A] text-xs focus:border-[#0F766E] focus:outline-none"
                        >
                    </div>
                @elseif($presetRentang === 'kustom')
                    <div class="flex flex-wrap items-center gap-2 ml-1">
                        <input type="date" wire:model.live="tanggalMulai" aria-label="Tanggal mulai" class="px-2.5 py-1.5 rounded-lg bg-white border border-[#E2E8F0] text-[#0F172A] text-xs focus:border-[#0F766E] focus:outline-none">
                        <span class="text-xs text-[#64748B]">s/d</span>
                        <input type="date" wire:model.live="tanggalSelesai" aria-label="Tanggal selesai" class="px-2.5 py-1.5 rounded-lg bg-white border border-[#E2E8F0] text-[#0F172A] text-xs focus:border-[#0F766E] focus:outline-none">
                    </div>
                @endif
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <select wire:model.live="filterStatus" aria-label="Filter status antrean dokter" class="px-3 py-1.5 rounded-lg bg-white border border-[#E2E8F0] text-xs text-[#0F172A] focus:border-[#0F766E] focus:outline-none">
                    <option value="semua">Semua Status</option>
                    <option value="terdaftar">Menunggu Diperiksa</option>
                    <option value="selesai">Sudah Diperiksa</option>
                    <option value="pindahan">Pasien Pindahan</option>
                    <option value="dibatalkan">Dibatalkan</option>
                </select>

                <div class="relative min-w-[220px] flex-1 sm:flex-initial">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-[#475569] material-symbols-outlined text-[16px] pointer-events-none">search</span>
                    <input type="text"
                        wire:model.live.debounce.300ms="search"
                        placeholder="Cari nama / No. RM / NIK..."
                        class="w-full pl-8 pr-3 py-1.5 rounded-lg bg-white border border-[#E2E8F0] text-xs text-[#0F172A] focus:border-[#0F766E] focus:outline-none">
                </div>

                @if($filterStatus !== 'semua' || $search !== '' || $presetRentang !== 'hari_ini')
                    <button type="button" wire:click="resetFilter" class="px-2.5 py-1.5 rounded-lg border border-[#E2E8F0] bg-[#F8FAFC] hover:bg-[#F1F5F9] text-xs font-medium text-[#475569] cursor-pointer">
                        Reset
                    </button>
                @endif
            </div>
        </div>
    </section>

    <!-- 4 MINIMALIST KPI CARDS -->
    <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <article class="bg-white border border-[#E2E8F0] rounded-xl p-5 shadow-sm flex flex-col justify-between">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-medium text-[#475569]">Menunggu Periksa</span>
                <div class="w-8 h-8 rounded-lg bg-[#F1F5F9] flex items-center justify-center text-[#475569]">
                    <span class="material-symbols-outlined text-[18px]">hourglass_empty</span>
                </div>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-[40px] text-[#0F172A] tabular-nums font-bold leading-none">{{ $totalTerdaftar ?? 0 }}</span>
                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-[#F1F5F9] text-[#475569]">Terdaftar</span>
            </div>
        </article>

        <article class="bg-white border border-[#E2E8F0] rounded-xl p-5 shadow-sm flex flex-col justify-between">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-medium text-[#475569]">Selesai Diperiksa</span>
                <div class="w-8 h-8 rounded-lg bg-[#ECFDF5] flex items-center justify-center text-[#047857]">
                    <span class="material-symbols-outlined text-[18px]">task_alt</span>
                </div>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-[40px] text-[#0F172A] tabular-nums font-bold leading-none">{{ $totalSelesai ?? 0 }}</span>
                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-[#ECFDF5] text-[#047857]">Selesai</span>
            </div>
        </article>

        <article class="bg-white border border-[#0F766E]/30 rounded-xl p-5 shadow-sm flex flex-col justify-between ring-1 ring-[#0F766E]/10">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs text-[#0F766E] font-semibold">Pasien Pindahan</span>
                <div class="w-8 h-8 rounded-lg bg-[#F0FDFA] flex items-center justify-center text-[#0F766E]">
                    <span class="material-symbols-outlined text-[18px]">sync_alt</span>
                </div>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-[40px] text-[#0F766E] tabular-nums font-bold leading-none">{{ $totalPindahan ?? 0 }}</span>
                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-[#F0FDFA] text-[#0F766E] border border-[#0F766E]/20">Dialihkan</span>
            </div>
        </article>

        <article class="bg-white border border-[#E2E8F0] rounded-xl p-5 shadow-sm flex flex-col justify-between">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-medium text-[#475569]">Dibatalkan</span>
                <div class="w-8 h-8 rounded-lg bg-[#FFF1F2] flex items-center justify-center text-[#BE123C]">
                    <span class="material-symbols-outlined text-[18px]">block</span>
                </div>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-[40px] text-[#0F172A] tabular-nums font-bold leading-none">{{ $totalDibatalkan ?? 0 }}</span>
                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-[#FFF1F2] text-[#BE123C]">Dibatalkan</span>
            </div>
        </article>
    </section>

    <!-- MAIN CARD — TABEL ANTREAN PASIEN -->
    <section class="bg-white border border-[#E2E8F0] rounded-xl shadow-sm overflow-hidden">
        <div class="p-5 border-b border-[#E2E8F0] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <h2 class="text-[22px] font-semibold text-[#0F172A]">Daftar Antrean</h2>
            <span class="text-xs text-[#475569] font-medium bg-[#F8FAFC] border border-[#E2E8F0] px-3 py-1 rounded-full tabular-nums self-start sm:self-auto">
                {{ $antreans->count() }} Pasien
            </span>
        </div>

        <div class="w-full overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-[#E2E8F0] bg-[#F8FAFC] text-[#475569] text-xs font-semibold">
                        <th class="py-4 px-5 w-32 whitespace-nowrap">No. Antrean</th>
                        <th class="py-4 px-5">Pasien</th>
                        <th class="py-4 px-5">Jaminan</th>
                        <th class="py-4 px-5">Keterangan</th>
                        <th class="py-4 px-5">Status</th>
                        <th class="py-4 px-5 text-right min-w-[180px] whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E2E8F0] text-[15px]">
                    @forelse($antreans as $item)
                        <tr class="hover:bg-[#F8FAFC] transition-colors">
                            <td class="py-4 px-5 whitespace-nowrap">
                                <span class="inline-flex items-center justify-center min-w-9 h-9 px-2.5 rounded-lg bg-[#F0FDFA] text-[#0F766E] font-bold text-sm tabular-nums border border-[#0F766E]/20">
                                    #{{ $item->nomor_antrean }}
                                </span>
                                @if($startDate !== $endDate)
                                    <div class="text-[11px] text-[#64748B] tabular-nums mt-1">
                                        {{ $item->tanggal_daftar?->format('d/m/Y') }}
                                    </div>
                                @endif
                            </td>

                            <td class="py-4 px-5">
                                <div class="font-medium text-[#0F172A]">{{ $item->pasien->nama }}</div>
                                <div class="text-xs text-[#64748B] tabular-nums mt-0.5">RM: {{ $item->pasien->no_rm }}</div>
                            </td>

                            <td class="py-4 px-5">
                                @if($item->pasien->asuransiPasiens->isNotEmpty())
                                    <div class="flex flex-wrap gap-1.5">
                                        @foreach($item->pasien->asuransiPasiens as $asuransi)
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-medium bg-[#F1F5F9] text-[#475569]">
                                                {{ $asuransi->perusahaanAsuransi->nama }}
                                            </span>
                                        @endforeach
                                    </div>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-medium bg-[#F8FAFC] text-[#64748B] border border-[#E2E8F0]">
                                        Umum / Mandiri
                                    </span>
                                @endif
                            </td>

                            <td class="py-4 px-5">
                                @if($item->pemindahanDokters->isNotEmpty())
                                    @php $lastPindah = $item->pemindahanDokters->last(); @endphp
                                    <div class="flex flex-col items-start gap-1">
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium bg-[#F0FDFA] text-[#0F766E] border border-[#0F766E]/20">
                                            <span class="material-symbols-outlined text-[14px]">sync_alt</span>
                                            <span>Pindahan Dokter</span>
                                        </span>
                                        @if($lastPindah?->dokterAsal)
                                            <span class="text-xs text-[#64748B]">Pindahan dari {{ $lastPindah->dokterAsal->nama }}</span>
                                        @endif
                                    </div>
                                @else
                                    <span class="text-xs text-[#94A3B8]">&mdash;</span>
                                @endif
                            </td>

                            <td class="py-4 px-5 whitespace-nowrap">
                                @if($item->status === 'terdaftar')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-[#F1F5F9] text-[#475569]">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#0F766E] animate-pulse"></span>
                                        <span>Terdaftar</span>
                                    </span>
                                @elseif($item->status === 'sedang_diperiksa')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-[#F0FDFA] text-[#0F766E] border border-[#0F766E]/20">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#0F766E] animate-pulse"></span>
                                        <span>Sedang Diperiksa</span>
                                    </span>
                                @elseif($item->status === 'selesai')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-[#ECFDF5] text-[#047857]">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#047857]"></span>
                                        <span>Selesai</span>
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-[#FFF1F2] text-[#BE123C]">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#BE123C]"></span>
                                        <span>Dibatalkan</span>
                                    </span>
                                @endif
                            </td>

                            <td class="py-4 px-5 text-right whitespace-nowrap">
                                @if(in_array($item->status, ['terdaftar', 'sedang_diperiksa'], true))
                                    <a href="{{ route('dokter.periksa', $item->id) }}"
                                        class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2 rounded-lg bg-[#0F766E] hover:bg-[#115E59] text-white text-xs font-medium transition-colors shadow-xs">
                                        <span class="material-symbols-outlined text-[16px]">clinical_notes</span>
                                        <span>Panggil &amp; Periksa</span>
                                    </a>
                                @elseif($item->status === 'selesai')
                                    <a href="{{ route('dokter.riwayat', $item->id) }}"
                                        class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2 rounded-lg border border-[#E2E8F0] bg-white hover:bg-[#F0FDFA] hover:border-[#0F766E]/30 hover:text-[#0F766E] text-[#0F172A] text-xs font-medium transition-colors">
                                        <span class="material-symbols-outlined text-[16px] text-[#0F766E]">medical_information</span>
                                        <span>Lihat Rekam Medis</span>
                                    </a>
                                @else
                                    <span class="text-xs text-[#94A3B8]">&mdash;</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-[#64748B]">
                                <div class="w-12 h-12 mx-auto mb-3 rounded-full bg-[#F1F5F9] text-[#94A3B8] flex items-center justify-center">
                                    <span class="material-symbols-outlined text-[24px]">inbox</span>
                                </div>
                                <p class="font-medium text-[#0F172A] text-sm">Tidak ada antrean pasien yang cocok dengan filter</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
