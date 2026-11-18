<div class="space-y-6">

    <!-- Top Action & Date Filter -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
        <div>
            <h2 class="text-lg font-bold text-slate-900 tracking-tight">Dashboard Pelayanan Loket & Antrean</h2>
            <p class="text-xs text-slate-500 mt-0.5">Pemantauan antrean rawat jalan dan status pelayanan pasien hari ini</p>
        </div>

        <div class="flex items-center gap-3">
            <div class="flex items-center gap-2 bg-slate-50 px-3 py-1.5 rounded-xl border border-slate-200">
                <label for="tanggalFilter" class="text-xs font-medium text-slate-600">Tanggal:</label>
                <input type="date" id="tanggalFilter" wire:model.live="tanggal"
                    class="text-xs bg-transparent border-0 focus:ring-0 text-slate-800 font-medium cursor-pointer">
            </div>

            <a href="{{ route('admin.pendaftaran') }}"
                class="inline-flex items-center gap-2 px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-semibold shadow-sm transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                <span>Daftar Pasien Baru</span>
            </a>
        </div>
    </div>

    <!-- Stat Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Card 1: Total Terdaftar -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Pasien Menunggu</p>
                <p class="text-2xl font-bold text-slate-900 mt-1">{{ $totalTerdaftar }}</p>
                <p class="text-[11px] text-blue-600 font-medium mt-1">Status: Terdaftar</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                </svg>
            </div>
        </div>

        <!-- Card 2: Dokter Bertugas -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Dokter Bertugas</p>
                <p class="text-2xl font-bold text-slate-900 mt-1">{{ $dokterBertugas }}</p>
                <p class="text-[11px] text-emerald-600 font-medium mt-1">Hari {{ $hariIndonesia }} (Hadir)</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
            </div>
        </div>

        <!-- Card 3: Antrean Selesai -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Antrean Selesai</p>
                <p class="text-2xl font-bold text-slate-900 mt-1">{{ $totalSelesai }}</p>
                <p class="text-[11px] text-teal-600 font-medium mt-1">Pemeriksaan rampung</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-teal-50 text-teal-600 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
        </div>

        <!-- Card 4: Antrean Dibatalkan -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Dibatalkan</p>
                <p class="text-2xl font-bold text-slate-900 mt-1">{{ $totalDibatalkan }}</p>
                <p class="text-[11px] text-rose-600 font-medium mt-1">Kondisi Khusus 5</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
        </div>
    </div>

    <!-- Table Antrean Hari Ini -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="p-5 border-b border-slate-200 flex items-center justify-between">
            <div>
                <h3 class="text-sm font-bold text-slate-900">Daftar Antrean Pasien ({{ \Carbon\Carbon::parse($tanggal)->translatedFormat('l, d F Y') }})</h3>
                <p class="text-xs text-slate-500 mt-0.5">Kelola antrean dan tangani pembatalan pemeriksaan</p>
            </div>
            <span class="text-xs bg-slate-100 text-slate-600 font-semibold px-2.5 py-1 rounded-full">
                Total: {{ $antreans->count() }} Pendaftaran
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 font-semibold border-b border-slate-200">
                        <th class="py-3 px-4">No. Antrean</th>
                        <th class="py-3 px-4">No. RM & Pasien</th>
                        <th class="py-3 px-4">Dokter Pemeriksa</th>
                        <th class="py-3 px-4">Waktu Daftar</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-center">Aksi Cepat</th>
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
                                <div class="font-semibold text-slate-900">{{ $antrean->pasien->nama }}</div>
                                <div class="text-[11px] text-slate-500 font-mono">RM: {{ $antrean->pasien->no_rm }} | NIK: {{ $antrean->pasien->nomor_identitas }}</div>
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="font-medium text-slate-800">{{ $antrean->dokter->nama }}</div>
                                <div class="text-[11px] text-slate-500">{{ $antrean->dokter->spesialis }}</div>
                            </td>
                            <td class="py-3.5 px-4 text-slate-600 font-mono">
                                {{ $antrean->created_at->format('H:i') }} WIB
                            </td>
                            <td class="py-3.5 px-4">
                                @if($antrean->status === 'terdaftar')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-blue-50 text-blue-700 border border-blue-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-blue-600 animate-pulse"></span>
                                        Terdaftar
                                    </span>
                                @elseif($antrean->status === 'selesai')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                        Selesai
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-600"></span>
                                        Dibatalkan
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                @if($antrean->status === 'terdaftar')
                                    <button type="button"
                                        wire:click="batalkanPendaftaran({{ $antrean->id }})"
                                        wire:confirm="Yakin ingin membatalkan pendaftaran pasien {{ $antrean->pasien->nama }} (Antrean #{{ $antrean->nomor_antrean }})?"
                                        class="inline-flex items-center gap-1 px-3 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 rounded-lg text-xs font-medium transition-colors cursor-pointer">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                        <span>Batalkan</span>
                                    </button>
                                @else
                                    <span class="text-[11px] text-slate-400 italic">- Tidak ada aksi -</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-slate-400">
                                <div class="w-12 h-12 mx-auto mb-3 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                    </svg>
                                </div>
                                <div class="font-medium text-slate-600">Belum ada antrean pendaftaran pada tanggal ini.</div>
                                <p class="text-xs text-slate-400 mt-1">Silakan gunakan tombol "Daftar Pasien Baru" untuk menambah pasien.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
