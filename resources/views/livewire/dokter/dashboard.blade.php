<div class="space-y-6">

    <!-- Header Dokter & Filter Tanggal -->
    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold text-xl shadow-xs">
                    👨‍⚕️
                </div>
                <div>
                    <h2 class="text-lg font-bold text-slate-900 tracking-tight">{{ $dokter?->nama ?? auth()->user()->name }}</h2>
                    <p class="text-xs text-slate-500">
                        {{ $dokter?->spesialis ?? 'Dokter Praktik' }} &bull; Kode: <span class="font-mono font-semibold text-slate-700">{{ $dokter?->kode_dokter ?? '-' }}</span>
                    </p>
                </div>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <div class="flex items-center gap-2 bg-slate-50 px-3 py-1.5 rounded-xl border border-slate-200">
                <label for="tanggalDokter" class="text-xs font-medium text-slate-600">Tanggal Antrean:</label>
                <input type="date" id="tanggalDokter" wire:model.live="tanggal"
                    class="text-xs bg-transparent border-0 focus:ring-0 text-slate-800 font-medium cursor-pointer">
            </div>
        </div>
    </div>

    <!-- Stat Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Card 1: Menunggu Periksa -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Menunggu Periksa</p>
                <p class="text-2xl font-bold text-slate-900 mt-1">{{ $totalTerdaftar }}</p>
                <p class="text-[11px] text-blue-600 font-medium mt-1">Status: Terdaftar</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
        </div>

        <!-- Card 2: Sudah Diperiksa -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Selesai Diperiksa</p>
                <p class="text-2xl font-bold text-slate-900 mt-1">{{ $totalSelesai }}</p>
                <p class="text-[11px] text-emerald-600 font-medium mt-1">Pemeriksaan rampung</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
        </div>

        <!-- Card 3: Pasien Pindahan (Kondisi Khusus 1) -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Pasien Pindahan</p>
                <p class="text-2xl font-bold text-slate-900 mt-1">{{ $totalPindahan }}</p>
                <p class="text-[11px] text-amber-600 font-medium mt-1">Dari dokter lain</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                </svg>
            </div>
        </div>

        <!-- Card 4: Dibatalkan (Kondisi Khusus 5) -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Batal / Absen</p>
                <p class="text-2xl font-bold text-slate-900 mt-1">{{ $totalDibatalkan }}</p>
                <p class="text-[11px] text-rose-600 font-medium mt-1">Status: Dibatalkan</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
        </div>
    </div>

    <!-- Table Antrean Pasien Hari Ini -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="p-5 border-b border-slate-200 flex items-center justify-between">
            <div>
                <h3 class="text-sm font-bold text-slate-900">
                    Antrean Pasien Anda ({{ \Carbon\Carbon::parse($tanggal)->translatedFormat('l, d F Y') }})
                </h3>
                <p class="text-xs text-slate-500 mt-0.5">Daftar pasien yang terdaftar untuk konsultasi dan pemeriksaan dengan Anda</p>
            </div>
            <span class="text-xs bg-slate-100 text-slate-700 font-semibold px-2.5 py-1 rounded-full">
                Total: {{ $antreans->count() }} Pasien
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 font-semibold border-b border-slate-200">
                        <th class="py-3 px-4">No. Antrean</th>
                        <th class="py-3 px-4">Data Pasien</th>
                        <th class="py-3 px-4">Jaminan / Asuransi</th>
                        <th class="py-3 px-4">Status & Catatan Alur</th>
                        <th class="py-3 px-4 text-center">Tindakan Medis</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($antreans as $antrean)
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="py-3.5 px-4 font-mono font-bold text-sm text-slate-800">
                                <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    #{{ $antrean->nomor_antrean }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="font-bold text-slate-900">{{ $antrean->pasien->nama }}</div>
                                <div class="text-[11px] text-slate-500 font-mono">
                                    RM: {{ $antrean->pasien->no_rm }} &bull; NIK: {{ $antrean->pasien->nomor_identitas }}
                                </div>
                                <div class="text-[11px] text-slate-600 mt-0.5">
                                    Usia: {{ \Carbon\Carbon::parse($antrean->pasien->tanggal_lahir)->age }} tahun (Lahir: {{ $antrean->pasien->tanggal_lahir->format('d/m/Y') }})
                                </div>
                            </td>
                            <td class="py-3.5 px-4">
                                @if($antrean->pasien->asuransiPasiens->isNotEmpty())
                                    <div class="space-y-1">
                                        @foreach($antrean->pasien->asuransiPasiens as $asuransi)
                                            <div class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded text-[11px] font-medium
                                                {{ $asuransi->prioritas === '1' ? 'bg-blue-50 text-blue-700 border border-blue-200' : 'bg-purple-50 text-purple-700 border border-purple-200' }}">
                                                <span>{{ $asuransi->perusahaanAsuransi->nama }}</span>
                                                <span class="text-[10px] font-mono">({{ $asuransi->nomor_polis }})</span>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <span class="inline-block px-2 py-0.5 rounded text-[11px] font-medium bg-slate-100 text-slate-600">
                                        Umum / Mandiri
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4">
                                <div>
                                    @if($antrean->status === 'terdaftar')
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-blue-50 text-blue-700 border border-blue-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-blue-600 animate-pulse"></span>
                                            Menunggu Diperiksa
                                        </span>
                                    @elseif($antrean->status === 'selesai')
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                            Selesai Diperiksa
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-rose-600"></span>
                                            Dibatalkan
                                        </span>
                                    @endif
                                </div>

                                <!-- Indikator Pasien Pindahan (Kondisi Khusus 1) -->
                                @if($antrean->pemindahanDokters->isNotEmpty())
                                    @php $lastPindah = $antrean->pemindahanDokters->last(); @endphp
                                    <div class="mt-1.5 inline-flex items-center gap-1 px-2 py-0.5 rounded bg-amber-50 border border-amber-200 text-[10px] text-amber-800 font-medium">
                                        <svg class="w-3 h-3 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                                        </svg>
                                        <span>Pindahan dari {{ $lastPindah->dokterAsal->nama }}</span>
                                    </div>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                @if($antrean->status === 'terdaftar')
                                    <a href="{{ route('dokter.periksa', $antrean->id) }}"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-xs font-semibold shadow-xs transition-colors">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                                        </svg>
                                        <span>Panggil & Periksa</span>
                                    </a>
                                @elseif($antrean->status === 'selesai')
                                    <a href="{{ route('dokter.riwayat', $antrean->id) }}"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-xs font-semibold transition-colors">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                        </svg>
                                        <span>Detail / Revisi Diagnosis</span>
                                    </a>
                                @else
                                    <span class="text-[11px] text-slate-400 italic">- Dibatalkan -</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-slate-400">
                                <div class="w-12 h-12 mx-auto mb-3 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                    </svg>
                                </div>
                                <div class="font-medium text-slate-600">Tidak ada antrean pasien untuk Anda pada tanggal ini.</div>
                                <p class="text-xs text-slate-400 mt-1">Pilih tanggal lain atau tunggu loket mendaftarkan pasien.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
