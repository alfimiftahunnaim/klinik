<div class="space-y-6">

    <!-- Header Page & Date Selector -->
    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-lg font-bold text-slate-900 tracking-tight">Manajemen Kehadiran & Pemindahan Dokter</h2>
            <p class="text-xs text-slate-500 mt-0.5">Atur status kehadiran dokter dan proses pengalihan pasien ke dokter pengganti (Kondisi Khusus 1)</p>
        </div>

        <div class="flex items-center gap-3">
            <div class="flex items-center gap-2 bg-slate-50 px-3 py-1.5 rounded-xl border border-slate-200">
                <label for="tanggalKehadiran" class="text-xs font-medium text-slate-600">Pilih Tanggal:</label>
                <input type="date" id="tanggalKehadiran" wire:model.live="tanggal"
                    class="text-xs bg-transparent border-0 focus:ring-0 text-slate-800 font-medium cursor-pointer">
            </div>

            <a href="{{ route('admin.dashboard') }}"
                class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-semibold transition-colors">
                <span>Dashboard</span>
            </a>
        </div>
    </div>

    <!-- Modal Pemindahan Pasien Terdaftar -->
    @if($showModalPemindahan)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-xs p-4">
            <div class="bg-white rounded-3xl max-w-lg w-full p-6 shadow-2xl border border-slate-100 relative">
                <div class="flex items-start gap-4 mb-4">
                    <div class="w-12 h-12 rounded-2xl bg-amber-100 text-amber-700 flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Perhatian: Ada Pasien Menunggu Pemeriksaan</h3>
                        <p class="text-xs text-slate-600 mt-1">
                            Dokter <strong class="text-slate-900">{{ $dokterAsalObj?->nama }}</strong> memiliki
                            <span class="inline-flex items-center px-2 py-0.5 rounded bg-rose-100 text-rose-800 font-bold font-mono">
                                {{ $jumlahPasienTerdampak }} Pasien Terdaftar
                            </span>
                            pada tanggal {{ \Carbon\Carbon::parse($tanggal)->translatedFormat('d F Y') }}.
                        </p>
                    </div>
                </div>

                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 mb-5 text-xs text-slate-600 space-y-3">
                    <p class="font-medium text-slate-800">
                        Sesuai aturan operasional klinik, pasien yang sudah mendaftar harus dialihkan ke <strong>Dokter Pengganti</strong> yang berpraktik pada hari yang sama.
                    </p>

                    <!-- Pilihan Dokter Pengganti -->
                    <div>
                        <label class="block font-semibold text-slate-800 mb-1">Pilih Dokter Pengganti (Praktik Hari {{ $hariIndonesia }}) *</label>
                        @if(count($dokterPenggantis) > 0)
                            <select wire:model="dokterPenggantiId" class="w-full px-3 py-2 text-xs bg-white border border-slate-200 rounded-xl focus:ring-2 focus:ring-emerald-500">
                                <option value="">-- Pilih Dokter Pengganti Tersedia --</option>
                                @foreach($dokterPenggantis as $pengganti)
                                    <option value="{{ $pengganti->id }}">
                                        {{ $pengganti->nama }} ({{ $pengganti->spesialis }})
                                    </option>
                                @endforeach
                            </select>
                            @error('dokterPenggantiId') <span class="text-rose-500 text-[11px] mt-0.5 block">{{ $message }}</span> @enderror
                        @else
                            <div class="p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs">
                                <strong>Tidak ada dokter pengganti!</strong> Tidak ada dokter lain yang berjadwal dan berstatus hadir pada hari {{ $hariIndonesia }}. Anda dapat membatalkan pendaftaran pasien.
                            </div>
                        @endif
                    </div>

                    <!-- Alasan Pemindahan -->
                    <div>
                        <label class="block font-semibold text-slate-800 mb-1">Alasan Pemindahan Pasien *</label>
                        <textarea wire:model="alasanPemindahan" rows="2"
                            class="w-full px-3 py-2 text-xs bg-white border border-slate-200 rounded-xl focus:ring-2 focus:ring-emerald-500"
                            placeholder="Alasan dokter tidak hadir..."></textarea>
                        @error('alasanPemindahan') <span class="text-rose-500 text-[11px] mt-0.5 block">{{ $message }}</span> @enderror
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-col sm:flex-row gap-2.5">
                    @if(count($dokterPenggantis) > 0)
                        <button type="button" wire:click="eksekusiPemindahan"
                            class="flex-1 py-2.5 px-4 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl shadow-md shadow-emerald-600/20 transition-all flex items-center justify-center gap-1.5 cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                            </svg>
                            <span>Alihkan Pasien ke Dokter Pengganti</span>
                        </button>
                    @endif

                    <button type="button" wire:click="batalkanSemuaPasienTerdampak"
                        wire:confirm="Yakin ingin membatalkan semua ({{ $jumlahPasienTerdampak }}) antrean pasien terdaftar ini?"
                        class="py-2.5 px-4 bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 font-bold text-xs rounded-xl transition-all flex items-center justify-center gap-1.5 cursor-pointer">
                        <span>Batalkan Antrean</span>
                    </button>

                    <button type="button" wire:click="tutupModal"
                        class="py-2.5 px-3 bg-slate-100 hover:bg-slate-200 text-slate-600 font-semibold text-xs rounded-xl transition-all cursor-pointer">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    @endif

    <!-- Doctors Table for Selected Day -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="p-5 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
                <h3 class="text-sm font-bold text-slate-900">
                    Jadwal & Status Kehadiran Dokter (Hari {{ $hariIndonesia }}, {{ \Carbon\Carbon::parse($tanggal)->translatedFormat('d F Y') }})
                </h3>
                <p class="text-xs text-slate-500 mt-0.5">Ubah kehadiran dokter di sini untuk mengaktifkan alur pemindahan pasien darurat</p>
            </div>
            <span class="text-xs bg-slate-100 text-slate-600 font-semibold px-2.5 py-1 rounded-full">
                {{ $dokters->count() }} Dokter Terjadwal
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 font-semibold border-b border-slate-200">
                        <th class="py-3 px-4">Kode & Dokter</th>
                        <th class="py-3 px-4">Spesialisasi</th>
                        <th class="py-3 px-4">Jam Praktik</th>
                        <th class="py-3 px-4">Antrean Pasien Menunggu</th>
                        <th class="py-3 px-4">Status Kehadiran</th>
                        <th class="py-3 px-4 text-center">Tindakan Petugas</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($dokters as $dokter)
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="py-3.5 px-4">
                                <div class="font-bold text-slate-900">{{ $dokter->nama }}</div>
                                <div class="text-[11px] text-slate-500 font-mono">{{ $dokter->kode_dokter }}</div>
                            </td>
                            <td class="py-3.5 px-4 text-slate-700 font-medium">
                                {{ $dokter->spesialis }}
                            </td>
                            <td class="py-3.5 px-4 font-mono text-emerald-700 font-medium">
                                @foreach($dokter->jadwalPrakteks as $j)
                                    <div>{{ $j->jam_mulai }} - {{ $j->jam_selesai }} WIB</div>
                                @endforeach
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="inline-flex items-center gap-1 font-mono font-bold
                                    {{ $dokter->jumlah_antrean > 0 ? 'text-blue-700 bg-blue-50 px-2 py-0.5 rounded border border-blue-200' : 'text-slate-400' }}">
                                    {{ $dokter->jumlah_antrean }} Pasien
                                </span>
                            </td>
                            <td class="py-3.5 px-4">
                                @if($dokter->status_kehadiran === 'hadir')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                        Hadir Bertugas
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-600"></span>
                                        Tidak Hadir
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                @if($dokter->status_kehadiran === 'hadir')
                                    <button type="button"
                                        wire:click="ubahStatusKehadiran({{ $dokter->id }}, 'tidak_hadir')"
                                        class="inline-flex items-center gap-1 px-3 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 rounded-lg text-xs font-semibold transition-colors cursor-pointer">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        <span>Tandai Tidak Hadir</span>
                                    </button>
                                @else
                                    <button type="button"
                                        wire:click="ubahStatusKehadiran({{ $dokter->id }}, 'hadir')"
                                        class="inline-flex items-center gap-1 px-3 py-1.5 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 rounded-lg text-xs font-semibold transition-colors cursor-pointer">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                        <span>Tandai Hadir</span>
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-slate-400">
                                Tidak ada dokter yang memiliki jadwal praktik pada hari {{ $hariIndonesia }}.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Audit Trail: Riwayat Pemindahan Dokter -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="p-5 border-b border-slate-200 flex items-center justify-between">
            <div>
                <h3 class="text-sm font-bold text-slate-900">Jejak Audit: Riwayat Pemindahan Dokter (Kondisi Khusus 1)</h3>
                <p class="text-xs text-slate-500 mt-0.5">Pencatatan resmi pemindahan pasien dari dokter berhalangan ke dokter pengganti</p>
            </div>
            <span class="text-xs bg-slate-100 text-slate-600 font-semibold px-2.5 py-1 rounded-full">
                {{ $riwayatPemindahan->count() }} Log Pemindahan
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 font-semibold border-b border-slate-200">
                        <th class="py-3 px-4">Waktu Pemindahan</th>
                        <th class="py-3 px-4">Pasien & No. RM</th>
                        <th class="py-3 px-4">Dokter Asal</th>
                        <th class="py-3 px-4">Dokter Pengganti (Tujuan)</th>
                        <th class="py-3 px-4">Alasan Pemindahan</th>
                        <th class="py-3 px-4">Petugas Administrasi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($riwayatPemindahan as $log)
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="py-3 px-4 font-mono text-slate-600">
                                {{ $log->waktu_pindah->format('d/m/Y H:i') }} WIB
                            </td>
                            <td class="py-3 px-4">
                                <div class="font-bold text-slate-900">{{ $log->pendaftaran->pasien->nama }}</div>
                                <div class="text-[11px] text-slate-500 font-mono">RM: {{ $log->pendaftaran->pasien->no_rm }} | Antrean #{{ $log->pendaftaran->nomor_antrean }}</div>
                            </td>
                            <td class="py-3 px-4">
                                <span class="text-rose-700 font-semibold">{{ $log->dokterAsal->nama }}</span>
                            </td>
                            <td class="py-3 px-4">
                                <span class="text-emerald-700 font-semibold">{{ $log->dokterTujuan->nama }}</span>
                            </td>
                            <td class="py-3 px-4 text-slate-700">
                                {{ $log->alasan }}
                            </td>
                            <td class="py-3 px-4 font-medium text-slate-800">
                                {{ $log->petugas->name }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-slate-400">
                                Belum ada riwayat pemindahan dokter pada tanggal ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
