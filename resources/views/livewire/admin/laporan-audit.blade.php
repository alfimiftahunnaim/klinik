<div class="space-y-6">
    <!-- TOP BAR -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-[#E2E8F0]/60">
        <div>
            <h1 class="text-[28px] font-semibold text-[#0F172A] tracking-tight">Pusat Laporan &amp; Audit Log</h1>
            <p class="text-xs text-[#475569] mt-0.5">
                Rincian jasa medis dokter, laporan keuangan &amp; klaim asuransi, mutasi stok farmasi, dan audit log sistem
                (<span class="font-medium text-[#0F172A] tabular-nums">{{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }}</span>
                @if($startDate !== $endDate)
                    &ndash; <span class="font-medium text-[#0F172A] tabular-nums">{{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}</span>
                @endif)
            </p>
        </div>
    </div>

    <!-- FILTER GLOBAL RENTANG WAKTU & DOKTER -->
    <section class="bg-white border border-[#E2E8F0] rounded-xl p-4 shadow-sm">
        <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2">
                <span class="text-xs font-semibold text-[#475569] mr-1">Rentang Waktu:</span>
                @foreach(['hari_ini' => 'Hari Ini', 'minggu_ini' => 'Minggu Ini', 'bulan_ini' => 'Bulan Ini', 'kustom' => 'Kustom'] as $key => $label)
                    <button type="button"
                        wire:click="setPresetRentang('{{ $key }}')"
                        class="px-3 py-1.5 rounded-lg text-xs font-medium border transition-colors cursor-pointer {{ $presetRentang === $key ? 'bg-[#0F766E] text-white border-[#0F766E]' : 'bg-[#F8FAFC] text-[#475569] border-[#E2E8F0] hover:bg-[#F1F5F9]' }}">
                        {{ $label }}
                    </button>
                @endforeach

                @if($presetRentang === 'hari_ini')
                    <input type="date" wire:model.live="tanggal" aria-label="Pilih tanggal laporan" class="px-2.5 py-1.5 rounded-lg bg-white border border-[#E2E8F0] text-[#0F172A] text-xs focus:border-[#0F766E] focus:outline-none ml-1">
                @elseif($presetRentang === 'kustom')
                    <div class="flex flex-wrap items-center gap-2 ml-1">
                        <input type="date" wire:model.live="tanggalMulai" aria-label="Tanggal mulai" class="px-2.5 py-1.5 rounded-lg bg-white border border-[#E2E8F0] text-[#0F172A] text-xs focus:border-[#0F766E] focus:outline-none">
                        <span class="text-xs text-[#64748B]">s/d</span>
                        <input type="date" wire:model.live="tanggalSelesai" aria-label="Tanggal selesai" class="px-2.5 py-1.5 rounded-lg bg-white border border-[#E2E8F0] text-[#0F172A] text-xs focus:border-[#0F766E] focus:outline-none">
                    </div>
                @endif
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <select wire:model.live="filterDokterId" aria-label="Filter Dokter" class="px-3 py-1.5 rounded-lg bg-white border border-[#E2E8F0] text-xs text-[#0F172A] focus:border-[#0F766E] focus:outline-none">
                    <option value="">Semua Dokter</option>
                    @foreach($dokters as $dokter)
                        <option value="{{ $dokter->id }}">{{ $dokter->nama }}</option>
                    @endforeach
                </select>

                @if($filterDokterId !== '' || $presetRentang !== 'bulan_ini' || $modul !== '' || $searchAudit !== '')
                    <button type="button" wire:click="resetFilter" class="px-2.5 py-1.5 rounded-lg border border-[#E2E8F0] bg-[#F8FAFC] hover:bg-[#F1F5F9] text-xs font-medium text-[#475569] cursor-pointer">
                        Reset
                    </button>
                @endif
            </div>
        </div>
    </section>

    <!-- 4 MAIN TABS -->
    <div class="flex flex-wrap p-1 rounded-xl bg-[#F1F5F9] border border-[#E2E8F0] gap-1">
        <button type="button"
            wire:click="$set('tabAktif', 'jasa_medis')"
            class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg text-xs font-semibold transition-colors cursor-pointer {{ $tabAktif === 'jasa_medis' ? 'bg-white text-[#0F766E] shadow-xs' : 'text-[#475569] hover:text-[#0F172A]' }}">
            <span class="material-symbols-outlined text-[16px]">payments</span>
            <span>Jasa Medis &amp; Fee Dokter</span>
        </button>

        <button type="button"
            wire:click="$set('tabAktif', 'keuangan')"
            class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg text-xs font-semibold transition-colors cursor-pointer {{ $tabAktif === 'keuangan' ? 'bg-white text-[#0F766E] shadow-xs' : 'text-[#475569] hover:text-[#0F172A]' }}">
            <span class="material-symbols-outlined text-[16px]">account_balance_wallet</span>
            <span>Keuangan &amp; Klaim Asuransi</span>
        </button>

        <button type="button"
            wire:click="$set('tabAktif', 'farmasi')"
            class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg text-xs font-semibold transition-colors cursor-pointer {{ $tabAktif === 'farmasi' ? 'bg-white text-[#0F766E] shadow-xs' : 'text-[#475569] hover:text-[#0F172A]' }}">
            <span class="material-symbols-outlined text-[16px]">medication</span>
            <span>Farmasi &amp; Mutasi Stok</span>
        </button>

        <button type="button"
            wire:click="$set('tabAktif', 'audit')"
            class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg text-xs font-semibold transition-colors cursor-pointer {{ $tabAktif === 'audit' ? 'bg-white text-[#0F766E] shadow-xs' : 'text-[#475569] hover:text-[#0F172A]' }}">
            <span class="material-symbols-outlined text-[16px]">history</span>
            <span>Audit Log Aktivitas</span>
        </button>
    </div>

    <!-- =================================================================== -->
    <!-- TAB 1: JASA MEDIS & RINCIAN FEE / GAJI DOKTER                       -->
    <!-- =================================================================== -->
    @if($tabAktif === 'jasa_medis')
        <div class="space-y-6">
            <!-- 3 Kartu Ringkasan -->
            <section class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <article class="bg-white border border-[#E2E8F0] rounded-xl p-5 shadow-sm">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs font-medium text-[#475569]">Total Pendapatan Klinik</span>
                        <span class="material-symbols-outlined text-[20px] text-[#0F766E]">trending_up</span>
                    </div>
                    <div class="text-2xl font-bold text-[#0F172A] tabular-nums">
                        Rp {{ number_format($totalPendapatanKlinik, 0, ',', '.') }}
                    </div>
                    <p class="text-[11px] text-[#64748B] mt-1">Akumulasi total tagihan kunjungan selesai (4 komponen)</p>
                </article>

                <article class="bg-white border border-[#0F766E]/30 rounded-xl p-5 shadow-sm ring-1 ring-[#0F766E]/10">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs font-semibold text-[#0F766E]">Total Jasa Medis Dokter (Fee)</span>
                        <span class="material-symbols-outlined text-[20px] text-[#0F766E]">stethoscope</span>
                    </div>
                    <div class="text-2xl font-bold text-[#0F766E] tabular-nums">
                        Rp {{ number_format($totalJasaMedisDokter, 0, ',', '.') }}
                    </div>
                    <p class="text-[11px] text-[#64748B] mt-1">Hak fee dokter dari komponen Pemeriksaan + Tindakan</p>
                </article>

                <article class="bg-white border border-[#E2E8F0] rounded-xl p-5 shadow-sm">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs font-medium text-[#475569]">Total Pendapatan Bersih Klinik</span>
                        <span class="material-symbols-outlined text-[20px] text-[#047857]">savings</span>
                    </div>
                    <div class="text-2xl font-bold text-[#047857] tabular-nums">
                        Rp {{ number_format($totalPendapatanBersihKlinik, 0, ',', '.') }}
                    </div>
                    <p class="text-[11px] text-[#64748B] mt-1">Pendapatan Klinik dikurangi Total Fee Dokter</p>
                </article>
            </section>

            <!-- Tabel Rekap Per Dokter -->
            <section class="bg-white border border-[#E2E8F0] rounded-xl shadow-sm overflow-hidden">
                <div class="p-5 border-b border-[#E2E8F0] flex items-center justify-between">
                    <div>
                        <h2 class="text-base font-semibold text-[#0F172A]">Rekapitulasi Jasa Medis &amp; Fee per Dokter</h2>
                        <p class="text-xs text-[#64748B]">Hak fee dihitung dari persentase fee dokter &times; (Biaya Pemeriksaan + Biaya Tindakan)</p>
                    </div>
                    <span class="text-xs text-[#475569] bg-[#F8FAFC] border border-[#E2E8F0] px-3 py-1 rounded-full tabular-nums">
                        {{ $rekapDokter->count() }} Dokter
                    </span>
                </div>

                <div class="w-full overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-[#E2E8F0] bg-[#F8FAFC] text-[#475569] text-xs font-semibold">
                                <th class="py-3.5 px-6">Nama Dokter</th>
                                <th class="py-3.5 px-6">Spesialis</th>
                                <th class="py-3.5 px-6 text-center">Fee (%)</th>
                                <th class="py-3.5 px-6 text-center">Pasien Selesai</th>
                                <th class="py-3.5 px-6 text-right">Nilai Jasa (Periksa + Tindakan)</th>
                                <th class="py-3.5 px-6 text-right">Total Hak/Fee Dokter</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E2E8F0] text-[13px]">
                            @forelse($rekapDokter as $row)
                                <tr class="hover:bg-[#F8FAFC]">
                                    <td class="py-3.5 px-6 font-semibold text-[#0F172A]">{{ $row['nama'] }}</td>
                                    <td class="py-3.5 px-6 text-xs text-[#475569]">{{ $row['spesialis'] }}</td>
                                    <td class="py-3.5 px-6 text-center">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-[#F0FDFA] text-[#0F766E] tabular-nums">
                                            {{ number_format($row['persentase_fee'], 0) }}%
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-6 text-center font-medium text-[#0F172A] tabular-nums">{{ $row['jumlah_pasien'] }}</td>
                                    <td class="py-3.5 px-6 text-right text-[#0F172A] tabular-nums">
                                        Rp {{ number_format($row['total_nilai_jasa'], 0, ',', '.') }}
                                    </td>
                                    <td class="py-3.5 px-6 text-right font-bold text-[#0F766E] tabular-nums">
                                        Rp {{ number_format($row['total_fee_dokter'], 0, ',', '.') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-10 text-center text-[#64748B] text-sm">Belum ada data dokter.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <!-- Tabel Detail Penelusuran Sumber Fee Dokter per Pasien -->
            <section class="bg-white border border-[#E2E8F0] rounded-xl shadow-sm overflow-hidden">
                <div class="p-5 border-b border-[#E2E8F0] flex items-center justify-between">
                    <div>
                        <h2 class="text-base font-semibold text-[#0F172A]">Sumber Fee Dokter per Pasien</h2>
                        <p class="text-xs text-[#64748B]">Rincian penelusuran jasa medis dokter berdasarkan setiap kunjungan pasien selesai</p>
                    </div>
                    <span class="text-xs text-[#475569] bg-[#F8FAFC] border border-[#E2E8F0] px-3 py-1 rounded-full tabular-nums">
                        {{ $detailFeePasien->count() }} Kunjungan
                    </span>
                </div>

                <div class="w-full overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-[#E2E8F0] bg-[#F8FAFC] text-[#475569] text-xs font-semibold">
                                <th class="py-3.5 px-5">Tanggal &amp; Jam WIB</th>
                                <th class="py-3.5 px-5">Pasien &amp; No. RM</th>
                                <th class="py-3.5 px-5">Dokter Pemeriksa</th>
                                <th class="py-3.5 px-5">Diagnosis &amp; Tindakan</th>
                                <th class="py-3.5 px-5 text-right">Periksa + Tindakan</th>
                                <th class="py-3.5 px-5 text-center">Fee</th>
                                <th class="py-3.5 px-5 text-right">Nominal Fee</th>
                                <th class="py-3.5 px-5">Status Pembayaran</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E2E8F0] text-[13px]">
                            @forelse($detailFeePasien as $item)
                                <tr class="hover:bg-[#F8FAFC] align-top">
                                    <td class="py-3.5 px-5 text-xs text-[#475569] tabular-nums whitespace-nowrap">
                                        {{ $item['waktu_wib']?->format('d/m/Y H:i') }} WIB
                                    </td>
                                    <td class="py-3.5 px-5">
                                        <div class="font-medium text-[#0F172A]">{{ $item['pasien_nama'] }}</div>
                                        <div class="text-xs text-[#64748B] tabular-nums">{{ $item['pasien_no_rm'] }}</div>
                                    </td>
                                    <td class="py-3.5 px-5">
                                        <div class="font-medium text-[#0F172A]">{{ $item['dokter_nama'] }}</div>
                                        <div class="text-xs text-[#64748B]">{{ $item['dokter_spesialis'] }}</div>
                                    </td>
                                    <td class="py-3.5 px-5 text-xs space-y-1 max-w-xs">
                                        @if($item['diagnosis_list']->isNotEmpty())
                                            <div class="text-[#0F172A] font-medium">
                                                {{ $item['diagnosis_list']->implode('; ') }}
                                            </div>
                                        @endif
                                        @if($item['tindakan_list']->isNotEmpty())
                                            <div class="text-[#64748B]">
                                                Tindakan: {{ $item['tindakan_list']->implode(', ') }}
                                            </div>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-5 text-right tabular-nums">
                                        <div class="font-medium text-[#0F172A]">
                                            Rp {{ number_format($item['nilai_jasa_medis'], 0, ',', '.') }}
                                        </div>
                                        <div class="text-[11px] text-[#64748B]">
                                            ({{ number_format($item['biaya_pemeriksaan'], 0, ',', '.') }} + {{ number_format($item['biaya_tindakan'], 0, ',', '.') }})
                                        </div>
                                    </td>
                                    <td class="py-3.5 px-5 text-center tabular-nums">
                                        <span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-[#F0FDFA] text-[#0F766E]">
                                            {{ number_format($item['persentase_fee'], 0) }}%
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-5 text-right font-bold text-[#0F766E] tabular-nums whitespace-nowrap">
                                        Rp {{ number_format($item['nominal_fee_dokter'], 0, ',', '.') }}
                                    </td>
                                    <td class="py-3.5 px-5 whitespace-nowrap">
                                        @if($item['status_pembayaran'] === 'Lunas Tunai')
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-[#ECFDF5] text-[#047857]">Lunas Tunai</span>
                                        @elseif(str_contains($item['status_pembayaran'], 'Asuransi'))
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-[#F0FDFA] text-[#0F766E] border border-[#0F766E]/20">{{ $item['status_pembayaran'] }}</span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-[#FFFBEB] text-[#B45309] border border-[#FDE68A]">Belum Lunas</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="py-12 text-center text-[#64748B] text-sm">
                                        Belum ada pemeriksaan selesai pada rentang waktu ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>

    <!-- =================================================================== -->
    <!-- TAB 2: LAPORAN KEUANGAN & KLAIM ASURANSI                            -->
    <!-- =================================================================== -->
    @elseif($tabAktif === 'keuangan')
        <div class="space-y-6">
            <!-- Rincian 4 Komponen Biaya -->
            <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                @foreach($komponenSummary as $jenis => $komp)
                    <article class="bg-white border border-[#E2E8F0] rounded-xl p-5 shadow-sm space-y-2">
                        <span class="block text-xs font-medium text-[#475569]">{{ $komp['label'] }}</span>
                        <div class="text-xl font-bold text-[#0F172A] tabular-nums">
                            Rp {{ number_format($komp['jumlah'], 0, ',', '.') }}
                        </div>
                        <div class="pt-2 border-t border-[#E2E8F0] text-[11px] text-[#64748B] space-y-0.5 tabular-nums">
                            <div class="flex justify-between">
                                <span>Asuransi:</span>
                                <span class="font-medium text-[#0F766E]">Rp {{ number_format($komp['ditanggung_asuransi'], 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Pasien:</span>
                                <span class="font-medium text-[#0F172A]">Rp {{ number_format($komp['ditanggung_pasien'], 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </article>
                @endforeach
            </section>

            <!-- Rekap Klaim per Perusahaan Asuransi -->
            <section class="bg-white border border-[#E2E8F0] rounded-xl shadow-sm overflow-hidden">
                <div class="p-5 border-b border-[#E2E8F0] flex items-center justify-between">
                    <div>
                        <h2 class="text-base font-semibold text-[#0F172A]">Rekapitulasi Klaim per Perusahaan Asuransi</h2>
                        <p class="text-xs text-[#64748B]">Monitoring pengajuan, persetujuan, dan selisih ditolak dari penjamin asuransi</p>
                    </div>
                </div>
                <div class="w-full overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-[#E2E8F0] bg-[#F8FAFC] text-[#475569] text-xs font-semibold">
                                <th class="py-3.5 px-6">Perusahaan Asuransi</th>
                                <th class="py-3.5 px-6 text-center">Jumlah Klaim</th>
                                <th class="py-3.5 px-6 text-right">Total Diajukan</th>
                                <th class="py-3.5 px-6 text-right">Total Disetujui</th>
                                <th class="py-3.5 px-6 text-right">Total Ditolak</th>
                                <th class="py-3.5 px-6 text-right">Menunggu Keputusan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E2E8F0] text-[13px]">
                            @forelse($rekapAsuransi as $asr)
                                <tr class="hover:bg-[#F8FAFC]">
                                    <td class="py-3.5 px-6">
                                        <div class="font-semibold text-[#0F172A]">{{ $asr['nama'] }}</div>
                                        <div class="text-xs font-mono text-[#64748B]">{{ $asr['kode'] }}</div>
                                    </td>
                                    <td class="py-3.5 px-6 text-center tabular-nums font-medium">{{ $asr['jumlah_klaim'] }}</td>
                                    <td class="py-3.5 px-6 text-right tabular-nums">Rp {{ number_format($asr['total_diajukan'], 0, ',', '.') }}</td>
                                    <td class="py-3.5 px-6 text-right tabular-nums font-semibold text-[#047857]">Rp {{ number_format($asr['total_disetujui'], 0, ',', '.') }}</td>
                                    <td class="py-3.5 px-6 text-right tabular-nums font-medium text-[#BE123C]">Rp {{ number_format($asr['total_ditolak'], 0, ',', '.') }}</td>
                                    <td class="py-3.5 px-6 text-right tabular-nums text-[#B45309]">Rp {{ number_format($asr['total_pending'], 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-10 text-center text-[#64748B] text-sm">Belum ada data perusahaan asuransi.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <!-- Daftar Transaksi & Piutang Pasien (Belum Lunas) -->
            <section class="bg-white border border-[#E2E8F0] rounded-xl shadow-sm overflow-hidden">
                <div class="p-5 border-b border-[#E2E8F0] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <h2 class="text-base font-semibold text-[#0F172A]">Daftar Transaksi &amp; Piutang Pasien</h2>
                        <p class="text-xs text-[#64748B]">
                            Total Piutang Belum Lunas: <strong class="text-[#B45309] tabular-nums">Rp {{ number_format($piutangPasien->sum('total_ditanggung_pasien'), 0, ',', '.') }}</strong>
                            ({{ $piutangPasien->count() }} transaksi)
                        </p>
                    </div>
                    <select wire:model.live="filterStatusKeuangan" aria-label="Filter status transaksi keuangan" class="px-3 py-1.5 rounded-lg bg-white border border-[#E2E8F0] text-xs text-[#0F172A] focus:border-[#0F766E] focus:outline-none">
                        <option value="semua">Semua Transaksi ({{ $transaksiKeuangan->count() }})</option>
                        <option value="belum_lunas">Hanya Piutang / Belum Lunas ({{ $piutangPasien->count() }})</option>
                        <option value="lunas">Hanya Lunas</option>
                    </select>
                </div>

                <div class="w-full overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-[#E2E8F0] bg-[#F8FAFC] text-[#475569] text-xs font-semibold">
                                <th class="py-3.5 px-5">Tanggal Kunjungan</th>
                                <th class="py-3.5 px-5">Pasien &amp; Dokter</th>
                                <th class="py-3.5 px-5 text-right">Total Tagihan</th>
                                <th class="py-3.5 px-5 text-right">Ditanggung Asuransi</th>
                                <th class="py-3.5 px-5 text-right">Beban Pasien</th>
                                <th class="py-3.5 px-5">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E2E8F0] text-[13px]">
                            @forelse($transaksiKeuangan as $trx)
                                <tr class="hover:bg-[#F8FAFC]">
                                    <td class="py-3.5 px-5 text-xs text-[#475569] tabular-nums whitespace-nowrap">
                                        <div>{{ $trx->pendaftaran->tanggal_daftar?->format('d/m/Y') }}</div>
                                        @if($trx->tanggal_bayar)
                                            <div class="text-[11px] text-[#047857]">Bayar: {{ $trx->tanggal_bayar->timezone('Asia/Jakarta')->format('d/m/Y H:i') }}</div>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-5">
                                        <div class="font-medium text-[#0F172A]">{{ $trx->pendaftaran->pasien->nama }} ({{ $trx->pendaftaran->pasien->no_rm }})</div>
                                        <div class="text-xs text-[#64748B]">{{ $trx->pendaftaran->dokter->nama }}</div>
                                    </td>
                                    <td class="py-3.5 px-5 text-right font-semibold text-[#0F172A] tabular-nums">
                                        Rp {{ number_format($trx->total_biaya, 0, ',', '.') }}
                                    </td>
                                    <td class="py-3.5 px-5 text-right text-[#0F766E] tabular-nums">
                                        Rp {{ number_format($trx->total_ditanggung_asuransi, 0, ',', '.') }}
                                    </td>
                                    <td class="py-3.5 px-5 text-right font-medium tabular-nums {{ $trx->status === 'belum_lunas' ? 'text-[#B45309]' : 'text-[#0F172A]' }}">
                                        Rp {{ number_format($trx->total_ditanggung_pasien, 0, ',', '.') }}
                                    </td>
                                    <td class="py-3.5 px-5 whitespace-nowrap">
                                        @if($trx->status === 'lunas')
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-[#ECFDF5] text-[#047857]">Lunas</span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-[#FFFBEB] text-[#B45309] border border-[#FDE68A]">Belum Lunas</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-10 text-center text-[#64748B] text-sm">Belum ada transaksi pembayaran pada rentang waktu ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>

    <!-- =================================================================== -->
    <!-- TAB 3: LAPORAN FARMASI & MUTASI STOK OBAT                           -->
    <!-- =================================================================== -->
    @elseif($tabAktif === 'farmasi')
        <div class="space-y-6">
            <!-- Summary KPIs -->
            <section class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
                <article class="bg-white border border-[#E2E8F0] rounded-xl p-4 shadow-sm">
                    <span class="text-[11px] font-medium text-[#64748B]">Jenis Obat</span>
                    <div class="text-2xl font-bold text-[#0F172A] tabular-nums mt-1">{{ $ringkasanFarmasi['total_jenis'] }}</div>
                </article>
                <article class="bg-white border border-[#E2E8F0] rounded-xl p-4 shadow-sm">
                    <span class="text-[11px] font-medium text-[#047857]">Stok Aman</span>
                    <div class="text-2xl font-bold text-[#047857] tabular-nums mt-1">{{ $ringkasanFarmasi['stok_aman'] }}</div>
                </article>
                <article class="bg-white border border-[#FDE68A] rounded-xl p-4 shadow-sm">
                    <span class="text-[11px] font-medium text-[#B45309]">Stok Menipis</span>
                    <div class="text-2xl font-bold text-[#B45309] tabular-nums mt-1">{{ $ringkasanFarmasi['stok_menipis'] }}</div>
                </article>
                <article class="bg-white border border-[#FECDD3] rounded-xl p-4 shadow-sm">
                    <span class="text-[11px] font-medium text-[#BE123C]">Stok Habis</span>
                    <div class="text-2xl font-bold text-[#BE123C] tabular-nums mt-1">{{ $ringkasanFarmasi['stok_habis'] }}</div>
                </article>
                <article class="bg-white border border-[#E2E8F0] rounded-xl p-4 shadow-sm">
                    <span class="text-[11px] font-medium text-[#0F766E]">Total Masuk</span>
                    <div class="text-2xl font-bold text-[#0F766E] tabular-nums mt-1">+{{ $ringkasanFarmasi['total_masuk'] }}</div>
                </article>
                <article class="bg-white border border-[#E2E8F0] rounded-xl p-4 shadow-sm">
                    <span class="text-[11px] font-medium text-[#475569]">Total Keluar</span>
                    <div class="text-2xl font-bold text-[#0F172A] tabular-nums mt-1">-{{ $ringkasanFarmasi['total_keluar'] }}</div>
                </article>
            </section>

            <!-- Rekap Stok Saat Ini -->
            <section class="bg-white border border-[#E2E8F0] rounded-xl shadow-sm overflow-hidden">
                <div class="p-5 border-b border-[#E2E8F0] flex items-center justify-between">
                    <h2 class="text-base font-semibold text-[#0F172A]">Rekap Stok Farmasi Saat Ini</h2>
                </div>
                <div class="w-full overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-[#E2E8F0] bg-[#F8FAFC] text-[#475569] text-xs font-semibold">
                                <th class="py-3.5 px-6">Kode &amp; Nama Obat</th>
                                <th class="py-3.5 px-6">Satuan</th>
                                <th class="py-3.5 px-6 text-center">Stok Saat Ini</th>
                                <th class="py-3.5 px-6 text-center">Min.</th>
                                <th class="py-3.5 px-6">Status</th>
                                <th class="py-3.5 px-6 text-center">Masuk (Periode)</th>
                                <th class="py-3.5 px-6 text-center">Keluar (Periode)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E2E8F0] text-[13px]">
                            @foreach($obats as $obat)
                                <tr class="hover:bg-[#F8FAFC]">
                                    <td class="py-3.5 px-6">
                                        <div class="font-semibold text-[#0F172A]">{{ $obat['nama_obat'] }}</div>
                                        <div class="text-xs font-mono text-[#64748B]">{{ $obat['kode_obat'] }}</div>
                                    </td>
                                    <td class="py-3.5 px-6 text-xs text-[#475569]">{{ $obat['satuan'] }}</td>
                                    <td class="py-3.5 px-6 text-center font-bold tabular-nums">{{ $obat['stok'] }}</td>
                                    <td class="py-3.5 px-6 text-center text-xs text-[#64748B] tabular-nums">{{ $obat['stok_minimum'] }}</td>
                                    <td class="py-3.5 px-6">
                                        @if($obat['status_stok'] === 'habis')
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-[#FFF1F2] text-[#BE123C]">Habis</span>
                                        @elseif($obat['status_stok'] === 'menipis')
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-[#FFFBEB] text-[#B45309] border border-[#FDE68A]">Menipis</span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-[#ECFDF5] text-[#047857]">Aman</span>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-6 text-center font-semibold text-[#047857] tabular-nums">+{{ $obat['total_masuk'] }}</td>
                                    <td class="py-3.5 px-6 text-center font-semibold text-[#BE123C] tabular-nums">-{{ $obat['total_keluar'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>

            <!-- Riwayat Mutasi Stok Obat -->
            <section class="bg-white border border-[#E2E8F0] rounded-xl shadow-sm overflow-hidden">
                <div class="p-5 border-b border-[#E2E8F0] flex items-center justify-between">
                    <h2 class="text-base font-semibold text-[#0F172A]">Riwayat Mutasi Stok Obat</h2>
                    <span class="text-xs text-[#475569] bg-[#F8FAFC] border border-[#E2E8F0] px-3 py-1 rounded-full tabular-nums">
                        {{ $mutasiStokLogs->count() }} Mutasi
                    </span>
                </div>
                <div class="w-full overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-[#E2E8F0] bg-[#F8FAFC] text-[#475569] text-xs font-semibold">
                                <th class="py-3.5 px-5">Waktu WIB</th>
                                <th class="py-3.5 px-5">Nama Obat</th>
                                <th class="py-3.5 px-5">Tipe</th>
                                <th class="py-3.5 px-5 text-center">Jumlah</th>
                                <th class="py-3.5 px-5 text-center">Stok Sebelum &rarr; Sesudah</th>
                                <th class="py-3.5 px-5">Petugas</th>
                                <th class="py-3.5 px-5">Keterangan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E2E8F0] text-[13px]">
                            @forelse($mutasiStokLogs as $log)
                                <tr class="hover:bg-[#F8FAFC]">
                                    <td class="py-3.5 px-5 text-xs text-[#475569] tabular-nums whitespace-nowrap">
                                        {{ $log->created_at?->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB
                                    </td>
                                    <td class="py-3.5 px-5 font-medium text-[#0F172A]">{{ $log->obat?->nama_obat ?? '-' }}</td>
                                    <td class="py-3.5 px-5">
                                        @if($log->tipe === 'masuk')
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-[#ECFDF5] text-[#047857]">Masuk</span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-[#FFF1F2] text-[#BE123C]">Keluar</span>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-5 text-center font-semibold tabular-nums">
                                        {{ $log->tipe === 'masuk' ? '+' : '-' }}{{ $log->jumlah }}
                                    </td>
                                    <td class="py-3.5 px-5 text-center text-xs text-[#475569] tabular-nums">
                                        {{ $log->stok_sebelum }} &rarr; <strong class="text-[#0F172A]">{{ $log->stok_sesudah }}</strong>
                                    </td>
                                    <td class="py-3.5 px-5 text-xs text-[#0F172A]">{{ $log->user?->name ?? 'Sistem' }}</td>
                                    <td class="py-3.5 px-5 text-xs text-[#475569]">{{ $log->keterangan }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="py-10 text-center text-[#64748B] text-sm">Belum ada mutasi stok pada rentang waktu ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>

    <!-- =================================================================== -->
    <!-- TAB 4: AUDIT LOG AKTIVITAS SISTEM                                   -->
    <!-- =================================================================== -->
    @else
        <section class="bg-white border border-[#E2E8F0] rounded-xl shadow-sm overflow-hidden">
            <div class="p-5 border-b border-[#E2E8F0] flex flex-col lg:flex-row lg:items-center justify-between gap-3">
                <div>
                    <h2 class="text-base font-semibold text-[#0F172A]">Audit Log Aktivitas Sistem</h2>
                    <p class="text-xs text-[#64748B]">Rekam jejak seluruh aksi pengguna lintas modul pada sistem klinik</p>
                </div>

                <div class="flex flex-wrap items-center gap-2.5">
                    <select wire:model.live="modul" aria-label="Filter Modul Audit Log" class="px-3 py-1.5 rounded-lg bg-white border border-[#E2E8F0] text-xs text-[#0F172A] focus:border-[#0F766E] focus:outline-none">
                        <option value="">Semua Modul</option>
                        @foreach($moduls as $itemModul)
                            <option value="{{ $itemModul }}">{{ $itemModul }}</option>
                        @endforeach
                    </select>

                    <div class="relative min-w-[220px]">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-[#475569] material-symbols-outlined text-[16px] pointer-events-none">search</span>
                        <input type="text"
                            wire:model.live.debounce.300ms="searchAudit"
                            placeholder="Cari deskripsi, aksi, atau user..."
                            class="w-full pl-8 pr-3 py-1.5 rounded-lg bg-white border border-[#E2E8F0] text-xs text-[#0F172A] focus:border-[#0F766E] focus:outline-none">
                    </div>

                    <span class="text-xs text-[#475569] font-medium bg-[#F8FAFC] border border-[#E2E8F0] px-3 py-1 rounded-full tabular-nums">
                        {{ $logs->count() }} Log
                    </span>
                </div>
            </div>

            <div class="w-full overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-[#E2E8F0] bg-[#F8FAFC] text-[#475569] text-xs font-semibold">
                            <th class="py-3.5 px-5">Waktu WIB</th>
                            <th class="py-3.5 px-5">User &amp; Role</th>
                            <th class="py-3.5 px-5">Modul</th>
                            <th class="py-3.5 px-5">Aksi</th>
                            <th class="py-3.5 px-5">Deskripsi Detail</th>
                            <th class="py-3.5 px-5">Referensi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E2E8F0] text-[13px]">
                        @forelse($logs as $log)
                            <tr class="hover:bg-[#F8FAFC]">
                                <td class="py-3.5 px-5 text-xs text-[#475569] tabular-nums whitespace-nowrap">
                                    {{ $log->created_at?->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB
                                </td>
                                <td class="py-3.5 px-5">
                                    <div class="font-medium text-[#0F172A]">{{ $log->user?->name ?? 'Sistem' }}</div>
                                    <div class="text-xs text-[#64748B] capitalize">{{ $log->role }}</div>
                                </td>
                                <td class="py-3.5 px-5">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-[#F0FDFA] text-[#0F766E] border border-[#0F766E]/20">
                                        {{ $log->modul }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-5 font-medium text-[#0F172A]">{{ $log->aksi }}</td>
                                <td class="py-3.5 px-5 text-xs text-[#475569]">{{ $log->deskripsi }}</td>
                                <td class="py-3.5 px-5 text-xs font-mono text-[#64748B] whitespace-nowrap">
                                    @if($log->referensi_id)
                                        {{ class_basename($log->referensi_tipe ?? 'Ref') }} #{{ $log->referensi_id }}
                                    @else
                                        &mdash;
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-12 text-center text-[#64748B] text-sm">Belum ada catatan aktivitas sistem pada filter ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    @endif
</div>
