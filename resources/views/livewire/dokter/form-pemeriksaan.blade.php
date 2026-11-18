<div class="space-y-6">

    <!-- Top Navigation & Page Title -->
    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <span class="inline-flex items-center justify-center w-7 h-7 rounded-lg bg-emerald-100 text-emerald-700 font-bold text-xs">
                    #{{ $pendaftaran->nomor_antrean }}
                </span>
                <h2 class="text-lg font-bold text-slate-900 tracking-tight">Formulir Pemeriksaan Medis Pasien</h2>
            </div>
            <p class="text-xs text-slate-500 mt-0.5">Catat keluhan klinis, diagnosis ICD-10, tindakan medis, serta peresepan obat pasien</p>
        </div>

        <a href="{{ route('dokter.dashboard') }}"
            class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-semibold transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            <span>Kembali ke Antrean</span>
        </a>
    </div>

    <!-- Banner Pasien Pindahan (Kondisi Khusus 1) -->
    @if($pendaftaran->pemindahanDokters->isNotEmpty())
        @php $pindah = $pendaftaran->pemindahanDokters->last(); @endphp
        <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-xs text-amber-900 flex items-start gap-3 shadow-xs">
            <div class="w-8 h-8 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                </svg>
            </div>
            <div>
                <div class="font-bold text-amber-950">Pasien Dialihkan (Kondisi Khusus 1)</div>
                <div class="mt-0.5 text-amber-800">
                    Pasien ini dialihkan dari <strong>{{ $pindah->dokterAsal->nama }}</strong> karena berhalangan hadir.
                    <span class="block mt-0.5 text-[11px] text-amber-700">Alasan: {{ $pindah->alasan }} (Waktu alih: {{ $pindah->waktu_pindah->format('d/m/Y H:i') }} WIB oleh {{ $pindah->petugas->name }})</span>
                </div>
            </div>
        </div>
    @endif

    <!-- Kartu Informasi Pasien -->
    <div class="bg-gradient-to-br from-emerald-50/60 to-teal-50/40 p-6 rounded-2xl border border-emerald-200 shadow-xs">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between pb-3.5 border-b border-emerald-200/60 gap-2 mb-4">
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-0.5 rounded bg-emerald-600 text-white text-[11px] font-bold uppercase tracking-wider">
                    Profil Rekam Medis
                </span>
                <span class="font-mono text-xs text-slate-600">No. RM: <strong class="text-slate-900">{{ $pendaftaran->pasien->no_rm }}</strong></span>
            </div>
            <div class="text-xs text-emerald-800 font-semibold font-mono">
                Antrean Dokter: #{{ $pendaftaran->nomor_antrean }} &bull; Tanggal: {{ $pendaftaran->tanggal_daftar->format('d/m/Y') }}
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 text-xs">
            <div>
                <span class="text-slate-500">Nama Pasien:</span>
                <div class="font-bold text-slate-900 text-sm mt-0.5">{{ $pendaftaran->pasien->nama }}</div>
            </div>
            <div>
                <span class="text-slate-500">Nomor Identitas (NIK):</span>
                <div class="font-mono font-medium text-slate-800 mt-0.5">{{ $pendaftaran->pasien->nomor_identitas }}</div>
            </div>
            <div>
                <span class="text-slate-500">Usia & Tanggal Lahir:</span>
                <div class="font-medium text-slate-800 mt-0.5">
                    {{ \Carbon\Carbon::parse($pendaftaran->pasien->tanggal_lahir)->age }} tahun ({{ $pendaftaran->pasien->tanggal_lahir->format('d/m/Y') }})
                </div>
            </div>
            <div>
                <span class="text-slate-500">No. Telepon:</span>
                <div class="font-mono text-slate-800 mt-0.5">{{ $pendaftaran->pasien->no_telepon }}</div>
            </div>
            <div class="sm:col-span-2">
                <span class="text-slate-500">Alamat Tempat Tinggal:</span>
                <div class="text-slate-800 mt-0.5">{{ $pendaftaran->pasien->alamat }}</div>
            </div>
            <div class="sm:col-span-2">
                <span class="text-slate-500">Jaminan / Asuransi (Kondisi Khusus 3):</span>
                <div class="mt-1 flex flex-wrap gap-2">
                    @forelse($pendaftaran->pasien->asuransiPasiens as $asuransi)
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-semibold
                            {{ $asuransi->prioritas === '1' ? 'bg-blue-100 text-blue-800 border border-blue-200' : 'bg-purple-100 text-purple-800 border border-purple-200' }}">
                            <span>{{ $asuransi->perusahaanAsuransi->nama }}</span>
                            <span class="text-[10px] font-mono font-normal">({{ $asuransi->nomor_polis }})</span>
                            <span class="text-[9px] uppercase tracking-wider bg-white/80 px-1 py-0.2 rounded font-bold">P{{ $asuransi->prioritas }}</span>
                        </span>
                    @empty
                        <span class="text-slate-500 italic">Pasien Umum / Non-Asuransi</span>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Form Input Pemeriksaan -->
    <form wire:submit.prevent="simpanPemeriksaan" class="space-y-6">

        <!-- 1. Anamnesis & Pemeriksaan Fisik -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs space-y-4">
            <div class="flex items-center gap-2 pb-3 border-b border-slate-100">
                <div class="w-7 h-7 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold text-xs">
                    1
                </div>
                <h3 class="text-sm font-bold text-slate-900">Anamnesis & Hasil Pemeriksaan Klinis</h3>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-800 mb-1">Keluhan Utama & Riwayat Penyakit *</label>
                    <textarea wire:model="keluhan" rows="3" required
                        placeholder="Contoh: Pasien mengeluh demam sejak 3 hari, batuk berdahak, nyeri tenggorokan..."
                        class="w-full px-3 py-2 text-xs bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500"></textarea>
                    @error('keluhan') <span class="text-rose-500 text-[11px] mt-0.5 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-800 mb-1">Hasil Pemeriksaan Klinis & Fisik *</label>
                    <textarea wire:model="hasil_pemeriksaan" rows="3" required
                        placeholder="Contoh: TD 120/80 mmHg, Nadi 84x/m, Suhu 38.2C, Faring hiperemis, Wheezing (-)..."
                        class="w-full px-3 py-2 text-xs bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500"></textarea>
                    @error('hasil_pemeriksaan') <span class="text-rose-500 text-[11px] mt-0.5 block">{{ $message }}</span> @enderror
                </div>

                <div class="md:col-span-2">
                    <label class="block text-xs font-semibold text-slate-800 mb-1">Catatan Tambahan / Edukasi Pasien (Opsional)</label>
                    <textarea wire:model="catatan_tambahan" rows="2"
                        placeholder="Contoh: Disarankan perbanyak istirahat, hindari makanan pedas, kontrol ulang jika demam berlanjut..."
                        class="w-full px-3 py-2 text-xs bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500"></textarea>
                    @error('catatan_tambahan') <span class="text-rose-500 text-[11px] mt-0.5 block">{{ $message }}</span> @enderror
                </div>
            </div>
        </div>

        <!-- 2. Multi-Diagnosis Dinamis (ICD-10) -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <div class="flex items-center gap-2">
                    <div class="w-7 h-7 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold text-xs">
                        2
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-slate-900">Diagnosis Klinis (Katalog ICD-10) *</h3>
                        <p class="text-[11px] text-slate-500">Satu pemeriksaan dapat memiliki lebih dari satu diagnosis</p>
                    </div>
                </div>

                <button type="button" wire:click="tambahDiagnosis"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 rounded-xl text-xs font-semibold transition-colors cursor-pointer">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    <span>+ Tambah Diagnosis</span>
                </button>
            </div>

            <div class="space-y-3">
                @foreach($diagnosisList as $index => $item)
                    <div class="flex items-center gap-3 p-3 rounded-xl bg-slate-50 border border-slate-200">
                        <span class="w-6 h-6 rounded-md bg-slate-200 text-slate-700 flex items-center justify-center text-xs font-bold shrink-0">
                            {{ $index + 1 }}
                        </span>

                        <div class="flex-1">
                            <select wire:model="diagnosisList.{{ $index }}.diagnosis_id" required
                                class="w-full px-3 py-2 text-xs bg-white border border-slate-200 rounded-xl focus:ring-2 focus:ring-emerald-500">
                                <option value="">-- Pilih Kode & Diagnosis ICD-10 --</option>
                                @foreach($katalogDiagnoses as $diag)
                                    <option value="{{ $diag->id }}">
                                        [{{ $diag->kode_icd }}] {{ $diag->nama_diagnosis }}
                                    </option>
                                @endforeach
                            </select>
                            @error("diagnosisList.{$index}.diagnosis_id")
                                <span class="text-rose-500 text-[11px] mt-0.5 block">{{ $message }}</span>
                            @enderror
                        </div>

                        @if(count($diagnosisList) > 1)
                            <button type="button" wire:click="hapusDiagnosis({{ $index }})"
                                class="p-2 text-rose-600 hover:bg-rose-50 rounded-lg transition-colors cursor-pointer shrink-0" title="Hapus Diagnosis">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                            </button>
                        @endif
                    </div>
                @endforeach
            </div>
            @error('diagnosisList') <span class="text-rose-500 text-xs">{{ $message }}</span> @enderror
        </div>

        <!-- 3. Multi-Tindakan Medis Dinamis -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <div class="flex items-center gap-2">
                    <div class="w-7 h-7 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold text-xs">
                        3
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-slate-900">Tindakan Medis & Prosedur *</h3>
                        <p class="text-[11px] text-slate-500">Pilih tindakan yang diberikan beserta jumlah (tarif otomatis dikunci saat transaksi)</p>
                    </div>
                </div>

                <button type="button" wire:click="tambahTindakan"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 rounded-xl text-xs font-semibold transition-colors cursor-pointer">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    <span>+ Tambah Tindakan</span>
                </button>
            </div>

            <div class="space-y-3">
                @foreach($tindakanList as $index => $item)
                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 p-3 rounded-xl bg-slate-50 border border-slate-200">
                        <span class="w-6 h-6 rounded-md bg-slate-200 text-slate-700 flex items-center justify-center text-xs font-bold shrink-0">
                            {{ $index + 1 }}
                        </span>

                        <div class="flex-1">
                            <select wire:model.live="tindakanList.{{ $index }}.tindakan_id" required
                                class="w-full px-3 py-2 text-xs bg-white border border-slate-200 rounded-xl focus:ring-2 focus:ring-emerald-500">
                                <option value="">-- Pilih Tindakan Medis --</option>
                                @foreach($katalogTindakans as $tind)
                                    <option value="{{ $tind->id }}">
                                        {{ $tind->nama_tindakan }} (Rp {{ number_format($tind->tarif, 0, ',', '.') }})
                                    </option>
                                @endforeach
                            </select>
                            @error("tindakanList.{$index}.tindakan_id")
                                <span class="text-rose-500 text-[11px] mt-0.5 block">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="w-24 shrink-0 flex items-center gap-1">
                            <span class="text-slate-400 text-xs">Jml:</span>
                            <input type="number" wire:model="tindakanList.{{ $index }}.jumlah" min="1" required
                                class="w-full px-2 py-1.5 text-xs bg-white border border-slate-200 rounded-lg text-center font-mono">
                        </div>

                        @if(count($tindakanList) > 1)
                            <button type="button" wire:click="hapusTindakan({{ $index }})"
                                class="p-2 text-rose-600 hover:bg-rose-50 rounded-lg transition-colors cursor-pointer shrink-0" title="Hapus Tindakan">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                            </button>
                        @endif
                    </div>
                @endforeach
            </div>
            @error('tindakanList') <span class="text-rose-500 text-xs">{{ $message }}</span> @enderror
        </div>

        <!-- 4. Resep Obat Opsional (Kondisi Khusus 2: Penanganan Stok Obat Habis) -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <div class="flex items-center gap-2">
                    <div class="w-7 h-7 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold text-xs">
                        4
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-slate-900">Resep Obat Pasien (Opsional)</h3>
                        <p class="text-[11px] text-slate-500">Aktifkan opsi jika dokter memberikan obat kepada pasien</p>
                    </div>
                </div>

                <label class="flex items-center gap-2 cursor-pointer bg-slate-50 hover:bg-slate-100 px-3 py-1.5 rounded-xl border border-slate-200 transition-colors">
                    <input type="checkbox" wire:model.live="berikanResep" class="w-4 h-4 text-emerald-600 rounded focus:ring-emerald-500 border-slate-300">
                    <span class="text-xs font-semibold text-slate-800">Berikan Resep Obat</span>
                </label>
            </div>

            @if($berikanResep)
                <div class="space-y-3 pt-1">
                    <div class="flex items-center justify-between">
                        <span class="text-xs text-slate-600 font-medium">Daftar Item Obat yang Diresepkan:</span>
                        <button type="button" wire:click="tambahObat"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 rounded-xl text-xs font-semibold transition-colors cursor-pointer">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            </svg>
                            <span>+ Tambah Obat</span>
                        </button>
                    </div>

                    @foreach($resepList as $index => $item)
                        @php
                            $selectedObat = !empty($item['obat_id']) ? $obats->firstWhere('id', $item['obat_id']) : null;
                            $stokHabis = $selectedObat && ($selectedObat->stok <= 0 || $selectedObat->stok < ($item['jumlah'] ?? 1));
                        @endphp

                        <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 space-y-2">
                            <div class="flex flex-col md:flex-row items-stretch md:items-center gap-3">
                                <span class="w-6 h-6 rounded-md bg-slate-200 text-slate-700 flex items-center justify-center text-xs font-bold shrink-0">
                                    {{ $index + 1 }}
                                </span>

                                <!-- Pilih Obat -->
                                <div class="flex-1">
                                    <select wire:model.live="resepList.{{ $index }}.obat_id" required
                                        class="w-full px-3 py-2 text-xs bg-white border border-slate-200 rounded-xl focus:ring-2 focus:ring-emerald-500">
                                        <option value="">-- Pilih Obat dari Katalog --</option>
                                        @foreach($obats as $obat)
                                            <option value="{{ $obat->id }}">
                                                {{ $obat->nama_obat }} (Stok: {{ $obat->stok }} {{ $obat->satuan }}) - Rp {{ number_format($obat->harga, 0, ',', '.') }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error("resepList.{$index}.obat_id")
                                        <span class="text-rose-500 text-[11px] mt-0.5 block">{{ $message }}</span>
                                    @enderror
                                </div>

                                <!-- Jumlah -->
                                <div class="w-24 shrink-0 flex items-center gap-1">
                                    <span class="text-slate-400 text-xs">Jml:</span>
                                    <input type="number" wire:model.live="resepList.{{ $index }}.jumlah" min="1" required
                                        class="w-full px-2 py-1.5 text-xs bg-white border border-slate-200 rounded-lg text-center font-mono">
                                </div>

                                <!-- Aturan Pakai -->
                                <div class="flex-1">
                                    <input type="text" wire:model="resepList.{{ $index }}.aturan_pakai" required
                                        placeholder="Contoh: 3x1 tablet sesudah makan"
                                        class="w-full px-3 py-2 text-xs bg-white border border-slate-200 rounded-xl focus:ring-2 focus:ring-emerald-500">
                                    @error("resepList.{$index}.aturan_pakai")
                                        <span class="text-rose-500 text-[11px] mt-0.5 block">{{ $message }}</span>
                                    @enderror
                                </div>

                                @if(count($resepList) > 1)
                                    <button type="button" wire:click="hapusObat({{ $index }})"
                                        class="p-2 text-rose-600 hover:bg-rose-50 rounded-lg transition-colors cursor-pointer shrink-0" title="Hapus Obat">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                        </svg>
                                    </button>
                                @endif
                            </div>

                            <!-- Peringatan Khusus Stok Habis (Kondisi Khusus 2) -->
                            @if($stokHabis)
                                <div class="flex items-center gap-2 p-2.5 rounded-lg bg-amber-50 border border-amber-200 text-amber-900 text-xs">
                                    <svg class="w-4 h-4 text-amber-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                                    </svg>
                                    <div>
                                        <strong class="font-semibold text-amber-950">Peringatan Stok Obat Habis di Klinik (Kondisi Khusus 2):</strong>
                                        Stok fisik di apotek klinik saat ini <strong>{{ $selectedObat->stok }} {{ $selectedObat->satuan }}</strong>. Resep tetap dapat disimpan untuk pasien (diberikan flag tidak tersedia di klinik agar dapat ditebus di luar).
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-xs text-slate-500 italic">Pasien ini tidak memerlukan resep obat.</p>
            @endif
        </div>

        <!-- Tombol Aksi Submit -->
        <div class="flex items-center justify-end gap-3 pt-2">
            <a href="{{ route('dokter.dashboard') }}"
                class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs rounded-xl transition-colors">
                Batal
            </a>

            <button type="submit"
                class="px-6 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl shadow-md shadow-emerald-600/25 transition-all flex items-center gap-2 cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
                <span>Simpan Pemeriksaan & Selesaikan Antrean</span>
            </button>
        </div>

    </form>

</div>
