<div class="space-y-6">

    <!-- Header Page -->
    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-lg font-bold text-slate-900 tracking-tight">Formulir Pendaftaran Rawat Jalan</h2>
            <p class="text-xs text-slate-500 mt-0.5">Pencarian data rekam medis pasien atau pendaftaran pasien baru beserta penomoran antrean</p>
        </div>
        <a href="{{ route('admin.dashboard') }}"
            class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-semibold transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            <span>Kembali ke Dashboard</span>
        </a>
    </div>

    <!-- Tiket Antrean Modal / Pop-up -->
    @if($tiketAntrean)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-xs p-4">
            <div class="bg-white rounded-3xl max-w-sm w-full p-6 shadow-2xl border border-slate-100 text-center relative overflow-hidden">
                <div class="w-16 h-16 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center mx-auto mb-3">
                    <svg class="w-9 h-9" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>

                <div class="inline-block px-3 py-1 rounded-full bg-emerald-50 text-emerald-800 text-[11px] font-bold tracking-wide uppercase mb-2">
                    Klinik Sehat Bersama
                </div>
                <h3 class="text-base font-bold text-slate-900">Nomor Antrean Pasien</h3>
                <p class="text-xs text-slate-500">{{ $tiketAntrean['tanggal'] }}</p>

                <div class="my-5 p-5 bg-gradient-to-br from-emerald-500 to-teal-600 rounded-2xl text-white shadow-lg shadow-emerald-500/25">
                    <div class="text-xs uppercase tracking-widest text-emerald-100 font-medium">Antrean Dokter</div>
                    <div class="text-5xl font-black font-mono my-1 tracking-tight">#{{ $tiketAntrean['nomor_antrean'] }}</div>
                    <div class="text-xs text-emerald-50 font-medium">{{ $tiketAntrean['dokter'] }}</div>
                    <div class="text-[11px] text-emerald-100">{{ $tiketAntrean['spesialis'] }}</div>
                </div>

                <div class="bg-slate-50 rounded-xl p-3 text-left text-xs space-y-1 text-slate-600 border border-slate-100 mb-5">
                    <div class="flex justify-between"><span class="text-slate-400">Nama Pasien:</span> <span class="font-semibold text-slate-800">{{ $tiketAntrean['pasien_nama'] }}</span></div>
                    <div class="flex justify-between"><span class="text-slate-400">No. RM:</span> <span class="font-mono font-medium text-slate-700">{{ $tiketAntrean['no_rm'] }}</span></div>
                    <div class="flex justify-between"><span class="text-slate-400">Status:</span> <span class="font-semibold text-emerald-600">Terdaftar</span></div>
                </div>

                <button type="button" wire:click="tutupTiket"
                    class="w-full py-2.5 bg-slate-900 hover:bg-slate-800 text-white rounded-xl text-xs font-semibold transition-colors cursor-pointer">
                    Tutup & Lanjutkan Pendaftaran Lain
                </button>
            </div>
        </div>
    @endif

    <!-- Form Section -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Left Column: Search & Patient Identity (2 Cols) -->
        <div class="lg:col-span-2 space-y-6">

            <!-- Card Pencarian NIK / No RM -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs">
                <div class="flex items-center gap-2 mb-3">
                    <div class="w-7 h-7 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold text-xs">
                        1
                    </div>
                    <h3 class="text-sm font-bold text-slate-900">Cari Data Pasien (NIK / No. Rekam Medis)</h3>
                </div>

                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-slate-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </span>
                    <input type="text" wire:model.live.debounce.300ms="search"
                        placeholder="Ketik Nomor Identitas (NIK) 16 digit atau Nomor RM (misal: 3201011505900001 atau RM-2026-0001)..."
                        class="w-full pl-11 pr-4 py-3 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-colors font-mono">
                </div>

                <div class="mt-2.5 flex items-center justify-between text-xs text-slate-500">
                    <span>Sistem akan mendeteksi otomatis apakah pasien sudah pernah berobat (Pasien Lama) atau Pasien Baru.</span>
                    @if($isPasienLama)
                        <button type="button" wire:click="resetPasien" class="text-rose-600 hover:underline font-medium">Batal / Ganti Pasien</button>
                    @endif
                </div>
            </div>

            <!-- Conditional Patient Display: Pasien Lama vs Form Pasien Baru -->
            @if($isPasienLama && $pasienLama)
                <!-- Card Profil Pasien Lama Ditemukan -->
                <div class="bg-gradient-to-br from-emerald-50/70 to-teal-50/40 p-6 rounded-2xl border border-emerald-200 shadow-xs">
                    <div class="flex items-center justify-between pb-4 border-b border-emerald-200/60 mb-4">
                        <div class="flex items-center gap-2">
                            <span class="px-2.5 py-1 rounded-md bg-emerald-600 text-white text-[11px] font-bold uppercase tracking-wider">
                                Pasien Lama Terdaftar
                            </span>
                            <span class="text-xs text-slate-500 font-mono">No. RM: <strong class="text-slate-800">{{ $pasienLama->no_rm }}</strong></span>
                        </div>
                        <span class="text-xs text-emerald-800 font-medium">Data Rekam Medis Siap Digunakan</span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
                        <div>
                            <span class="text-slate-500">Nama Lengkap Pasien:</span>
                            <div class="text-sm font-bold text-slate-900 mt-0.5">{{ $pasienLama->nama }}</div>
                        </div>
                        <div>
                            <span class="text-slate-500">Nomor Identitas (NIK):</span>
                            <div class="font-mono font-semibold text-slate-800 mt-0.5">{{ $pasienLama->nomor_identitas }}</div>
                        </div>
                        <div>
                            <span class="text-slate-500">Tanggal Lahir / Usia:</span>
                            <div class="font-medium text-slate-800 mt-0.5">
                                {{ $pasienLama->tanggal_lahir->format('d/m/Y') }} ({{ \Carbon\Carbon::parse($pasienLama->tanggal_lahir)->age }} tahun)
                            </div>
                        </div>
                        <div>
                            <span class="text-slate-500">Nomor Telepon:</span>
                            <div class="font-mono text-slate-800 mt-0.5">{{ $pasienLama->no_telepon }}</div>
                        </div>
                        <div class="md:col-span-2">
                            <span class="text-slate-500">Alamat Tempat Tinggal:</span>
                            <div class="text-slate-800 mt-0.5">{{ $pasienLama->alamat }}</div>
                        </div>
                    </div>

                    <!-- Asuransi Pasien Lama (Termasuk skenario 2 asuransi) -->
                    <div class="mt-4 pt-4 border-t border-emerald-200/60">
                        <div class="text-[11px] font-bold text-emerald-900 uppercase tracking-wider mb-2 flex items-center justify-between">
                            <span>Informasi Asuransi Terdaftar (Kondisi Khusus 3):</span>
                            <span>{{ $pasienLama->asuransiPasiens->count() }} Asuransi Aktif</span>
                        </div>

                        @if($pasienLama->asuransiPasiens->isNotEmpty())
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                                @foreach($pasienLama->asuransiPasiens as $asuransi)
                                    <div class="p-3 rounded-xl bg-white/90 border border-emerald-200 flex items-center justify-between">
                                        <div>
                                            <div class="font-bold text-slate-900 text-xs">{{ $asuransi->perusahaanAsuransi->nama }}</div>
                                            <div class="text-[11px] text-slate-500 font-mono">Polis: {{ $asuransi->nomor_polis }}</div>
                                        </div>
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider
                                            {{ $asuransi->prioritas === '1' ? 'bg-blue-100 text-blue-700 border border-blue-200' : 'bg-purple-100 text-purple-700 border border-purple-200' }}">
                                            Prioritas {{ $asuransi->prioritas }}
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-xs text-slate-500 italic bg-white/60 p-2.5 rounded-lg border border-emerald-200/40">
                                Pasien ini terdaftar sebagai pasien umum (tanpa asuransi).
                            </div>
                        @endif
                    </div>
                </div>
            @else
                <!-- Form Input Pasien Baru -->
                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs space-y-4">
                    <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                        <div class="flex items-center gap-2">
                            <span class="px-2.5 py-1 rounded-md bg-amber-500 text-white text-[11px] font-bold uppercase tracking-wider">
                                Pasien Baru
                            </span>
                            <span class="text-xs text-slate-500">Nomor RM akan digenerate otomatis: <strong class="text-emerald-700 font-mono">RM-{{ date('Y') }}-XXXX</strong></span>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium text-slate-700 mb-1">Nomor Identitas (NIK KTP) *</label>
                            <input type="text" wire:model="nomor_identitas" required placeholder="320101xxxxxxxxxx"
                                class="w-full px-3 py-2 text-xs bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 font-mono">
                            @error('nomor_identitas') <span class="text-rose-500 text-[11px] mt-0.5">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-slate-700 mb-1">Nama Lengkap Pasien *</label>
                            <input type="text" wire:model="nama" required placeholder="Sesuai kartu identitas"
                                class="w-full px-3 py-2 text-xs bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
                            @error('nama') <span class="text-rose-500 text-[11px] mt-0.5">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-slate-700 mb-1">Tanggal Lahir *</label>
                            <input type="date" wire:model="tanggal_lahir" required
                                class="w-full px-3 py-2 text-xs bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
                            @error('tanggal_lahir') <span class="text-rose-500 text-[11px] mt-0.5">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-slate-700 mb-1">Nomor Telepon (WhatsApp) *</label>
                            <input type="text" wire:model="no_telepon" required placeholder="08xxxxxxxxxx"
                                class="w-full px-3 py-2 text-xs bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 font-mono">
                            @error('no_telepon') <span class="text-rose-500 text-[11px] mt-0.5">{{ $message }}</span> @enderror
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-xs font-medium text-slate-700 mb-1">Alamat Domisili Lengkap *</label>
                            <textarea wire:model="alamat" rows="2" required placeholder="Nama jalan, nomor rumah, RT/RW, kelurahan, kecamatan"
                                class="w-full px-3 py-2 text-xs bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500"></textarea>
                            @error('alamat') <span class="text-rose-500 text-[11px] mt-0.5">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <!-- Asuransi Pasien Baru (Mendukung hingga 2 Asuransi) -->
                    <div class="pt-3 border-t border-slate-100">
                        <div class="text-xs font-bold text-slate-800 mb-2 flex items-center justify-between">
                            <span>Informasi Asuransi (Opsional - Mendukung hingga 2 Asuransi)</span>
                            <span class="text-[11px] text-slate-400 font-normal">Kondisi Khusus 3: Dual Asuransi</span>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Asuransi 1 (Primer) -->
                            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 space-y-2">
                                <div class="text-[11px] font-semibold text-slate-700">Asuransi Primer (Prioritas 1)</div>
                                <select wire:model="asuransi_1_id" class="w-full px-2.5 py-1.5 text-xs bg-white border border-slate-200 rounded-lg">
                                    <option value="">-- Tanpa Asuransi Primer --</option>
                                    @foreach($perusahaanAsuransis as $perusahaan)
                                        <option value="{{ $perusahaan->id }}">{{ $perusahaan->nama }} ({{ $perusahaan->kode_asuransi }})</option>
                                    @endforeach
                                </select>
                                <input type="text" wire:model="nomor_polis_1" placeholder="Nomor Kartu / Polis Asuransi 1"
                                    class="w-full px-2.5 py-1.5 text-xs bg-white border border-slate-200 rounded-lg font-mono">
                            </div>

                            <!-- Asuransi 2 (Sekunder) -->
                            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 space-y-2">
                                <div class="text-[11px] font-semibold text-slate-700">Asuransi Sekunder (Prioritas 2)</div>
                                <select wire:model="asuransi_2_id" class="w-full px-2.5 py-1.5 text-xs bg-white border border-slate-200 rounded-lg">
                                    <option value="">-- Tanpa Asuransi Sekunder --</option>
                                    @foreach($perusahaanAsuransis as $perusahaan)
                                        <option value="{{ $perusahaan->id }}">{{ $perusahaan->nama }} ({{ $perusahaan->kode_asuransi }})</option>
                                    @endforeach
                                </select>
                                <input type="text" wire:model="nomor_polis_2" placeholder="Nomor Kartu / Polis Asuransi 2"
                                    class="w-full px-2.5 py-1.5 text-xs bg-white border border-slate-200 rounded-lg font-mono">
                            </div>
                        </div>
                    </div>
                </div>
            @endif

        </div>

        <!-- Right Column: Appointment & Doctor Selection (1 Col) -->
        <div class="space-y-6">

            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs space-y-4">
                <div class="flex items-center gap-2 pb-3 border-b border-slate-100">
                    <div class="w-7 h-7 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold text-xs">
                        2
                    </div>
                    <h3 class="text-sm font-bold text-slate-900">Pilih Jadwal & Dokter Tujuan</h3>
                </div>

                <!-- Tanggal Berobat -->
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Tanggal Kunjungan / Berobat *</label>
                    <input type="date" wire:model.live="tanggal_daftar" min="{{ date('Y-m-d') }}" required
                        class="w-full px-3 py-2 text-xs bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 font-medium">
                    <div class="mt-1 text-[11px] text-emerald-700 font-semibold">
                        Hari kunjungan: {{ $hariPilihan }}
                    </div>
                </div>

                <!-- Pilihan Dokter -->
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1.5">Dokter yang Praktik (Hari {{ $hariPilihan }}) *</label>

                    @if($doktersTersedia->isNotEmpty())
                        <div class="space-y-2">
                            @foreach($doktersTersedia as $dokter)
                                <label class="flex items-start gap-3 p-3 rounded-xl border cursor-pointer transition-colors
                                    {{ $dokter_id === $dokter->id ? 'border-emerald-600 bg-emerald-50/50 ring-2 ring-emerald-500/20' : 'border-slate-200 hover:border-slate-300 hover:bg-slate-50' }}">
                                    <input type="radio" wire:model.live="dokter_id" value="{{ $dokter->id }}" class="mt-0.5 text-emerald-600 focus:ring-emerald-500">
                                    <div class="text-xs">
                                        <div class="font-bold text-slate-900">{{ $dokter->nama }}</div>
                                        <div class="text-slate-500 text-[11px]">{{ $dokter->spesialis }}</div>
                                        @foreach($dokter->jadwalPrakteks as $j)
                                            <div class="text-[10px] text-emerald-700 font-mono mt-0.5">
                                                ⏱ Jam: {{ $j->jam_mulai }} - {{ $j->jam_selesai }} WIB
                                            </div>
                                        @endforeach
                                    </div>
                                </label>
                            @endforeach
                        </div>
                        @error('dokter_id') <span class="text-rose-500 text-[11px] mt-1 block">{{ $message }}</span> @enderror
                    @else
                        <div class="p-3.5 rounded-xl bg-amber-50 border border-amber-200 text-xs text-amber-800">
                            <div class="font-semibold mb-0.5">Tidak ada dokter bertugas</div>
                            Tidak ada dokter yang memiliki jadwal atau dokter berstatus tidak hadir pada hari {{ $hariPilihan }}. Silakan pilih tanggal lain.
                        </div>
                    @endif
                </div>

                <!-- Tombol Submit -->
                <div class="pt-3 border-t border-slate-100">
                    <button type="button" wire:click="simpanPendaftaran"
                        @if($doktersTersedia->isEmpty() || ! $dokter_id) disabled @endif
                        class="w-full py-3 px-4 bg-emerald-600 hover:bg-emerald-700 disabled:bg-slate-300 disabled:cursor-not-allowed text-white font-bold text-xs rounded-xl shadow-md shadow-emerald-600/20 transition-all flex items-center justify-center gap-2 cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span>Konfirmasi & Terbitkan Antrean</span>
                    </button>
                </div>
            </div>

        </div>

    </div>

</div>
