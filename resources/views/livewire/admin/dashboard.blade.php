<div class="space-y-6">
    <!-- TOP BAR -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pb-2 border-b border-[#E2E8F0]/60">
        <div>
            <h1 class="text-[28px] font-semibold text-[#0F172A] tracking-tight">Dashboard &amp; Antrean Loket</h1>
            <p class="text-xs text-[#475569] mt-0.5">
                Pantau antrean pasien dan beban pelayanan dokter
                (<span class="font-medium text-[#0F172A] tabular-nums">{{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }}</span>
                @if($startDate !== $endDate)
                    &ndash; <span class="font-medium text-[#0F172A] tabular-nums">{{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}</span>
                @endif)
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('admin.pendaftaran') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-[#0F766E] hover:bg-[#115E59] text-white font-medium text-[13px] transition-colors shadow-sm shrink-0">
                <span class="material-symbols-outlined text-[18px]">add</span>
                <span>Pendaftaran Baru</span>
            </a>
        </div>
    </div>

    <!-- FILTER TOOLBAR -->
    <section class="bg-white border border-[#E2E8F0] rounded-xl p-4 shadow-sm space-y-3">
        <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-3">
            <!-- Preset Rentang Waktu -->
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
                        <input type="date" wire:model.live="tanggal" aria-label="Pilih tanggal antrean" class="pl-8 pr-2.5 py-1.5 rounded-lg bg-white border border-[#E2E8F0] text-[#0F172A] text-xs focus:border-[#0F766E] focus:outline-none">
                    </div>
                @elseif($presetRentang === 'kustom')
                    <div class="flex flex-wrap items-center gap-2 ml-1">
                        <input type="date" wire:model.live="tanggalMulai" aria-label="Tanggal mulai" class="px-2.5 py-1.5 rounded-lg bg-white border border-[#E2E8F0] text-[#0F172A] text-xs focus:border-[#0F766E] focus:outline-none">
                        <span class="text-xs text-[#64748B]">s/d</span>
                        <input type="date" wire:model.live="tanggalSelesai" aria-label="Tanggal selesai" class="px-2.5 py-1.5 rounded-lg bg-white border border-[#E2E8F0] text-[#0F172A] text-xs focus:border-[#0F766E] focus:outline-none">
                    </div>
                @endif
            </div>

            <!-- Filter Status, Dokter & Search -->
            <div class="flex flex-wrap items-center gap-2.5">
                <select wire:model.live="filterStatus" aria-label="Filter status antrean" class="px-3 py-1.5 rounded-lg bg-white border border-[#E2E8F0] text-xs text-[#0F172A] focus:border-[#0F766E] focus:outline-none">
                    <option value="semua">Semua Status</option>
                    <option value="terdaftar">Belum Diperiksa (Terdaftar)</option>
                    <option value="selesai">Sudah Diperiksa (Selesai)</option>
                    <option value="dibatalkan">Dibatalkan</option>
                </select>

                <select wire:model.live="filterDokterId" aria-label="Filter dokter" class="px-3 py-1.5 rounded-lg bg-white border border-[#E2E8F0] text-xs text-[#0F172A] focus:border-[#0F766E] focus:outline-none">
                    <option value="">Semua Dokter</option>
                    @foreach($dokters as $dokter)
                        <option value="{{ $dokter->id }}">{{ $dokter->nama }}</option>
                    @endforeach
                </select>

                <div class="relative min-w-[220px] flex-1 sm:flex-initial">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-[#475569] material-symbols-outlined text-[16px] pointer-events-none">search</span>
                    <input type="text"
                        wire:model.live.debounce.300ms="search"
                        placeholder="Cari nama / No. RM / NIK..."
                        class="w-full pl-8 pr-3 py-1.5 rounded-lg bg-white border border-[#E2E8F0] text-xs text-[#0F172A] focus:border-[#0F766E] focus:outline-none">
                </div>

                @if($filterStatus !== 'semua' || $filterDokterId !== '' || $search !== '' || $presetRentang !== 'hari_ini')
                    <button type="button" wire:click="resetFilter" class="px-2.5 py-1.5 rounded-lg border border-[#E2E8F0] bg-[#F8FAFC] hover:bg-[#F1F5F9] text-xs font-medium text-[#475569] cursor-pointer">
                        Reset
                    </button>
                @endif
            </div>
        </div>
    </section>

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
                <span class="text-[40px] text-[#0F172A] tabular-nums font-bold leading-none">{{ $totalTerdaftar ?? 0 }}</span>
                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-[#F1F5F9] text-[#475569]">Terdaftar</span>
            </div>
        </article>

        <article class="bg-white border border-[#E2E8F0] rounded-xl p-5 shadow-sm flex flex-col justify-between">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-medium text-[#475569]">Dokter Bertugas ({{ $hariIndonesia }})</span>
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
                <span class="text-[40px] text-[#0F172A] tabular-nums font-bold leading-none">{{ $totalSelesai ?? 0 }}</span>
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
                <span class="text-[40px] text-[#0F172A] tabular-nums font-bold leading-none">{{ $totalDibatalkan ?? 0 }}</span>
                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-[#FFF1F2] text-[#BE123C]">Dibatalkan</span>
            </div>
        </article>
    </section>

    <!-- DISTRIBUSI ANTREAN PER DOKTER -->
    <section class="bg-white border border-[#E2E8F0] rounded-xl shadow-sm overflow-hidden">
        <div class="p-5 border-b border-[#E2E8F0] flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h2 class="text-lg font-semibold text-[#0F172A]">Distribusi Antrean per Dokter</h2>
                <p class="text-xs text-[#64748B]">Pantauan beban antrean real-time per dokter beserta status kehadiran ({{ $hariIndonesia }})</p>
            </div>
            <span class="text-xs text-[#475569] font-medium bg-[#F8FAFC] border border-[#E2E8F0] px-3 py-1 rounded-full tabular-nums self-start sm:self-auto">
                {{ $distribusiDokter->count() }} Dokter
            </span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 p-5">
            @foreach($distribusiDokter as $dist)
                <article class="border rounded-xl p-4 transition-colors {{ (string) $filterDokterId === (string) $dist['dokter_id'] ? 'border-[#0F766E] bg-[#F0FDFA]/40' : 'border-[#E2E8F0] bg-[#F8FAFC]/50' }}">
                    <div class="flex items-start justify-between gap-2 mb-3">
                        <div class="min-w-0">
                            <h3 class="text-sm font-semibold text-[#0F172A] truncate">{{ $dist['nama'] }}</h3>
                            <p class="text-xs text-[#64748B] truncate">{{ $dist['spesialis'] }}</p>
                        </div>
                        @if($dist['status_hadir'] === 'hadir')
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-medium bg-[#ECFDF5] text-[#047857] shrink-0">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#047857]"></span>
                                {{ $dist['label_hadir'] }}
                            </span>
                        @elseif($dist['status_hadir'] === 'tidak_hadir')
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-medium bg-[#FFF1F2] text-[#BE123C] shrink-0">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#BE123C]"></span>
                                {{ $dist['label_hadir'] }}
                            </span>
                        @else
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium bg-[#F1F5F9] text-[#64748B] shrink-0">
                                {{ $dist['label_hadir'] }}
                            </span>
                        @endif
                    </div>

                    <div class="grid grid-cols-3 gap-2 text-center">
                        <div class="rounded-lg bg-white border border-[#E2E8F0] py-2 px-1">
                            <span class="block text-[11px] text-[#64748B]">Menunggu</span>
                            <span class="text-base font-bold text-[#0F172A] tabular-nums">{{ $dist['terdaftar'] }}</span>
                        </div>
                        <div class="rounded-lg bg-white border border-[#E2E8F0] py-2 px-1">
                            <span class="block text-[11px] text-[#047857]">Selesai</span>
                            <span class="text-base font-bold text-[#047857] tabular-nums">{{ $dist['selesai'] }}</span>
                        </div>
                        <div class="rounded-lg bg-white border border-[#E2E8F0] py-2 px-1">
                            <span class="block text-[11px] text-[#BE123C]">Batal</span>
                            <span class="text-base font-bold text-[#BE123C] tabular-nums">{{ $dist['dibatalkan'] }}</span>
                        </div>
                    </div>

                    <div class="mt-3 flex items-center justify-between text-xs">
                        <span class="text-[#64748B] tabular-nums">Total: <strong class="text-[#0F172A]">{{ $dist['total'] }}</strong> kunjungan</span>
                        @if((string) $filterDokterId === (string) $dist['dokter_id'])
                            <button type="button" wire:click="$set('filterDokterId', '')" class="text-[#0F766E] font-medium hover:underline cursor-pointer">
                                Tampilkan Semua
                            </button>
                        @else
                            <button type="button" wire:click="$set('filterDokterId', '{{ $dist['dokter_id'] }}')" class="text-[#0F766E] font-medium hover:underline cursor-pointer">
                                Filter Dokter Ini
                            </button>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    <!-- DATA TABLE CARD -->
    <section class="bg-white border border-[#E2E8F0] rounded-xl shadow-sm overflow-hidden">
        <div class="p-5 border-b border-[#E2E8F0] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <h2 class="text-[22px] font-semibold text-[#0F172A]">Daftar Antrean</h2>
            <span class="text-xs text-[#475569] font-medium bg-[#F8FAFC] border border-[#E2E8F0] px-3 py-1 rounded-full tabular-nums">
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
                                <span class="inline-flex items-center justify-center min-w-9 h-9 px-2.5 rounded-lg bg-[#F0FDFA] text-[#0F766E] font-bold text-sm border border-[#0F766E]/20 tabular-nums">
                                    #{{ $item->nomor_antrean }}
                                </span>
                                @if($startDate !== $endDate)
                                    <div class="text-[11px] text-[#64748B] tabular-nums mt-1">
                                        {{ $item->tanggal_daftar?->format('d/m/Y') }}
                                    </div>
                                @endif
                            </td>
                            <td class="py-4 px-6">
                                <div class="font-medium text-[#0F172A]">{{ $item->pasien->nama }}</div>
                                <div class="text-xs text-[#64748B] flex items-center gap-1.5 mt-0.5 tabular-nums">
                                    <span>RM: {{ $item->pasien->no_rm }}</span>
                                    <span>&bull;</span>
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
                                    <span class="text-xs text-[#94A3B8]">&mdash;</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-[#64748B]">
                                <div class="w-12 h-12 mx-auto mb-3 rounded-full bg-[#F1F5F9] text-[#94A3B8] flex items-center justify-center">
                                    <span class="material-symbols-outlined text-[24px]">inbox</span>
                                </div>
                                <p class="font-medium text-[#0F172A] text-sm">Tidak ada antrean yang cocok dengan filter</p>
                                <p class="text-xs text-[#64748B] mt-1">Ubah filter tanggal/status atau klik "+ Pendaftaran Baru".</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
