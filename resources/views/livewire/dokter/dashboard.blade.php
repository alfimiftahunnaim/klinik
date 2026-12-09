<div class="space-y-6">
    <!-- TOP BAR -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-2 border-b border-[#E2E8F0]/60">
        <h1 class="text-[28px] font-semibold text-[#0F172A] tracking-tight">Antrean Pasien</h1>
        <div class="relative flex items-center shrink-0">
            <span class="absolute left-3.5 text-[#475569] material-symbols-outlined text-[18px] pointer-events-none">calendar_month</span>
            <input
                type="date"
                wire:model.live="tanggal"
                aria-label="Pilih tanggal antrean"
                class="pl-10 pr-3.5 py-2.5 rounded-lg bg-white border border-[#E2E8F0] text-[#0F172A] text-[13px] focus:border-[#0F766E] focus:ring-1 focus:ring-[#0F766E] focus:outline-none transition-colors"
            >
        </div>
    </div>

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
                        <th class="py-4 px-5 text-right min-w-[170px] whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E2E8F0] text-[15px]">
                    @forelse($antreans as $item)
                        <tr class="hover:bg-[#F8FAFC] transition-colors">
                            <td class="py-4 px-5 whitespace-nowrap">
                                <span class="inline-flex items-center justify-center min-w-9 h-9 px-2.5 rounded-lg bg-[#F0FDFA] text-[#0F766E] font-bold text-sm tabular-nums border border-[#0F766E]/20">
                                    #{{ $item->nomor_antrean }}
                                </span>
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
                                    <span class="text-xs text-[#94A3B8]">—</span>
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
                                        class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2 rounded-lg border border-[#E2E8F0] bg-white hover:bg-[#F8FAFC] text-[#0F172A] text-xs font-medium transition-colors">
                                        <span class="material-symbols-outlined text-[16px] text-[#475569]">visibility</span>
                                        <span>Detail / Revisi</span>
                                    </a>
                                @else
                                    <span class="text-xs text-[#94A3B8]">—</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-[#64748B]">
                                <div class="w-12 h-12 mx-auto mb-3 rounded-full bg-[#F1F5F9] text-[#94A3B8] flex items-center justify-center">
                                    <span class="material-symbols-outlined text-[24px]">inbox</span>
                                </div>
                                <p class="font-medium text-[#0F172A] text-sm">Belum ada antrean pasien pada tanggal ini</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
