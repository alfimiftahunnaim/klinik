<div class="space-y-6">

    <!-- Top Navigation & Title Bar -->
    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <span class="inline-flex items-center justify-center w-7 h-7 rounded-lg bg-emerald-100 text-emerald-700 font-mono font-bold text-xs">
                    #{{ $pendaftaran->nomor_antrean }}
                </span>
                <h2 class="text-lg font-bold text-slate-900 tracking-tight">Billing & Pembayaran Pelayanan Rawat Jalan</h2>
                @if($pembayaran?->is_closed)
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-700 border border-slate-300">
                        🔒 Transaksi Ditutup
                    </span>
                @else
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-blue-50 text-blue-700 border border-blue-200">
                        🔓 Transaksi Terbuka
                    </span>
                @endif
            </div>
            <p class="text-xs text-slate-500 mt-0.5">Penetapan 4 komponen biaya, penebusan resep, serta penyelesaian klaim asuransi (BPJS & Swasta)</p>
        </div>

        <a href="{{ route('kasir.dashboard') }}"
            class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-semibold transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            <span>Kembali ke Dashboard Kasir</span>
        </a>
    </div>

    <!-- Alert Revisi Tagihan Dokter (Kondisi Khusus 6) -->
    @if($pembayaran && $pembayaran->revisiTagihans->isNotEmpty())
        <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-xs text-amber-900 flex items-start gap-3 shadow-xs">
            <div class="w-8 h-8 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center shrink-0 font-bold text-sm">
                ⚠️
            </div>
            <div class="flex-1">
                <div class="font-bold text-amber-950">Peringatan: Dokter Melakukan Revisi Diagnosis Klinis (Kondisi Khusus 6)</div>
                <div class="mt-1 space-y-1">
                    @foreach($pembayaran->revisiTagihans as $rev)
                        <div class="p-2 rounded-lg bg-white/70 border border-amber-200 text-[11px] text-amber-900">
                            <strong>{{ $rev->waktu->format('d/m/Y H:i') }} WIB:</strong> {{ $rev->alasan }}
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    <!-- Kartu Informasi Pasien & Jaminan Asuransi -->
    <div class="bg-gradient-to-br from-emerald-50/60 to-teal-50/40 p-6 rounded-2xl border border-emerald-200 shadow-xs">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 text-xs">
            <div>
                <span class="text-slate-500">Nama Pasien:</span>
                <div class="font-bold text-slate-900 text-sm mt-0.5">{{ $pendaftaran->pasien->nama }}</div>
                <div class="text-[11px] text-slate-500 font-mono">RM: {{ $pendaftaran->pasien->no_rm }} &bull; NIK: {{ $pendaftaran->pasien->nomor_identitas }}</div>
            </div>

            <div>
                <span class="text-slate-500">Dokter Pemeriksa:</span>
                <div class="font-semibold text-slate-900 mt-0.5">{{ $pendaftaran->dokter->nama }}</div>
                <div class="text-[11px] text-slate-500">{{ $pendaftaran->dokter->spesialis }}</div>
            </div>

            <div class="lg:col-span-2">
                <span class="text-slate-500">Kepemilikan Asuransi (Kondisi Khusus 3):</span>
                <div class="mt-1 flex flex-wrap gap-2">
                    @forelse($asuransiPasiens as $asuransi)
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-semibold
                            {{ $asuransi->prioritas === '1' ? 'bg-blue-100 text-blue-800 border border-blue-200' : 'bg-purple-100 text-purple-800 border border-purple-200' }}">
                            <span>{{ $asuransi->perusahaanAsuransi->nama }}</span>
                            <span class="text-[10px] font-mono font-normal">({{ $asuransi->nomor_polis }})</span>
                            <span class="text-[9px] uppercase tracking-wider bg-white/80 px-1 py-0.2 rounded font-bold">Prioritas {{ $asuransi->prioritas }}</span>
                        </span>
                    @empty
                        <span class="text-slate-500 italic">Pasien Umum / Tunai</span>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Section A: Manajemen & Penebusan Resep Obat (Kondisi Khusus 7 & 2) -->
    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between pb-3 border-b border-slate-100 gap-2">
            <div>
                <h3 class="text-sm font-bold text-slate-900 flex items-center gap-2">
                    <span>A. Status Peresepan & Penebusan Obat (Kondisi Khusus 7)</span>
                    @if($resep)
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider
                            {{ $resep->status === 'ditebus' ? 'bg-emerald-100 text-emerald-800 border border-emerald-200' : ($resep->status === 'dibuat' ? 'bg-amber-100 text-amber-800 border border-amber-200' : 'bg-rose-100 text-rose-800 border border-rose-200') }}">
                            {{ $resep->status === 'ditebus' ? 'Sudah Ditebus' : ($resep->status === 'dibuat' ? 'Resep Belum Ditebus' : 'Hangus') }}
                        </span>
                    @endif
                </h3>
                <p class="text-[11px] text-slate-500 mt-0.5">Aturan: Hanya resep berstatus DITEBUS yang biayanya dihitung ke dalam komponen tagihan</p>
            </div>

            @if($resep && ! $pembayaran->is_closed)
                <div class="flex items-center gap-2">
                    @if($resep->status !== 'ditebus')
                        <button type="button" wire:click="tebusResep({{ $resep->id }})"
                            class="px-3.5 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-semibold shadow-xs transition-colors cursor-pointer flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span>Tebus Resep & Masukkan Biaya</span>
                        </button>
                    @endif

                    @if($resep->status !== 'hangus')
                        <button type="button" wire:click="hanguskanResep({{ $resep->id }})"
                            class="px-3 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-semibold transition-colors cursor-pointer">
                            <span>Tandai Hangus (Rp 0)</span>
                        </button>
                    @endif
                </div>
            @endif
        </div>

        @if($resep)
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="bg-slate-50 text-slate-500 font-semibold border-b border-slate-200">
                            <th class="py-2.5 px-3">Nama Obat</th>
                            <th class="py-2.5 px-3 text-center">Jumlah</th>
                            <th class="py-2.5 px-3">Aturan Pakai</th>
                            <th class="py-2.5 px-3 text-center">Ketersediaan Fisik</th>
                            <th class="py-2.5 px-3 text-right">Harga Satuan</th>
                            <th class="py-2.5 px-3 text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($resep->detailReseps as $detail)
                            @php
                                $subtotal = $detail->tersedia_saat_resep ? ($detail->jumlah * $detail->obat->harga) : 0;
                            @endphp
                            <tr>
                                <td class="py-2.5 px-3 font-semibold text-slate-900">{{ $detail->obat->nama_obat }}</td>
                                <td class="py-2.5 px-3 text-center font-mono">{{ $detail->jumlah }} {{ $detail->obat->satuan }}</td>
                                <td class="py-2.5 px-3 text-slate-600">{{ $detail->aturan_pakai }}</td>
                                <td class="py-2.5 px-3 text-center">
                                    @if($detail->tersedia_saat_resep)
                                        <span class="inline-block px-2 py-0.5 rounded text-[10px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            Tersedia di Apotek
                                        </span>
                                    @else
                                        <span class="inline-block px-2 py-0.5 rounded text-[10px] font-semibold bg-amber-50 text-amber-800 border border-amber-200">
                                            Stok Habis (Luar)
                                        </span>
                                    @endif
                                </td>
                                <td class="py-2.5 px-3 text-right font-mono">
                                    Rp {{ number_format($detail->obat->harga, 0, ',', '.') }}
                                </td>
                                <td class="py-2.5 px-3 text-right font-mono font-semibold">
                                    @if($detail->tersedia_saat_resep)
                                        Rp {{ number_format($subtotal, 0, ',', '.') }}
                                    @else
                                        <span class="text-slate-400 italic">Rp 0 (Tebus Luar)</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-xs text-slate-400 italic">Pemeriksaan ini tidak disertai resep obat.</p>
        @endif
    </div>

    <!-- Section B: Rincian 4 Komponen Biaya (komponen_biayas) -->
    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs space-y-4">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <div>
                <h3 class="text-sm font-bold text-slate-900">B. Rincian 4 Komponen Biaya Pelayanan</h3>
                <p class="text-[11px] text-slate-500">Perhitungan terstruktur: Biaya Pendaftaran, Pemeriksaan Dokter, Tindakan, dan Obat</p>
            </div>
            <div class="text-right">
                <span class="text-[11px] text-slate-500 uppercase tracking-wider block">Total Tagihan:</span>
                <span class="font-mono text-lg font-bold text-slate-900">Rp {{ number_format($pembayaran->total_biaya, 0, ',', '.') }}</span>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
            @foreach($pembayaran->komponenBiayas as $komponen)
                <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/70 space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="font-bold text-slate-800 text-xs capitalize">Biaya {{ $komponen->jenis }}</span>
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider
                            {{ $komponen->status_bayar === 'lunas' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                            {{ $komponen->status_bayar }}
                        </span>
                    </div>

                    <div class="font-mono font-bold text-base text-slate-900">
                        Rp {{ number_format($komponen->jumlah, 0, ',', '.') }}
                    </div>

                    <div class="text-[11px] text-slate-500 space-y-0.5 pt-1 border-t border-slate-200/60 font-mono">
                        <div class="flex justify-between">
                            <span>Asuransi:</span>
                            <span class="text-blue-700 font-semibold">Rp {{ number_format($komponen->ditanggung_asuransi, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Pasien:</span>
                            <span class="text-slate-800 font-semibold">Rp {{ number_format($komponen->ditanggung_pasien, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Summary Totals Pill -->
        <div class="p-4 rounded-xl bg-slate-900 text-white flex flex-col sm:flex-row items-center justify-between gap-4 font-mono">
            <div class="flex items-center gap-6 text-xs">
                <div>
                    <span class="text-slate-400 block text-[10px] uppercase tracking-wider">Total Biaya</span>
                    <span class="text-base font-bold text-white">Rp {{ number_format($pembayaran->total_biaya, 0, ',', '.') }}</span>
                </div>
                <div>
                    <span class="text-slate-400 block text-[10px] uppercase tracking-wider">Ditanggung Asuransi</span>
                    <span class="text-base font-bold text-blue-300">Rp {{ number_format($pembayaran->total_ditanggung_asuransi, 0, ',', '.') }}</span>
                </div>
                <div>
                    <span class="text-slate-400 block text-[10px] uppercase tracking-wider">Beban Pasien</span>
                    <span class="text-base font-bold text-amber-300">Rp {{ number_format($pembayaran->total_ditanggung_pasien, 0, ',', '.') }}</span>
                </div>
            </div>

            <div class="flex items-center gap-2">
                <span class="text-[11px] font-sans text-slate-400">Status Pembayaran:</span>
                <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider
                    {{ $pembayaran->status === 'lunas' ? 'bg-emerald-500 text-white' : 'bg-amber-500 text-white' }}">
                    {{ $pembayaran->status === 'lunas' ? 'LUNAS' : 'BELUM LUNAS' }}
                </span>
            </div>
        </div>
    </div>

    <!-- Section C: Metode Pembayaran (Tunai vs Klaim Asuransi) -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <!-- Opsi 1: Pembayaran Tunai Penuh -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs space-y-4 flex flex-col justify-between">
            <div class="space-y-2">
                <div class="flex items-center gap-2">
                    <span class="w-7 h-7 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold text-xs">
                        1
                    </span>
                    <h3 class="text-sm font-bold text-slate-900">Pembayaran Tunai Penuh (Umum / Mandiri)</h3>
                </div>
                <p class="text-xs text-slate-500">
                    Gunakan opsi ini jika pasien membayar 100% biaya secara mandiri tanpa menggunakan fasilitas asuransi. Seluruh 4 komponen biaya akan otomatis ditandai Lunas.
                </p>
            </div>

            <div class="pt-4 border-t border-slate-100">
                <button type="button" wire:click="bayarTunaiPenuh"
                    @if($pembayaran->is_closed) disabled @endif
                    class="w-full py-3 px-4 bg-emerald-600 hover:bg-emerald-700 disabled:bg-slate-300 text-white font-bold text-xs rounded-xl shadow-md shadow-emerald-600/20 transition-all flex items-center justify-center gap-2 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                    <span>Terima Pembayaran Tunai Penuh (Rp {{ number_format($pembayaran->total_biaya, 0, ',', '.') }})</span>
                </button>
            </div>
        </div>

        <!-- Opsi 2: Pengajuan Klaim Asuransi (Kondisi Khusus 3: Dual Asuransi) -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs space-y-4">
            <div class="space-y-1">
                <div class="flex items-center gap-2">
                    <span class="w-7 h-7 rounded-lg bg-purple-100 text-purple-700 flex items-center justify-center font-bold text-xs">
                        2
                    </span>
                    <h3 class="text-sm font-bold text-slate-900">Pengajuan Klaim Asuransi (Kondisi Khusus 3 & 4)</h3>
                </div>
                <p class="text-xs text-slate-500">Mendukung koordinasi manfaat hingga 2 asuransi (Prioritas 1 Primer & Prioritas 2 Sekunder)</p>
            </div>

            @if($asuransiPasiens->isNotEmpty())
                <form wire:submit.prevent="ajukanKlaimAsuransi" class="space-y-3 pt-2">
                    <div>
                        <label class="block text-xs font-semibold text-slate-800 mb-1">Pilih Perusahaan Asuransi Pasien *</label>
                        <select wire:model="selectedAsuransiId" required
                            class="w-full px-3 py-2 text-xs bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-purple-500">
                            @foreach($asuransiPasiens as $asuransi)
                                <option value="{{ $asuransi->perusahaan_asuransi_id }}">
                                    {{ $asuransi->perusahaanAsuransi->nama }} (Polis: {{ $asuransi->nomor_polis }}) - Prioritas {{ $asuransi->prioritas }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-slate-800 mb-1">Prioritas Klaim *</label>
                            <select wire:model="prioritasKlaim" required
                                class="w-full px-3 py-2 text-xs bg-slate-50 border border-slate-200 rounded-xl focus:bg-white">
                                <option value="1">Prioritas 1 (Primer)</option>
                                <option value="2">Prioritas 2 (Sekunder)</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-800 mb-1">Nominal Diajukan (Rp) *</label>
                            <input type="number" wire:model="nominalKlaim" min="1" step="1" required
                                class="w-full px-3 py-2 text-xs bg-slate-50 border border-slate-200 rounded-xl focus:bg-white font-mono">
                        </div>
                    </div>

                    <button type="submit"
                        @if($pembayaran->is_closed) disabled @endif
                        class="w-full py-2.5 px-4 bg-purple-600 hover:bg-purple-700 disabled:bg-slate-300 text-white font-bold text-xs rounded-xl shadow-xs transition-all flex items-center justify-center gap-2 cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        <span>Kirim Pengajuan Klaim</span>
                    </button>
                </form>
            @else
                <div class="p-3.5 rounded-xl bg-slate-50 text-slate-500 text-xs italic">
                    Pasien ini tidak memiliki kartu asuransi yang terdaftar di rekam medis.
                </div>
            @endif
        </div>

    </div>

    <!-- Tabel Daftar Pengajuan Klaim & Keputusan (Kondisi Khusus 4) -->
    @if($pembayaran->klaims->isNotEmpty())
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Riwayat & Keputusan Klaim Asuransi (Kondisi Khusus 4)</h3>
                    <p class="text-[11px] text-slate-500">Input keputusan asuransi (Disetujui penuh / Sebagian tindakan / Ditolak)</p>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="bg-slate-50 text-slate-500 font-semibold border-b border-slate-200">
                            <th class="py-2.5 px-3">Perusahaan Asuransi</th>
                            <th class="py-2.5 px-3 text-center">Prioritas</th>
                            <th class="py-2.5 px-3 text-right">Jumlah Diajukan</th>
                            <th class="py-2.5 px-3 text-right">Jumlah Disetujui</th>
                            <th class="py-2.5 px-3 text-center">Status Keputusan</th>
                            <th class="py-2.5 px-3 text-center">Aksi Respon</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($pembayaran->klaims as $klaim)
                            <tr>
                                <td class="py-3 px-3 font-semibold text-slate-900">{{ $klaim->perusahaanAsuransi->nama }}</td>
                                <td class="py-3 px-3 text-center">
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold font-mono
                                        {{ $klaim->prioritas === '1' ? 'bg-blue-50 text-blue-700' : 'bg-purple-50 text-purple-700' }}">
                                        P{{ $klaim->prioritas }}
                                    </span>
                                </td>
                                <td class="py-3 px-3 text-right font-mono font-medium">Rp {{ number_format($klaim->jumlah_diajukan, 0, ',', '.') }}</td>
                                <td class="py-3 px-3 text-right font-mono font-bold text-emerald-700">Rp {{ number_format($klaim->jumlah_disetujui, 0, ',', '.') }}</td>
                                <td class="py-3 px-3 text-center">
                                    @if($klaim->status === 'disetujui')
                                        <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            Disetujui Penuh
                                        </span>
                                    @elseif($klaim->status === 'sebagian')
                                        <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-800 border border-amber-200" title="Klaim hanya menanggung sebagian biaya">
                                            Disetujui Sebagian
                                        </span>
                                    @elseif($klaim->status === 'ditolak')
                                        <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                            Ditolak Asuransi
                                        </span>
                                    @else
                                        <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-blue-50 text-blue-700 border border-blue-200 animate-pulse">
                                            Menunggu Keputusan
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3 px-3 text-center">
                                    @if(! $pembayaran->is_closed)
                                        <button type="button" wire:click="bukaModalKeputusan({{ $klaim->id }})"
                                            class="px-2.5 py-1 bg-slate-100 hover:bg-slate-200 text-slate-800 rounded-lg text-xs font-semibold transition-colors cursor-pointer">
                                            Input Respon
                                        </button>
                                    @else
                                        <span class="text-slate-400 italic text-[11px]">- Terkunci -</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pelunasan Sisa Beban Pasien jika ada klaim ditolak / sebagian -->
            @if($pembayaran->total_ditanggung_pasien > 0 && $pembayaran->status === 'belum_lunas')
                <div class="p-4 rounded-xl bg-amber-50 border border-amber-200 flex flex-col sm:flex-row items-center justify-between gap-3">
                    <div class="text-xs text-amber-900">
                        <span class="font-bold">Sisa Tanggungan Pasien Pasca Keputusan Asuransi:</span>
                        <div class="font-mono text-sm font-bold text-amber-950 mt-0.5">
                            Rp {{ number_format($pembayaran->total_ditanggung_pasien, 0, ',', '.') }}
                        </div>
                        <p class="text-[11px] text-amber-800">Biaya ini tidak di-cover asuransi dan menjadi kewajiban pasien.</p>
                    </div>

                    @if(! $pembayaran->is_closed)
                        <button type="button" wire:click="bayarSisaPasien"
                            class="px-4 py-2 bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold rounded-xl shadow-xs transition-colors cursor-pointer shrink-0">
                            Bayar Sisa Tanggungan Pasien Tunai
                        </button>
                    @endif
                </div>
            @endif
        </div>
    @endif

    <!-- Section D: Validasi & Penutupan Transaksi (tutupTransaksi) -->
    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs space-y-4">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div>
                <h3 class="text-sm font-bold text-slate-900">D. Penutupan Transaksi Kasir</h3>
                <p class="text-xs text-slate-500 mt-0.5">
                    Kasir hanya dapat menutup transaksi jika seluruh klaim sudah mendapatkan status keputusan yang jelas (Kondisi Khusus 4).
                </p>
            </div>

            @if(! $pembayaran->is_closed)
                <button type="button" wire:click="tutupTransaksi"
                    class="px-5 py-2.5 bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs rounded-xl shadow-md transition-all flex items-center gap-2 cursor-pointer">
                    <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                    </svg>
                    <span>Tutup Transaksi Pembayaran</span>
                </button>
            @else
                <div class="flex items-center gap-2 px-4 py-2 rounded-xl bg-slate-100 text-slate-700 font-bold text-xs">
                    <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    <span>Transaksi Resmi Ditutup & Terkunci</span>
                </div>
            @endif
        </div>
    </div>

    <!-- Modal Input Keputusan Klaim Asuransi -->
    @if($selectedKlaimId)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-xs p-4">
            <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-100 relative">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
                    <h3 class="text-base font-bold text-slate-900">Input Keputusan Klaim Asuransi</h3>
                    <button type="button" wire:click="$set('selectedKlaimId', null)" class="text-slate-400 hover:text-slate-600 text-sm">✕</button>
                </div>

                <form wire:submit.prevent="prosesKeputusanKlaim" class="space-y-4 text-xs">
                    <div>
                        <label class="block font-semibold text-slate-800 mb-1">Status Keputusan Asuransi *</label>
                        <select wire:model.live="statusKeputusan" required
                            class="w-full px-3 py-2 text-xs bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-emerald-500">
                            <option value="disetujui">Disetujui Penuh (100% Diajukan)</option>
                            <option value="sebagian">Disetujui Sebagian Tindakan (Kondisi Khusus 4)</option>
                            <option value="ditolak">Ditolak Sepenuhnya (Rp 0)</option>
                        </select>
                    </div>

                    @if($statusKeputusan === 'sebagian')
                        <div>
                            <label class="block font-semibold text-slate-800 mb-1">Nominal yang Disetujui Asuransi (Rp) *</label>
                            <input type="number" wire:model="nominalDisetujui" min="1" step="1" required
                                class="w-full px-3 py-2 text-xs bg-slate-50 border border-slate-200 rounded-xl focus:bg-white font-mono font-bold">
                            <p class="text-[10px] text-slate-500 mt-1">
                                Selisih biaya yang ditolak akan otomatis dipindahkan menjadi tanggungan pasien (Kondisi Khusus 4).
                            </p>
                        </div>
                    @endif

                    <div class="flex items-center justify-end gap-2.5 pt-3 border-t border-slate-100">
                        <button type="button" wire:click="$set('selectedKlaimId', null)"
                            class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold rounded-xl">
                            Batal
                        </button>
                        <button type="submit"
                            class="px-5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl shadow-xs cursor-pointer">
                            Simpan Keputusan Klaim
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

</div>
