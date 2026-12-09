<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-2 border-b border-[#E2E8F0]/60">
        <h1 class="text-[28px] font-semibold text-[#0F172A] tracking-tight">Antrean Hari Ini</h1>
        <div class="flex items-center gap-3">
            <div class="relative flex items-center">
                <span class="absolute left-3 text-[#475569] material-symbols-outlined text-[18px] pointer-events-none">calendar_month</span>
                <input type="date" wire:model.live="tanggal" aria-label="Pilih tanggal antrean" class="pl-9 pr-3 py-2 rounded-lg bg-white border border-[#E2E8F0] text-[#0F172A] text-[13px] focus:border-[#0F766E] focus:ring-1 focus:ring-[#0F766E] focus:outline-none transition-colors">
            </div>
            <a href="{{ route('admin.pendaftaran') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-[#0F766E] hover:bg-[#115E59] text-white font-medium text-[13px] transition-colors shadow-sm shrink-0">
                <span class="material-symbols-outlined text-[18px]">add</span>
                <span>Pendaftaran Baru</span>
            </a>
        </div>
    </div>

    <!-- 4 KPI CARDS -->
    <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <article class="bg-white border border-[#E2E8F0] rounded-xl p-5 shadow-sm flex flex-col justify-between">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-medium text-[#475569]">Menunggu Periksa</span>
                <div class="w-8 h-8 rounded-lg bg-[#F1F5F9] flex items-center justify-center text-[#475569]">
                    <span class="material-symbols-outlined text-[18px]">hourglass_empty</span>
                </div>
            </div>
            <div class="flex items-baseline justify-between">
                <span class="text-[40px] text-[#0F172A] tabular-nums font-bold leading-none">{{ $totalTerdaftar ?? ($menunggu ?? 0) }}</span>
                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-[#F1F5F9] text-[#475569]">Terdaftar</span>
            </div>
        </article>

        <article class="bg-white border border-[#E2E8F0] rounded-xl p-5 shadow-sm flex flex-col justify-between">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-medium text-[#475569]">Dokter Bertugas</span>
                <div class="w-8 h-8 rounded-lg bg-[#F0FDFA] flex items-center justify-center text-[#0F766E]">
                    <span class="material-symbols-outlined text-[18px]">stethoscope</span>
                </div>
            </div>
            <div class="flex items-baseline justify-between">
                <span class="text-[40px] text-[#0F172A] tabular-nums font-bold leading-none">{{ $dokterBertugas ?? 0 }}</span>
                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-[#ECFDF5] text-[#047857]">Hadir</span>
            </div>
        </article>

        <article class="bg-white border border-[#E2E8F0] rounded-xl p-5 shadow-sm flex flex-col justify-between">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-medium text-[#475569]">Selesai</span>
                <div class="w-8 h-8 rounded-lg bg-[#ECFDF5] flex items-center justify-center text-[#047857]">
                    <span class="material-symbols-outlined text-[18px]">check_circle</span>
                </div>
            </div>
            <div class="flex items-baseline justify-between">
                <span class="text-[40px] text-[#0F172A] tabular-nums font-bold leading-none">{{ $totalSelesai ?? ($selesai ?? 0) }}</span>
                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-[#ECFDF5] text-[#047857]">Selesai</span>
            </div>
        </article>

        <article class="bg-white border border-[#E2E8F0] rounded-xl p-5 shadow-sm flex flex-col justify-between">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-medium text-[#475569]">Dibatalkan</span>
                <div class="w-8 h-8 rounded-lg bg-[#FFF1F2] flex items-center justify-center text-[#BE123C]">
                    <span class="material-symbols-outlined text-[18px]">cancel</span>
                </div>
            </div>
            <div class="flex items-baseline justify-between">
                <span class="text-[40px] text-[#0F172A] tabular-nums font-bold leading-none">{{ $totalDibatalkan ?? ($dibatalkan ?? 0) }}</span>
                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-[#FFF1F2] text-[#BE123C]">Dibatalkan</span>
            </div>
        </article>
    </section>

    <!-- DATA TABLE CARD -->
    <section class="bg-white border border-[#E2E8F0] rounded-xl shadow-sm overflow-hidden">
        <div class="p-5 border-b border-[#E2E8F0] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <h2 class="text-[22px] font-semibold text-[#0F172A]">Daftar Antrean Harian</h2>
            <span class="text-xs text-[#475569] font-medium bg-[#F8FAFC] border border-[#E2E8F0] px-3 py-1 rounded-full">
                Total: {{ $antreans->count() }} Pendaftaran
            </span>
        </div>
        <div class="w-full overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-[#E2E8F0] bg-[#F8FAFC] text-[#475569] text-xs font-semibold">
                        <th class="py-4 px-6">No. Antrean</th>
                        <th class="py-4 px-6">Pasien</th>
                        <th class="py-4 px-6">Dokter Tujuan</th>
                        <th class="py-4 px-6">Status</th>
                        <th class="py-4 px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E2E8F0] text-[14px]">
                    @forelse($antreans as $item)
                        <tr class="hover:bg-[#F8FAFC] transition-colors">
                            <td class="py-4 px-6">
                                <span class="inline-flex items-center justify-center min-w-9 h-9 px-2.5 rounded-lg bg-[#F0FDFA] text-[#0F766E] font-bold text-sm border border-[#0F766E]/20">
                                    #{{ $item->nomor_antrean }}
                                </span>
                            </td>
                            <td class="py-4 px-6">
                                <div class="font-medium text-[#0F172A]">{{ $item->pasien->nama }}</div>
                                <div class="text-xs text-[#64748B] flex items-center gap-1.5 mt-0.5">
                                    <span>RM: {{ $item->pasien->no_rm }}</span>
                                    <span>•</span>
                                    <span>NIK: {{ $item->pasien->nomor_identitas }}</span>
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <div class="font-medium text-[#0F172A]">{{ $item->dokter->nama }}</div>
                                <div class="text-xs text-[#64748B]">{{ $item->dokter->spesialis }}</div>
                            </td>
                            <td class="py-4 px-6">
                                @if($item->status === 'terdaftar')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-[#F1F5F9] text-[#475569]">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#0F766E] animate-pulse"></span>
                                        Terdaftar
                                    </span>
                                @elseif($item->status === 'selesai')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-[#ECFDF5] text-[#047857]">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#047857]"></span>
                                        Selesai
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-[#FFF1F2] text-[#BE123C]">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#BE123C]"></span>
                                        Dibatalkan
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-6 text-right">
                                @if($item->status === 'terdaftar')
                                    <button type="button"
                                        wire:click="batalkanPendaftaran({{ $item->id }})"
                                        wire:confirm="Yakin ingin membatalkan pendaftaran antrean ini?"
                                        class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg border border-[#FECDD3] bg-white hover:bg-[#FFF1F2] text-[#BE123C] text-xs font-medium transition-colors cursor-pointer">
                                        <span class="material-symbols-outlined text-[16px]">cancel</span>
                                        <span>Batalkan</span>
                                    </button>
                                @else
                                    <span class="text-xs text-[#94A3B8]">—</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-[#64748B]">
                                <div class="w-12 h-12 mx-auto mb-3 rounded-full bg-[#F1F5F9] text-[#94A3B8] flex items-center justify-center">
                                    <span class="material-symbols-outlined text-[24px]">inbox</span>
                                </div>
                                <p class="font-medium text-[#0F172A] text-sm">Belum ada antrean pendaftaran pada tanggal ini</p>
                                <p class="text-xs text-[#64748B] mt-1">Gunakan tombol "+ Pendaftaran Baru" untuk mendaftarkan pasien.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
