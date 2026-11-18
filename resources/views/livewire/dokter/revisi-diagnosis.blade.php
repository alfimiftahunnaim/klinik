<div class="space-y-6">

    <!-- Header Page -->
    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <span class="inline-flex items-center justify-center w-7 h-7 rounded-lg bg-emerald-100 text-emerald-700 font-bold text-xs">
                    #{{ $pendaftaran->nomor_antrean }}
                </span>
                <h2 class="text-lg font-bold text-slate-900 tracking-tight">Detail Pemeriksaan & Riwayat Diagnosis</h2>
            </div>
            <p class="text-xs text-slate-500 mt-0.5">Peninjauan hasil pemeriksaan medis serta pembaruan diagnosis (Kondisi Khusus 6)</p>
        </div>

        <a href="{{ route('dokter.dashboard') }}"
            class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-semibold transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            <span>Kembali ke Antrean Dokter</span>
        </a>
    </div>

    <!-- Info Banner Status Pembayaran Kasir -->
    @if($pembayaran)
        <div class="p-4 rounded-2xl bg-blue-50 border border-blue-200 text-xs text-blue-900 flex items-start gap-3 shadow-xs">
            <div class="w-8 h-8 rounded-xl bg-blue-100 text-blue-700 flex items-center justify-center shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <div>
                <div class="font-bold text-blue-950">Transaksi Pembayaran Telah Terbentuk di Kasir (Kondisi Khusus 6)</div>
                <div class="mt-0.5 text-blue-800">
                    Pasien ini sudah memiliki tagihan pembayaran sebesar <strong>Rp {{ number_format($pembayaran->total_biaya, 0, ',', '.') }}</strong> dengan status <em>{{ $pembayaran->status }}</em>.
                    Setiap revisi diagnosis yang Anda lakukan di halaman ini akan secara otomatis dicatat ke riwayat <strong>Revisi Tagihan</strong> kasir.
                </div>
            </div>
        </div>
    @endif

    <!-- Kartu Informasi Pasien & Pemeriksaan -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Left: Ringkasan Hasil Pemeriksaan & Tindakan & Resep (2 Cols) -->
        <div class="lg:col-span-2 space-y-6">

            <!-- Data Pasien & Klinis -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div class="flex items-center gap-2">
                        <span class="font-mono text-xs text-emerald-800 font-bold bg-emerald-50 px-2 py-0.5 rounded border border-emerald-200">
                            {{ $pendaftaran->pasien->no_rm }}
                        </span>
                        <h3 class="text-sm font-bold text-slate-900">{{ $pendaftaran->pasien->nama }}</h3>
                    </div>
                    <span class="text-xs text-slate-500 font-mono">
                        {{ $pendaftaran->pemeriksaan?->waktu_pemeriksaan?->format('d/m/Y H:i') }} WIB
                    </span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                        <span class="font-bold text-slate-700 block mb-1">Keluhan Pasien:</span>
                        <p class="text-slate-800">{{ $pendaftaran->pemeriksaan?->keluhan }}</p>
                    </div>

                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                        <span class="font-bold text-slate-700 block mb-1">Hasil Pemeriksaan Fisik:</span>
                        <p class="text-slate-800">{{ $pendaftaran->pemeriksaan?->hasil_pemeriksaan }}</p>
                    </div>

                    @if($pendaftaran->pemeriksaan?->catatan_tambahan)
                        <div class="md:col-span-2 p-3 rounded-xl bg-slate-50 border border-slate-100">
                            <span class="font-bold text-slate-700 block mb-1">Catatan Tambahan & Edukasi:</span>
                            <p class="text-slate-800">{{ $pendaftaran->pemeriksaan?->catatan_tambahan }}</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Tindakan Medis yang Diberikan -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs space-y-3">
                <h4 class="text-xs font-bold text-slate-900 uppercase tracking-wider">Tindakan Medis yang Diberikan</h4>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr class="bg-slate-50 text-slate-500 font-semibold border-b border-slate-200">
                                <th class="py-2 px-3">Tindakan</th>
                                <th class="py-2 px-3 text-center">Jumlah</th>
                                <th class="py-2 px-3 text-right">Tarif Saat Itu</th>
                                <th class="py-2 px-3 text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($pendaftaran->pemeriksaan?->tindakanPemeriksaans ?? [] as $tindakan)
                                <tr>
                                    <td class="py-2.5 px-3 font-medium text-slate-800">{{ $tindakan->katalogTindakan->nama_tindakan }}</td>
                                    <td class="py-2.5 px-3 text-center font-mono">{{ $tindakan->jumlah }}</td>
                                    <td class="py-2.5 px-3 text-right font-mono">Rp {{ number_format($tindakan->tarif_saat_itu, 0, ',', '.') }}</td>
                                    <td class="py-2.5 px-3 text-right font-mono font-semibold">Rp {{ number_format($tindakan->tarif_saat_itu * $tindakan->jumlah, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="py-3 text-center text-slate-400 italic">Tidak ada tindakan.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Resep Obat yang Diberikan -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs space-y-3">
                <div class="flex items-center justify-between">
                    <h4 class="text-xs font-bold text-slate-900 uppercase tracking-wider">Resep Obat</h4>
                    @if($pendaftaran->pemeriksaan?->reseps?->isNotEmpty())
                        @php $resep = $pendaftaran->pemeriksaan->reseps->first(); @endphp
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider
                            {{ $resep->status === 'dibuat' ? 'bg-blue-100 text-blue-800' : ($resep->status === 'ditebus' ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800') }}">
                            Status: {{ $resep->status }}
                        </span>
                    @endif
                </div>

                @if($pendaftaran->pemeriksaan?->reseps?->isNotEmpty())
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead>
                                <tr class="bg-slate-50 text-slate-500 font-semibold border-b border-slate-200">
                                    <th class="py-2 px-3">Nama Obat</th>
                                    <th class="py-2 px-3 text-center">Jumlah</th>
                                    <th class="py-2 px-3">Aturan Pakai</th>
                                    <th class="py-2 px-3 text-center">Ketersediaan di Klinik</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach($pendaftaran->pemeriksaan->reseps->first()->detailReseps as $detail)
                                    <tr>
                                        <td class="py-2.5 px-3 font-medium text-slate-800">{{ $detail->obat->nama_obat }}</td>
                                        <td class="py-2.5 px-3 text-center font-mono">{{ $detail->jumlah }} {{ $detail->obat->satuan }}</td>
                                        <td class="py-2.5 px-3 text-slate-600">{{ $detail->aturan_pakai }}</td>
                                        <td class="py-2.5 px-3 text-center">
                                            @if($detail->tersedia_saat_resep)
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                    Tersedia di Klinik
                                                </span>
                                            @else
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold bg-amber-50 text-amber-800 border border-amber-200">
                                                    Stok Habis (Luar)
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-xs text-slate-500 italic">Pemeriksaan ini tidak disertai resep obat.</p>
                @endif
            </div>

            <!-- Log Audit Revisi Tagihan jika ada -->
            @if($pembayaran && $pembayaran->revisiTagihans->isNotEmpty())
                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs space-y-3">
                    <h4 class="text-xs font-bold text-slate-900 uppercase tracking-wider flex items-center gap-2">
                        <span>Jejak Audit Revisi Tagihan</span>
                        <span class="text-[10px] bg-slate-100 text-slate-600 px-2 py-0.5 rounded-full font-mono font-normal">
                            {{ $pembayaran->revisiTagihans->count() }} Kali Revisi
                        </span>
                    </h4>

                    <div class="space-y-2 text-xs">
                        @foreach($pembayaran->revisiTagihans as $rev)
                            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                                <div class="flex items-center justify-between font-mono text-[11px] text-slate-500">
                                    <span>Waktu: {{ $rev->waktu->format('d/m/Y H:i:s') }} WIB</span>
                                    <span>Selisih: Rp {{ number_format($rev->selisih, 0, ',', '.') }}</span>
                                </div>
                                <div class="mt-1 font-medium text-slate-800">{{ $rev->alasan }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

        </div>

        <!-- Right: Manajemen & Revisi Diagnosis (1 Col) -->
        <div class="space-y-6">

            <!-- Diagnosis Aktif Saat Ini -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs space-y-3">
                <h4 class="text-xs font-bold text-slate-900 uppercase tracking-wider flex items-center justify-between">
                    <span>Diagnosis Aktif</span>
                    <span class="text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded text-[10px] font-bold">Saat Ini</span>
                </h4>

                <div class="space-y-2">
                    @forelse($diagnosisAktif as $diag)
                        <div class="p-2.5 rounded-xl bg-emerald-50/70 border border-emerald-200 text-xs">
                            <div class="font-bold text-emerald-950 font-mono">[{{ $diag->katalogDiagnosis->kode_icd }}]</div>
                            <div class="text-emerald-900 mt-0.5">{{ $diag->katalogDiagnosis->nama_diagnosis }}</div>
                            <div class="text-[10px] text-emerald-700 font-mono mt-1">Dicatat: {{ $diag->waktu_catat->format('d/m/Y H:i') }} WIB</div>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400 italic">Belum ada diagnosis aktif.</p>
                    @endforelse
                </div>

                <!-- Riwayat Diagnosis Lama yang Direvisi -->
                @if($riwayatDiagnosisLama->isNotEmpty())
                    <div class="pt-3 border-t border-slate-100">
                        <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block mb-2">Riwayat Diagnosis Sebelumnya (Arsip)</span>
                        <div class="space-y-1.5">
                            @foreach($riwayatDiagnosisLama as $lama)
                                <div class="p-2 rounded-lg bg-slate-50 border border-slate-200 text-[11px] text-slate-600">
                                    <span class="font-mono font-semibold text-slate-700">[{{ $lama->katalogDiagnosis->kode_icd }}]</span>
                                    <span>{{ $lama->katalogDiagnosis->nama_diagnosis }}</span>
                                    <span class="block text-[10px] text-slate-400 font-mono mt-0.5">Dinonaktifkan pasca revisi (Dicatat: {{ $lama->waktu_catat->format('d/m/Y H:i') }})</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <!-- Form Pembaruan Diagnosis (Kondisi Khusus 6) -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs space-y-4">
                <div class="border-b border-slate-100 pb-3">
                    <h4 class="text-sm font-bold text-slate-900">Perbarui Diagnosis Pasien</h4>
                    <p class="text-[11px] text-slate-500 mt-0.5">Ubah diagnosis tanpa menghapus data diagnosis historis (Kondisi Khusus 6)</p>
                </div>

                <form wire:submit.prevent="simpanRevisiDiagnosis" class="space-y-4">

                    <!-- Daftar Diagnosis Baru -->
                    <div class="space-y-2">
                        <div class="flex items-center justify-between">
                            <label class="text-xs font-semibold text-slate-800">Daftar Diagnosis Baru *</label>
                            <button type="button" wire:click="tambahDiagnosis"
                                class="text-[11px] text-emerald-700 hover:text-emerald-800 font-bold hover:underline cursor-pointer">
                                + Tambah
                            </button>
                        </div>

                        @foreach($newDiagnosisList as $index => $item)
                            <div class="flex items-center gap-2">
                                <select wire:model="newDiagnosisList.{{ $index }}.diagnosis_id" required
                                    class="w-full px-2.5 py-1.5 text-xs bg-slate-50 border border-slate-200 rounded-lg focus:ring-2 focus:ring-emerald-500">
                                    <option value="">-- Pilih ICD-10 --</option>
                                    @foreach($katalogDiagnoses as $diag)
                                        <option value="{{ $diag->id }}">
                                            [{{ $diag->kode_icd }}] {{ $diag->nama_diagnosis }}
                                        </option>
                                    @endforeach
                                </select>

                                @if(count($newDiagnosisList) > 1)
                                    <button type="button" wire:click="hapusDiagnosis({{ $index }})"
                                        class="p-1.5 text-rose-600 hover:bg-rose-50 rounded cursor-pointer shrink-0">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                    </button>
                                @endif
                            </div>
                            @error("newDiagnosisList.{$index}.diagnosis_id")
                                <span class="text-rose-500 text-[10px] block">{{ $message }}</span>
                            @enderror
                        @endforeach
                    </div>

                    <!-- Alasan Perubahan -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-800 mb-1">Alasan Revisi Diagnosis *</label>
                        <textarea wire:model="alasan_revisi" rows="3" required
                            placeholder="Tuliskan alasan perubahan/penambahan diagnosis..."
                            class="w-full px-3 py-2 text-xs bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500"></textarea>
                        @error('alasan_revisi')
                            <span class="text-rose-500 text-[11px] mt-0.5 block">{{ $message }}</span>
                        @enderror
                    </div>

                    <button type="submit"
                        class="w-full py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl shadow-md shadow-emerald-600/20 transition-all flex items-center justify-center gap-2 cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                        </svg>
                        <span>Simpan Perubahan Diagnosis</span>
                    </button>
                </form>
            </div>

        </div>

    </div>

</div>
