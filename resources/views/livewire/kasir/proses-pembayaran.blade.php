@php
    $komponenLabels = [
        'pendaftaran' => 'Biaya Pendaftaran',
        'pemeriksaan' => 'Biaya Pemeriksaan',
        'tindakan' => 'Biaya Tindakan',
        'obat' => 'Biaya Obat',
    ];
    $klaimPendingCount = $pembayaran?->klaims?->where('status', 'diajukan')->count() ?? 0;
    $hasRevisi = $pembayaran && $pembayaran->revisiTagihans->isNotEmpty();
@endphp

<div class="space-y-6">
    <!-- CONTEXTUAL TOP BAR -->
    <div class="flex flex-wrap items-center justify-between gap-4 pb-4 border-b border-[#E2E8F0]">
        <div class="flex items-center gap-3 flex-wrap">
            <a href="{{ route('kasir.dashboard') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-[#E2E8F0] bg-white hover:bg-[#F1F5F9] text-[#475569] hover:text-[#0F172A] text-xs font-medium transition-colors">
                <span class="material-symbols-outlined text-[18px]">arrow_back</span>
                <span>Kembali ke Kasir</span>
            </a>
            <div class="h-5 w-px bg-[#E2E8F0] hidden sm:block"></div>
            <div class="flex items-center gap-2.5 flex-wrap">
                <h1 class="text-lg font-semibold text-[#0F172A] tracking-tight">Proses Tagihan</h1>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-[#F1F5F9] text-[#0F172A] tabular-nums border border-[#E2E8F0]">
                    {{ $pendaftaran->pasien->nama }} &bull; {{ $pendaftaran->pasien->no_rm }}
                </span>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-[#F0FDFA] text-[#0F766E] border border-[#0F766E]/20 tabular-nums">
                    #{{ $pendaftaran->nomor_antrean }}
                </span>
                @if($hasRevisi)
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-medium bg-[#FFFBEB] text-[#B45309] border border-[#FDE68A]">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#D97706] animate-pulse"></span>
                        <span>Revisi Diagnosis</span>
                    </span>
                @endif
            </div>
        </div>
    </div>

    <!-- FLASH ALERTS (Livewire Reactive) -->
    @if (session('success'))
        <div class="p-4 rounded-xl bg-[#F0FDF4] border border-[#BBF7D0] text-xs text-[#166534] flex items-center gap-2.5 shadow-xs">
            <span class="material-symbols-outlined text-[18px] text-[#16A34A] shrink-0">check_circle</span>
            <div>{{ session('success') }}</div>
        </div>
    @endif

    @if (session('info'))
        <div class="p-4 rounded-xl bg-[#F0FDFA] border border-[#99F6E4] text-xs text-[#0F766E] flex items-center gap-2.5 shadow-xs">
            <span class="material-symbols-outlined text-[18px] text-[#0F766E] shrink-0">info</span>
            <div>{{ session('info') }}</div>
        </div>
    @endif

    @if (session('warning'))
        <div class="p-4 rounded-xl bg-[#FFFBEB] border border-[#FDE68A] text-xs text-[#92400E] flex items-center gap-2.5 shadow-xs">
            <span class="material-symbols-outlined text-[18px] text-[#D97706] shrink-0">warning</span>
            <div>{{ session('warning') }}</div>
        </div>
    @endif

    @if (session('error'))
        <div class="p-4 rounded-xl bg-[#FFF1F2] border border-[#FECDD3] text-xs text-[#BE123C] flex items-center gap-2.5 shadow-xs">
            <span class="material-symbols-outlined text-[18px] text-[#E11D48] shrink-0">error</span>
            <div>{{ session('error') }}</div>
        </div>
    @endif

    <!-- 2-COLUMN SPLIT LAYOUT (62% Left Breakdown, 38% Right Settlement Panel) -->
    <div class="grid grid-cols-1 lg:grid-cols-[62%_minmax(0,1fr)] gap-6 items-start">

        <!-- LEFT COLUMN (62%) -->
        <div class="space-y-6">
            @if($hasRevisi)
                <section class="p-4 rounded-xl bg-[#FFFBEB] border border-[#FDE68A] text-xs text-[#92400E] space-y-2">
                    <div class="flex items-center gap-2 font-semibold text-[#B45309]">
                        <span class="material-symbols-outlined text-[18px] shrink-0">warning</span>
                        <span>Revisi Diagnosis dari Dokter</span>
                    </div>
                    <div class="space-y-1.5">
                        @foreach($pembayaran->revisiTagihans->sortByDesc('waktu') as $rev)
                            <div class="px-3 py-2 rounded-lg bg-white/80 border border-[#FDE68A] flex flex-wrap items-center justify-between gap-2">
                                <span class="text-[#0F172A] font-medium">{{ $rev->alasan }}</span>
                                <span class="text-[#64748B] tabular-nums">{{ $rev->waktu?->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB</span>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif

            <!-- CARD 1: PENEBUSAN RESEP OBAT -->
            <section class="bg-white border border-[#E2E8F0] rounded-xl p-6 shadow-sm space-y-5">
                <div class="flex flex-wrap items-center justify-between gap-3 pb-4 border-b border-[#E2E8F0]">
                    <div class="flex items-center gap-2.5">
                        <span class="material-symbols-outlined text-[20px] text-[#0F766E]">medication</span>
                        <h2 class="text-[22px] font-semibold text-[#0F172A]">Resep Obat</h2>
                        @if($resep)
                            @if($resep->status === 'ditebus')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-[#ECFDF5] text-[#047857]">Ditebus</span>
                            @elseif($resep->status === 'dibuat')
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-medium bg-[#FFFBEB] text-[#B45309] border border-[#FDE68A]">
                                    <span class="w-1.5 h-1.5 rounded-full bg-[#D97706] animate-pulse"></span>
                                    <span>Belum Ditebus</span>
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-[#FFF1F2] text-[#BE123C]">Hangus</span>
                            @endif
                        @else
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-[#F1F5F9] text-[#64748B]">Tanpa Resep</span>
                        @endif
                    </div>

                    @if($resep && ! $pembayaran->is_closed)
                        <div class="flex flex-wrap items-center gap-2">
                            @if($resep->status !== 'ditebus')
                                <button
                                    type="button"
                                    wire:click="tebusResep({{ $resep->id }})"
                                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-[#0F766E] hover:bg-[#115E59] text-white text-xs font-medium transition-colors shadow-xs cursor-pointer"
                                >
                                    <span class="material-symbols-outlined text-[16px]">check_circle</span>
                                    <span>Tebus Resep &amp; Masukkan ke Tagihan</span>
                                </button>
                            @endif

                            @if($resep->status !== 'hangus' && $resep->status !== 'ditebus')
                                <button
                                    type="button"
                                    wire:click="hanguskanResep({{ $resep->id }})"
                                    class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg border border-[#E2E8F0] bg-white hover:bg-[#F8FAFC] text-[#475569] text-xs font-medium transition-colors cursor-pointer"
                                >
                                    <span>Hanguskan</span>
                                </button>
                            @endif
                        </div>
                    @endif
                </div>

                @if($resep && $resep->detailReseps->isNotEmpty())
                    <div class="divide-y divide-[#E2E8F0] border border-[#E2E8F0] rounded-lg overflow-hidden">
                        @foreach($resep->detailReseps as $detail)
                            @php
                                $subtotalObat = $detail->tersedia_saat_resep ? ($detail->jumlah * $detail->obat->harga) : 0;
                            @endphp
                            <div class="px-4 py-3 flex flex-wrap items-center justify-between gap-3 bg-white">
                                <div class="min-w-0">
                                    <div class="text-sm font-medium text-[#0F172A]">{{ $detail->obat->nama_obat }}</div>
                                    <div class="text-xs text-[#64748B] mt-0.5">
                                        <span class="tabular-nums font-medium text-[#475569]">{{ $detail->jumlah }} {{ $detail->obat->satuan }}</span>
                                        <span>&bull;</span>
                                        <span>{{ $detail->aturan_pakai }}</span>
                                    </div>
                                </div>

                                <div class="flex items-center gap-3 shrink-0">
                                    @if($detail->tersedia_saat_resep)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-[#ECFDF5] text-[#047857]">
                                            Tersedia
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-[#FFFBEB] text-[#B45309] border border-[#FDE68A]">
                                            Stok Habis
                                        </span>
                                    @endif

                                    <span class="text-sm font-semibold text-[#0F172A] tabular-nums min-w-[96px] text-right">
                                        Rp {{ number_format($subtotalObat, 0, ',', '.') }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-xs text-[#64748B]">Tidak ada resep obat untuk kunjungan ini.</p>
                @endif
            </section>

            <!-- CARD 2: RINCIAN 4 KOMPONEN BIAYA -->
            <section class="bg-white border border-[#E2E8F0] rounded-xl shadow-sm overflow-hidden">
                <div class="p-6 border-b border-[#E2E8F0] flex items-center justify-between">
                    <h2 class="text-[22px] font-semibold text-[#0F172A]">Rincian Biaya</h2>
                </div>

                <div class="w-full overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-[#E2E8F0] bg-[#F8FAFC] text-[#475569] text-xs font-semibold">
                                <th class="py-3.5 px-5">Komponen</th>
                                <th class="py-3.5 px-4 text-right whitespace-nowrap">Total Biaya</th>
                                <th class="py-3.5 px-4 text-right whitespace-nowrap">Ditanggung Asuransi</th>
                                <th class="py-3.5 px-4 text-right whitespace-nowrap">Beban Pasien</th>
                                <th class="py-3.5 px-5 text-right whitespace-nowrap">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E2E8F0] text-[13px]">
                            @foreach($pembayaran->komponenBiayas as $komponen)
                                <tr class="hover:bg-[#F8FAFC] transition-colors">
                                    <td class="py-3.5 px-5 font-medium text-[#0F172A]">
                                        {{ $komponenLabels[$komponen->jenis] ?? ('Biaya ' . ucfirst($komponen->jenis)) }}
                                    </td>
                                    <td class="py-3.5 px-4 text-right font-medium text-[#0F172A] tabular-nums whitespace-nowrap">
                                        Rp {{ number_format($komponen->jumlah, 0, ',', '.') }}
                                    </td>
                                    <td class="py-3.5 px-4 text-right font-medium text-[#0F766E] tabular-nums whitespace-nowrap">
                                        Rp {{ number_format($komponen->ditanggung_asuransi, 0, ',', '.') }}
                                    </td>
                                    <td class="py-3.5 px-4 text-right font-semibold text-[#0F172A] tabular-nums whitespace-nowrap">
                                        Rp {{ number_format($komponen->ditanggung_pasien, 0, ',', '.') }}
                                    </td>
                                    <td class="py-3.5 px-5 text-right whitespace-nowrap">
                                        @if($komponen->status_bayar === 'lunas')
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-[#ECFDF5] text-[#047857]">
                                                Lunas
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-[#FFFBEB] text-[#B45309] border border-[#FDE68A]">
                                                Belum Lunas
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>
        </div>

        <!-- RIGHT COLUMN (38% STICKY SETTLEMENT PANEL) -->
        <aside class="lg:sticky lg:top-6 space-y-5">
            <!-- HIGH-CONTRAST SUMMARY CARD (#0F172A) -->
            <section class="bg-[#0F172A] text-[#F8FAFC] rounded-xl p-6 shadow-sm space-y-5">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-medium text-[#F8FAFC]/70">Ringkasan Penyelesaian</span>
                    @if($pembayaran->status === 'lunas')
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-[#047857] text-white">
                            Lunas
                        </span>
                    @else
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-[#B45309] text-white">
                            Belum Lunas
                        </span>
                    @endif
                </div>

                <div class="space-y-2.5 pt-2 border-t border-white/10 text-[13px]">
                    <div class="flex items-center justify-between">
                        <span class="text-[#F8FAFC]/75">Total Tagihan</span>
                        <span class="font-medium tabular-nums">Rp {{ number_format($pembayaran->total_biaya ?? 0, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-[#F8FAFC]/75">Ditanggung Asuransi</span>
                        <span class="font-medium tabular-nums text-[#14B8A6]">Rp {{ number_format($pembayaran->total_ditanggung_asuransi ?? 0, 0, ',', '.') }}</span>
                    </div>
                </div>

                <div class="pt-4 border-t border-white/15 flex items-baseline justify-between gap-3">
                    <span class="text-sm font-medium text-[#F8FAFC]/90">Sisa Beban Pasien</span>
                    <span class="text-[28px] tabular-nums font-bold text-[#F8FAFC] leading-none">
                        Rp {{ number_format($pembayaran->total_ditanggung_pasien ?? 0, 0, ',', '.') }}
                    </span>
                </div>
            </section>

            <!-- PAYMENT METHOD TABS CARD (Tunai Penuh / Klaim Asuransi) -->
            <section
                x-data="{ tab: @js(($pembayaran->klaims->isNotEmpty() || $asuransiPasiens->isNotEmpty()) ? 'asuransi' : 'tunai') }"
                class="bg-white border border-[#E2E8F0] rounded-xl p-5 shadow-sm space-y-5"
            >
                <!-- Segmented Tabs -->
                <div class="grid grid-cols-2 gap-1 p-1 rounded-lg bg-[#F1F5F9] border border-[#E2E8F0]">
                    <button
                        type="button"
                        @click="tab = 'tunai'"
                        :class="tab === 'tunai' ? 'bg-white text-[#0F172A] shadow-xs font-semibold' : 'text-[#475569] hover:text-[#0F172A] font-medium'"
                        class="py-2 px-3 rounded-md text-xs transition-all cursor-pointer"
                    >
                        Tunai Penuh
                    </button>
                    <button
                        type="button"
                        @click="tab = 'asuransi'"
                        :class="tab === 'asuransi' ? 'bg-white text-[#0F172A] shadow-xs font-semibold' : 'text-[#475569] hover:text-[#0F172A] font-medium'"
                        class="py-2 px-3 rounded-md text-xs transition-all cursor-pointer"
                    >
                        Klaim Asuransi
                    </button>
                </div>

                <!-- TAB 1: TUNAI PENUH -->
                <div x-show="tab === 'tunai'" x-cloak class="space-y-4">
                    <p class="text-xs text-[#64748B]">
                        Pelunasan mandiri 100% tanpa klaim asuransi.
                    </p>

                    <button
                        type="button"
                        wire:click="bayarTunaiPenuh"
                        @if($pembayaran->is_closed || $pembayaran->status === 'lunas') disabled @endif
                        class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg bg-[#0F766E] hover:bg-[#115E59] disabled:bg-[#CBD5E1] disabled:cursor-not-allowed text-white font-semibold text-xs transition-colors shadow-xs cursor-pointer"
                    >
                        <span class="material-symbols-outlined text-[18px]">payments</span>
                        <span>Terima Pembayaran Tunai Penuh</span>
                    </button>
                </div>

                <!-- TAB 2: KLAIM ASURANSI -->
                <div x-show="tab === 'asuransi'" x-cloak class="space-y-5">
                    @if($asuransiPasiens->isNotEmpty())
                        <form wire:submit="ajukanKlaimAsuransi" class="space-y-3">
                            <label class="block">
                                <span class="block text-xs font-medium text-[#0F172A] mb-1">Perusahaan Asuransi *</span>
                                <select
                                    wire:model="selectedAsuransiId"
                                    required
                                    class="w-full px-3 py-2 rounded-lg bg-white border border-[#E2E8F0] text-[#0F172A] text-xs focus:border-[#0F766E] focus:ring-1 focus:ring-[#0F766E] focus:outline-none"
                                >
                                    <option value="">Pilih asuransi</option>
                                    @foreach($asuransiPasiens as $asuransi)
                                        <option value="{{ $asuransi->perusahaan_asuransi_id }}">
                                            {{ $asuransi->perusahaanAsuransi->nama }} ({{ $asuransi->nomor_polis }}) &bull; P{{ $asuransi->prioritas }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('selectedAsuransiId')
                                    <span class="text-xs text-[#BE123C] mt-1 block">{{ $message }}</span>
                                @enderror
                            </label>

                            <div class="grid grid-cols-2 gap-3">
                                <label class="block">
                                    <span class="block text-xs font-medium text-[#0F172A] mb-1">Prioritas *</span>
                                    <select
                                        wire:model="prioritasKlaim"
                                        required
                                        class="w-full px-3 py-2 rounded-lg bg-white border border-[#E2E8F0] text-[#0F172A] text-xs focus:border-[#0F766E] focus:ring-1 focus:ring-[#0F766E] focus:outline-none"
                                    >
                                        <option value="1">Prioritas 1</option>
                                        <option value="2">Prioritas 2</option>
                                    </select>
                                    @error('prioritasKlaim')
                                        <span class="text-xs text-[#BE123C] mt-1 block">{{ $message }}</span>
                                    @enderror
                                </label>

                                <label class="block">
                                    <span class="block text-xs font-medium text-[#0F172A] mb-1">Nominal (Rp) *</span>
                                    <input
                                        type="number"
                                        wire:model="nominalKlaim"
                                        min="1"
                                        max="{{ $sisaBelumTerklaim }}"
                                        step="1"
                                        required
                                        class="w-full px-3 py-2 rounded-lg bg-white border border-[#E2E8F0] text-[#0F172A] text-xs tabular-nums focus:border-[#0F766E] focus:ring-1 focus:ring-[#0F766E] focus:outline-none"
                                    >
                                    <span class="text-[11px] text-[#64748B] mt-1 block tabular-nums">
                                        Maksimal sisa tagihan: Rp {{ number_format($sisaBelumTerklaim, 0, ',', '.') }}
                                    </span>
                                    @error('nominalKlaim')
                                        <span class="text-xs text-[#BE123C] mt-1 block">{{ $message }}</span>
                                    @enderror
                                </label>
                            </div>

                            <button
                                type="submit"
                                @if($pembayaran->is_closed || $klaimPendingCount > 0 || $sisaBelumTerklaim <= 0) disabled @endif
                                class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg bg-[#0F766E] hover:bg-[#115E59] disabled:bg-[#CBD5E1] disabled:cursor-not-allowed text-white font-semibold text-xs transition-colors shadow-xs cursor-pointer"
                            >
                                <span class="material-symbols-outlined text-[18px]">health_and_safety</span>
                                <span>Ajukan Klaim Asuransi</span>
                            </button>
                            @if($klaimPendingCount > 0)
                                <p class="text-[11px] text-[#B45309]">
                                    Putuskan klaim yang berstatus diajukan terlebih dahulu sebelum mengajukan klaim baru.
                                </p>
                            @elseif($sisaBelumTerklaim <= 0)
                                <p class="text-[11px] text-[#047857]">
                                    Seluruh tagihan sudah ditanggung asuransi.
                                </p>
                            @endif
                        </form>
                    @else
                        <div class="p-3 rounded-lg bg-[#F8FAFC] border border-[#E2E8F0] text-xs text-[#64748B]">
                            Pasien tidak memiliki asuransi terdaftar.
                        </div>
                    @endif

                    <!-- Daftar Klaim yang Diajukan -->
                    @if($pembayaran->klaims->isNotEmpty())
                        <div class="pt-4 border-t border-[#E2E8F0] space-y-3">
                            <span class="block text-xs font-semibold text-[#475569]">Daftar Klaim</span>

                            @foreach($pembayaran->klaims as $klaim)
                                <div class="p-3.5 rounded-lg border border-[#E2E8F0] bg-[#F8FAFC] space-y-2.5">
                                    <div class="flex items-start justify-between gap-2">
                                        <div>
                                            <div class="text-xs font-semibold text-[#0F172A]">
                                                {{ $klaim->perusahaanAsuransi->nama }}
                                                <span class="text-[#0F766E]">(P{{ $klaim->prioritas }})</span>
                                            </div>
                                            <div class="text-xs text-[#64748B] tabular-nums mt-0.5">
                                                Diajukan: Rp {{ number_format($klaim->jumlah_diajukan, 0, ',', '.') }}
                                                &bull;
                                                Disetujui: <span class="font-semibold text-[#0F172A]">Rp {{ number_format($klaim->jumlah_disetujui, 0, ',', '.') }}</span>
                                            </div>
                                        </div>

                                        @if($klaim->status === 'disetujui')
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium bg-[#ECFDF5] text-[#047857] shrink-0">Disetujui</span>
                                        @elseif($klaim->status === 'sebagian')
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium bg-[#FFFBEB] text-[#B45309] border border-[#FDE68A] shrink-0">Sebagian</span>
                                        @elseif($klaim->status === 'ditolak')
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium bg-[#FFF1F2] text-[#BE123C] shrink-0">Ditolak</span>
                                        @else
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium bg-[#F0FDFA] text-[#0F766E] border border-[#0F766E]/20 shrink-0">Diajukan</span>
                                        @endif
                                    </div>

                                    @if(! $pembayaran->is_closed)
                                        @if($selectedKlaimId === $klaim->id)
                                            <form wire:submit="prosesKeputusanKlaim" class="pt-2.5 border-t border-[#E2E8F0] space-y-2.5">
                                                <label class="block">
                                                    <span class="block text-[11px] font-medium text-[#475569] mb-1">Keputusan Asuransi</span>
                                                    <select
                                                        wire:model.live="statusKeputusan"
                                                        required
                                                        class="w-full px-2.5 py-2 rounded-lg bg-white border border-[#E2E8F0] text-[#0F172A] text-xs focus:border-[#0F766E] focus:ring-1 focus:ring-[#0F766E] focus:outline-none"
                                                    >
                                                        <option value="disetujui">Disetujui Penuh</option>
                                                        <option value="sebagian">Disetujui Sebagian</option>
                                                        <option value="ditolak">Ditolak</option>
                                                    </select>
                                                    @error('statusKeputusan')
                                                        <span class="text-xs text-[#BE123C] mt-1 block">{{ $message }}</span>
                                                    @enderror
                                                </label>

                                                @if($statusKeputusan === 'sebagian')
                                                    <label class="block">
                                                        <span class="block text-[11px] font-medium text-[#475569] mb-1">Nominal Disetujui (Rp)</span>
                                                        <input
                                                            type="number"
                                                            wire:model="nominalDisetujui"
                                                            min="0"
                                                            step="1"
                                                            required
                                                            class="w-full px-2.5 py-2 rounded-lg bg-white border border-[#E2E8F0] text-[#0F172A] text-xs tabular-nums focus:border-[#0F766E] focus:ring-1 focus:ring-[#0F766E] focus:outline-none"
                                                        >
                                                    </label>
                                                @endif
                                                @error('nominalDisetujui')
                                                    <span class="text-xs text-[#BE123C] mt-1 block">{{ $message }}</span>
                                                @enderror

                                                <div class="flex items-center justify-end gap-2">
                                                    <button
                                                        type="button"
                                                        wire:click="$set('selectedKlaimId', null)"
                                                        class="px-3 py-1.5 rounded-lg border border-[#E2E8F0] bg-white hover:bg-[#F1F5F9] text-[#475569] text-xs font-medium cursor-pointer"
                                                    >
                                                        Batal
                                                    </button>
                                                    <button
                                                        type="submit"
                                                        class="px-3 py-1.5 rounded-lg bg-[#0F766E] hover:bg-[#115E59] text-white text-xs font-semibold cursor-pointer"
                                                    >
                                                        Simpan Keputusan
                                                    </button>
                                                </div>
                                            </form>
                                        @else
                                            <button
                                                type="button"
                                                wire:click="bukaModalKeputusan({{ $klaim->id }})"
                                                class="w-full py-1.5 px-3 rounded-lg border border-[#E2E8F0] bg-white hover:bg-[#F1F5F9] text-[#0F172A] text-xs font-medium transition-colors cursor-pointer"
                                            >
                                                {{ $klaim->status === 'diajukan' ? 'Input Keputusan Klaim' : 'Ubah Keputusan' }}
                                            </button>
                                        @endif
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <!-- Pelunasan Porsi Pasien -->
                    @if($pembayaran->total_ditanggung_pasien > 0 && $pembayaran->status === 'belum_lunas' && ! $pembayaran->is_closed)
                        <div class="pt-4 border-t border-[#E2E8F0]">
                            <button
                                type="button"
                                wire:click="bayarSisaPasien"
                                class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg bg-[#0F172A] hover:bg-[#1E293B] text-white font-semibold text-xs transition-colors cursor-pointer"
                            >
                                <span class="material-symbols-outlined text-[18px]">point_of_sale</span>
                                <span>Lunasi Porsi Pasien (Rp {{ number_format($pembayaran->total_ditanggung_pasien, 0, ',', '.') }})</span>
                            </button>
                        </div>
                    @endif
                </div>
            </section>

            <!-- BOTTOM BUTTON: TUTUP & KUNCI TRANSAKSI -->
            <div>
                @if($pembayaran->is_closed)
                    <div class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-[#F1F5F9] border border-[#E2E8F0] text-[#475569] font-semibold text-sm">
                        <span class="material-symbols-outlined text-[18px]">lock</span>
                        <span>Transaksi Ditutup &amp; Terkunci</span>
                    </div>
                @else
                    <button
                        type="button"
                        wire:click="tutupTransaksi"
                        @if($klaimPendingCount > 0) disabled @endif
                        class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-[#0F766E] hover:bg-[#115E59] disabled:bg-[#CBD5E1] disabled:cursor-not-allowed text-white font-semibold text-sm transition-colors shadow-sm cursor-pointer"
                    >
                        <span class="material-symbols-outlined text-[18px]">lock</span>
                        <span>Tutup &amp; Kunci Transaksi</span>
                    </button>
                    @if($klaimPendingCount > 0)
                        <p class="text-xs text-[#B45309] mt-2 text-center">
                            Selesaikan keputusan {{ $klaimPendingCount }} klaim berstatus diajukan sebelum menutup transaksi.
                        </p>
                    @endif
                @endif
            </div>
        </aside>
    </div>
</div>
