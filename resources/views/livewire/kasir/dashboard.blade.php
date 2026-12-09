<div class="space-y-6">
    <!-- TOP BAR -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-2 border-b border-[#E2E8F0]/60">
        <h1 class="text-[28px] font-semibold text-[#0F172A] tracking-tight">Tagihan Kasir</h1>
        <div class="relative flex items-center shrink-0">
            <span class="absolute left-3.5 text-[#475569] material-symbols-outlined text-[18px] pointer-events-none">calendar_month</span>
            <input
                type="date"
                wire:model.live="tanggal"
                aria-label="Pilih tanggal transaksi"
                class="pl-10 pr-3.5 py-2.5 rounded-lg bg-white border border-[#E2E8F0] text-[#0F172A] text-[13px] focus:border-[#0F766E] focus:ring-1 focus:ring-[#0F766E] focus:outline-none transition-colors"
            >
        </div>
    </div>

    <!-- 4 MINIMALIST KPI CARDS -->
    <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 items-stretch">
        <article class="bg-white border border-[#E2E8F0] rounded-xl p-5 shadow-sm flex flex-col justify-between h-full">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-medium text-[#475569]">Siap Bayar</span>
                <div class="w-8 h-8 rounded-lg bg-[#F0FDFA] flex items-center justify-center text-[#0F766E]">
                    <span class="material-symbols-outlined text-[18px]">point_of_sale</span>
                </div>
            </div>
            <div class="flex items-center justify-between gap-2">
                <span class="text-[28px] text-[#0F172A] tabular-nums font-bold leading-none">{{ $antreanSiapBayar ?? 0 }}</span>
                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-[#F1F5F9] text-[#475569]">Menunggu</span>
            </div>
        </article>

        <article class="bg-white border border-[#E2E8F0] rounded-xl p-5 shadow-sm flex flex-col justify-between h-full">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-medium text-[#475569]">Pendapatan Lunas</span>
                <div class="w-8 h-8 rounded-lg bg-[#ECFDF5] flex items-center justify-center text-[#047857]">
                    <span class="material-symbols-outlined text-[18px]">payments</span>
                </div>
            </div>
            <div class="flex flex-wrap items-center justify-between gap-2">
                <span class="text-lg text-[#0F172A] tabular-nums font-bold leading-none">
                    Rp {{ number_format($totalPendapatanLunas ?? 0, 0, ',', '.') }}
                </span>
                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-[#ECFDF5] text-[#047857] shrink-0">Lunas</span>
            </div>
        </article>

        <article class="bg-white border border-[#E2E8F0] rounded-xl p-5 shadow-sm flex flex-col justify-between h-full">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-medium text-[#475569]">Klaim Asuransi Diajukan</span>
                <div class="w-8 h-8 rounded-lg bg-[#F0FDFA] flex items-center justify-center text-[#0F766E]">
                    <span class="material-symbols-outlined text-[18px]">health_and_safety</span>
                </div>
            </div>
            <div class="flex flex-wrap items-center justify-between gap-2">
                <span class="text-lg text-[#0F172A] tabular-nums font-bold leading-none">
                    Rp {{ number_format($totalKlaimDiajukan ?? 0, 0, ',', '.') }}
                </span>
                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-[#F0FDFA] text-[#0F766E] shrink-0">Diajukan</span>
            </div>
        </article>

        <article class="bg-white border border-[#E2E8F0] rounded-xl p-5 shadow-sm flex flex-col justify-between h-full">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-medium text-[#475569]">Tagihan Tertunda</span>
                <div class="w-8 h-8 rounded-lg bg-[#FFFBEB] flex items-center justify-center text-[#B45309]">
                    <span class="material-symbols-outlined text-[18px]">pending_actions</span>
                </div>
            </div>
            <div class="flex flex-wrap items-center justify-between gap-2">
                <span class="text-lg text-[#0F172A] tabular-nums font-bold leading-none">
                    Rp {{ number_format($totalTagihanTertunda ?? 0, 0, ',', '.') }}
                </span>
                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-[#FFFBEB] text-[#B45309] shrink-0">Belum Lunas</span>
            </div>
        </article>
    </section>

    <!-- MAIN CARD — TABEL KUNJUNGAN -->
    <section class="bg-white border border-[#E2E8F0] rounded-xl shadow-sm overflow-hidden">
        <div class="p-5 border-b border-[#E2E8F0] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <h2 class="text-[22px] font-semibold text-[#0F172A]">Tabel Kunjungan</h2>
            <span class="text-xs text-[#475569] font-medium bg-[#F8FAFC] border border-[#E2E8F0] px-3 py-1 rounded-full tabular-nums self-start sm:self-auto">
                {{ $kunjungans->count() }} Kunjungan
            </span>
        </div>

        <div class="w-full overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-[#E2E8F0] bg-[#F8FAFC] text-[#475569] text-xs font-semibold">
                        <th class="py-4 px-5">Pasien</th>
                        <th class="py-4 px-5">Dokter</th>
                        <th class="py-4 px-5 whitespace-nowrap">Status Resep</th>
                        <th class="py-4 px-5 whitespace-nowrap">Status Pembayaran</th>
                        <th class="py-4 px-5 whitespace-nowrap">Notifikasi</th>
                        <th class="py-4 px-5 whitespace-nowrap">Transaksi</th>
                        <th class="py-4 px-5 text-right whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E2E8F0] text-[15px]">
                    @forelse($kunjungans as $item)
                        @php
                            $resep = $item->pemeriksaan?->reseps?->first();
                            $pembayaran = $item->pembayaran;
                            $hasRevisi = $pembayaran && $pembayaran->revisiTagihans->isNotEmpty();
                        @endphp

                        <tr class="hover:bg-[#F8FAFC] transition-colors">
                            <td class="py-4 px-5">
                                <div class="flex items-center gap-3">
                                    <span class="inline-flex items-center justify-center min-w-9 h-9 px-2 rounded-lg bg-[#F0FDFA] text-[#0F766E] font-bold text-xs tabular-nums border border-[#0F766E]/20 shrink-0">
                                        #{{ $item->nomor_antrean }}
                                    </span>
                                    <div class="min-w-0">
                                        <div class="font-medium text-[#0F172A]">{{ $item->pasien->nama }}</div>
                                        <div class="text-xs text-[#64748B] tabular-nums mt-0.5">RM: {{ $item->pasien->no_rm }}</div>
                                    </div>
                                </div>
                            </td>

                            <td class="py-4 px-5">
                                <div class="font-medium text-[#0F172A]">{{ $item->dokter->nama }}</div>
                                <div class="text-xs text-[#64748B] mt-0.5">{{ $item->dokter->spesialis }}</div>
                            </td>

                            <td class="py-4 px-5 whitespace-nowrap">
                                @if($resep)
                                    @if($resep->status === 'ditebus')
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-[#ECFDF5] text-[#047857]">
                                            <span class="w-1.5 h-1.5 rounded-full bg-[#047857]"></span>
                                            <span>Ditebus</span>
                                        </span>
                                    @elseif($resep->status === 'dibuat')
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-[#FFFBEB] text-[#B45309] border border-[#FDE68A]">
                                            <span class="w-1.5 h-1.5 rounded-full bg-[#D97706] animate-pulse"></span>
                                            <span>Belum Ditebus</span>
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-[#FFF1F2] text-[#BE123C]">
                                            Hangus
                                        </span>
                                    @endif
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-[#F1F5F9] text-[#64748B]">
                                        Tanpa Resep
                                    </span>
                                @endif
                            </td>

                            <td class="py-4 px-5 whitespace-nowrap">
                                @if($pembayaran)
                                    <div class="flex flex-col items-start gap-1">
                                        @if($pembayaran->status === 'lunas')
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-[#ECFDF5] text-[#047857]">
                                                <span class="w-1.5 h-1.5 rounded-full bg-[#047857]"></span>
                                                <span>Lunas</span>
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-[#FFFBEB] text-[#B45309] border border-[#FDE68A]">
                                                <span class="w-1.5 h-1.5 rounded-full bg-[#D97706]"></span>
                                                <span>Belum Lunas</span>
                                            </span>
                                        @endif
                                        <span class="text-xs font-medium text-[#475569] tabular-nums">
                                            Rp {{ number_format($pembayaran->total_biaya, 0, ',', '.') }}
                                        </span>
                                    </div>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-[#F1F5F9] text-[#475569]">
                                        Belum Dibuat
                                    </span>
                                @endif
                            </td>

                            <td class="py-4 px-5 whitespace-nowrap">
                                @if($hasRevisi)
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-[#FFFBEB] text-[#B45309] border border-[#FDE68A]">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#D97706] animate-pulse"></span>
                                        <span>Revisi Diagnosis</span>
                                    </span>
                                @else
                                    <span class="text-xs text-[#94A3B8]">—</span>
                                @endif
                            </td>

                            <td class="py-4 px-5 whitespace-nowrap">
                                @if($pembayaran && $pembayaran->is_closed)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium bg-[#F1F5F9] text-[#475569]">
                                        <span class="material-symbols-outlined text-[14px]">lock</span>
                                        <span>Ditutup</span>
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium bg-[#F0FDFA] text-[#0F766E] border border-[#0F766E]/20">
                                        <span class="material-symbols-outlined text-[14px]">lock_open</span>
                                        <span>Terbuka</span>
                                    </span>
                                @endif
                            </td>

                            <td class="py-4 px-5 text-right whitespace-nowrap">
                                @if($pembayaran && $pembayaran->is_closed)
                                    <a href="{{ route('kasir.pembayaran', $item->id) }}"
                                        class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2 rounded-lg border border-[#E2E8F0] bg-white hover:bg-[#F8FAFC] text-[#0F172A] text-xs font-medium transition-colors">
                                        <span class="material-symbols-outlined text-[16px] text-[#475569]">receipt_long</span>
                                        <span>Detail Tagihan</span>
                                    </a>
                                @else
                                    <a href="{{ route('kasir.pembayaran', $item->id) }}"
                                        class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2 rounded-lg bg-[#0F766E] hover:bg-[#115E59] text-white text-xs font-medium transition-colors shadow-xs">
                                        <span class="material-symbols-outlined text-[16px]">point_of_sale</span>
                                        <span>Proses Tagihan</span>
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-[#64748B]">
                                <div class="w-12 h-12 mx-auto mb-3 rounded-full bg-[#F1F5F9] text-[#94A3B8] flex items-center justify-center">
                                    <span class="material-symbols-outlined text-[24px]">receipt_long</span>
                                </div>
                                <p class="font-medium text-[#0F172A] text-sm">Belum ada kunjungan siap bayar pada tanggal ini</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
