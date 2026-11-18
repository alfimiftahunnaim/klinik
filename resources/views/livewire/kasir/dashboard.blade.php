<div class="space-y-6">

    <!-- Header Page & Date Filter -->
    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center font-bold text-xl shadow-xs">
                    💳
                </div>
                <div>
                    <h2 class="text-lg font-bold text-slate-900 tracking-tight">Dashboard Kasir, Billing & Asuransi</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Pemrosesan tagihan 4 komponen, verifikasi penebusan resep, dan penyelesaian klaim asuransi</p>
                </div>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <div class="flex items-center gap-2 bg-slate-50 px-3 py-1.5 rounded-xl border border-slate-200">
                <label for="tanggalKasir" class="text-xs font-medium text-slate-600">Tanggal Transaksi:</label>
                <input type="date" id="tanggalKasir" wire:model.live="tanggal"
                    class="text-xs bg-transparent border-0 focus:ring-0 text-slate-800 font-medium cursor-pointer">
            </div>
        </div>
    </div>

    <!-- 4 Kartu Statistik Finansial Real-Time -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Card 1: Antrean Siap Bayar -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Antrean Siap Bayar</p>
                <p class="text-2xl font-bold text-slate-900 mt-1">{{ $antreanSiapBayar }}</p>
                <p class="text-[11px] text-blue-600 font-medium mt-1">Transaksi Belum Ditutup</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                </svg>
            </div>
        </div>

        <!-- Card 2: Total Pendapatan Lunas Hari Ini -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Pendapatan Lunas</p>
                <p class="text-xl font-bold text-emerald-700 mt-1 font-mono">Rp {{ number_format($totalPendapatanLunas, 0, ',', '.') }}</p>
                <p class="text-[11px] text-emerald-600 font-medium mt-1">Penerimaan Kasir</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
        </div>

        <!-- Card 3: Total Klaim Asuransi Diajukan -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Klaim Diajukan</p>
                <p class="text-xl font-bold text-purple-700 mt-1 font-mono">Rp {{ number_format($totalKlaimDiajukan, 0, ',', '.') }}</p>
                <p class="text-[11px] text-purple-600 font-medium mt-1">BPJS & Swasta</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
            </div>
        </div>

        <!-- Card 4: Tagihan Belum Lunas / Tertunda -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Tagihan Tertunda</p>
                <p class="text-xl font-bold text-amber-700 mt-1 font-mono">Rp {{ number_format($totalTagihanTertunda, 0, ',', '.') }}</p>
                <p class="text-[11px] text-amber-600 font-medium mt-1">Beban Sisa Pasien</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                </svg>
            </div>
        </div>
    </div>

    <!-- Table Antrean Selesai Diperiksa -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="p-5 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
                <h3 class="text-sm font-bold text-slate-900">
                    Daftar Pelayanan Selesai Periksa ({{ \Carbon\Carbon::parse($tanggal)->translatedFormat('l, d F Y') }})
                </h3>
                <p class="text-xs text-slate-500 mt-0.5">Kelola verifikasi resep, penetapan 4 komponen biaya, serta penagihan tunai dan asuransi</p>
            </div>
            <span class="text-xs bg-slate-100 text-slate-700 font-semibold px-2.5 py-1 rounded-full">
                Total: {{ $kunjungans->count() }} Kunjungan
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 font-semibold border-b border-slate-200">
                        <th class="py-3 px-4">No. Antrean & Pasien</th>
                        <th class="py-3 px-4">Dokter & Jaminan</th>
                        <th class="py-3 px-4 text-center">Status Resep (Kondisi 7)</th>
                        <th class="py-3 px-4">Billing & Pembayaran</th>
                        <th class="py-3 px-4 text-center">Status Transaksi</th>
                        <th class="py-3 px-4 text-center">Aksi Kasir</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($kunjungans as $kunjungan)
                        @php
                            $resep = $kunjungan->pemeriksaan?->reseps?->first();
                            $pembayaran = $kunjungan->pembayaran;
                            $hasRevisi = $pembayaran && $pembayaran->revisiTagihans->isNotEmpty();
                        @endphp
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="py-3.5 px-4">
                                <div class="flex items-center gap-2">
                                    <span class="inline-flex items-center justify-center w-7 h-7 rounded-lg bg-emerald-50 text-emerald-700 font-mono font-bold text-xs shrink-0 border border-emerald-200">
                                        #{{ $kunjungan->nomor_antrean }}
                                    </span>
                                    <div>
                                        <div class="font-bold text-slate-900">{{ $kunjungan->pasien->nama }}</div>
                                        <div class="text-[11px] text-slate-500 font-mono">
                                            RM: {{ $kunjungan->pasien->no_rm }}
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <td class="py-3.5 px-4">
                                <div class="font-medium text-slate-800">{{ $kunjungan->dokter->nama }}</div>
                                <div class="mt-0.5 flex flex-wrap gap-1">
                                    @forelse($kunjungan->pasien->asuransiPasiens as $asuransi)
                                        <span class="inline-block text-[10px] font-semibold px-1.5 py-0.2 rounded
                                            {{ $asuransi->prioritas === '1' ? 'bg-blue-50 text-blue-700 border border-blue-200' : 'bg-purple-50 text-purple-700 border border-purple-200' }}">
                                            {{ $asuransi->perusahaanAsuransi->nama }} (P{{ $asuransi->prioritas }})
                                        </span>
                                    @empty
                                        <span class="text-[10px] text-slate-500 italic">Umum / Mandiri</span>
                                    @endforelse
                                </div>
                            </td>

                            <!-- Status Resep (Kondisi Khusus 7) -->
                            <td class="py-3.5 px-4 text-center">
                                @if($resep)
                                    @if($resep->status === 'ditebus')
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                            Ditebus (Biaya +)
                                        </span>
                                    @elseif($resep->status === 'dibuat')
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200" title="Resep belum ditebus oleh kasir / pasien">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                            Belum Ditebus
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                            Hangus
                                        </span>
                                    @endif
                                @else
                                    <span class="text-slate-400 italic text-[11px]">Tanpa Resep</span>
                                @endif
                            </td>

                            <!-- Billing & Pembayaran -->
                            <td class="py-3.5 px-4">
                                @if($pembayaran)
                                    <div class="font-mono font-bold text-slate-900 text-xs">
                                        Rp {{ number_format($pembayaran->total_biaya, 0, ',', '.') }}
                                    </div>
                                    <div class="flex items-center gap-1 mt-0.5">
                                        @if($pembayaran->status === 'lunas')
                                            <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                Lunas
                                            </span>
                                        @else
                                            <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-amber-50 text-amber-800 border border-amber-200">
                                                Belum Lunas
                                            </span>
                                        @endif

                                        @if($pembayaran->total_ditanggung_asuransi > 0)
                                            <span class="text-[10px] text-blue-700 font-mono">
                                                (Asuransi: Rp {{ number_format($pembayaran->total_ditanggung_asuransi, 0, ',', '.') }})
                                            </span>
                                        @endif
                                    </div>

                                    <!-- Indikator Revisi Tagihan Dokter (Kondisi Khusus 6) -->
                                    @if($hasRevisi)
                                        <div class="mt-1 inline-flex items-center gap-1 px-1.5 py-0.5 rounded bg-amber-50 border border-amber-200 text-[10px] text-amber-800 font-semibold" title="Dokter melakukan revisi diagnosis">
                                            <span>⚠️ Ada Revisi Dokter</span>
                                        </div>
                                    @endif
                                @else
                                    <span class="inline-block px-2 py-0.5 rounded text-[10px] font-semibold bg-slate-100 text-slate-500">
                                        Belum Dihitung
                                    </span>
                                @endif
                            </td>

                            <!-- Status Transaksi (Tutup Transaksi) -->
                            <td class="py-3.5 px-4 text-center">
                                @if($pembayaran && $pembayaran->is_closed)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold bg-slate-100 text-slate-700 border border-slate-300">
                                        🔒 Transaksi Ditutup
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold bg-blue-50 text-blue-700 border border-blue-200">
                                        🔓 Terbuka
                                    </span>
                                @endif
                            </td>

                            <!-- Aksi Kasir -->
                            <td class="py-3.5 px-4 text-center">
                                <a href="{{ route('kasir.pembayaran', $kunjungan->id) }}"
                                    class="inline-flex items-center gap-1 px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-xs font-semibold shadow-xs transition-colors">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                    </svg>
                                    <span>Proses Pembayaran</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-slate-400">
                                <div class="w-12 h-12 mx-auto mb-3 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <div class="font-medium text-slate-600">Tidak ada kunjungan yang siap ditagihkan pada tanggal ini.</div>
                                <p class="text-xs text-slate-400 mt-1">Pilih tanggal lain atau tunggu dokter menyelesaikan pemeriksaan.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
