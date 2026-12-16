@php
    $pemeriksaan = $pendaftaran->pemeriksaan;
    $tindakans = $pemeriksaan?->tindakanPemeriksaans ?? collect();
    $resep = $pemeriksaan?->reseps?->first();
    $detailReseps = $resep?->detailReseps ?? collect();
@endphp

<div class="space-y-6">
    <!-- TOP BREADCRUMB BAR -->
    <div class="flex flex-wrap items-center justify-between gap-4 pb-4 border-b border-[#E2E8F0]">
        <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-[13px] font-medium">
            <a href="{{ route('dokter.dashboard') }}" class="inline-flex items-center gap-1.5 text-[#475569] hover:text-[#0F766E] transition-colors">
                <span class="material-symbols-outlined text-[18px]">arrow_back</span>
                <span>Antrean Dokter</span>
            </a>
            <span class="text-[#94A3B8]">/</span>
            <span class="text-[#0F172A] font-semibold">Detail Pemeriksaan &amp; Revisi</span>
        </nav>

        <a href="{{ route('dokter.riwayat-pasien', ['pasien' => $pendaftaran->pasien_id]) }}"
            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-[#E2E8F0] bg-white hover:bg-[#F0FDFA] hover:border-[#0F766E]/30 text-[#0F172A] hover:text-[#0F766E] text-xs font-medium transition-colors">
            <span class="material-symbols-outlined text-[16px]">folder_shared</span>
            <span>Semua Riwayat Pasien Ini</span>
        </a>
    </div>

    <!-- MAIN CONTENT: 55% Left Read-Only Summary / 45% Right History & Revision Form -->
    <div class="grid grid-cols-1 lg:grid-cols-[55%_minmax(0,1fr)] gap-6 items-start">

        <!-- LEFT COLUMN (55%): READ-ONLY MEDICAL SUMMARY -->
        <section class="bg-white border border-[#E2E8F0] rounded-xl p-6 shadow-sm space-y-6">
            <div class="flex flex-wrap items-start justify-between gap-4 pb-5 border-b border-[#E2E8F0]">
                <div class="flex items-center gap-3.5">
                    <div class="w-11 h-11 rounded-full bg-[#F0FDFA] border border-[#0F766E]/20 text-[#0F766E] flex items-center justify-center text-lg font-bold shrink-0">
                        {{ strtoupper(substr($pendaftaran->pasien->nama ?? 'P', 0, 2)) }}
                    </div>
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <h1 class="text-[22px] font-semibold text-[#0F172A] leading-snug">{{ $pendaftaran->pasien->nama }}</h1>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-[#F1F5F9] text-[#0F172A] tabular-nums border border-[#E2E8F0]">
                                #{{ $pendaftaran->nomor_antrean }}
                            </span>
                        </div>
                        <p class="text-[13px] text-[#475569] tabular-nums mt-0.5">
                            RM: {{ $pendaftaran->pasien->no_rm }}
                        </p>
                    </div>
                </div>

                <div class="text-left sm:text-right space-y-1">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-[#ECFDF5] text-[#047857]">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#047857]"></span>
                        <span>Selesai</span>
                    </span>
                    @if($pemeriksaan?->waktu_pemeriksaan)
                        <div class="text-xs text-[#64748B] tabular-nums">
                            {{ $pemeriksaan->waktu_pemeriksaan->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB
                        </div>
                    @endif
                </div>
            </div>

            <!-- Tanda-Tanda Vital (TTV) -->
            <div class="space-y-2.5">
                <div class="flex items-center gap-2 text-xs font-semibold text-[#475569] uppercase tracking-wider">
                    <span class="material-symbols-outlined text-[16px] text-[#0F766E]">monitor_heart</span>
                    <span>Tanda-Tanda Vital (TTV)</span>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                    <div class="p-3 rounded-lg bg-[#F8FAFC] border border-[#E2E8F0]">
                        <span class="block text-[11px] font-medium text-[#64748B]">Tekanan Darah</span>
                        <span class="block text-sm font-semibold text-[#0F172A] tabular-nums mt-0.5">
                            {{ $pemeriksaan?->tekanan_darah ? $pemeriksaan->tekanan_darah.' mmHg' : '—' }}
                        </span>
                    </div>
                    <div class="p-3 rounded-lg bg-[#F8FAFC] border border-[#E2E8F0]">
                        <span class="block text-[11px] font-medium text-[#64748B]">Suhu Tubuh</span>
                        <span class="block text-sm font-semibold text-[#0F172A] tabular-nums mt-0.5">
                            {{ $pemeriksaan?->suhu_tubuh ? $pemeriksaan->suhu_tubuh.' °C' : '—' }}
                        </span>
                    </div>
                    <div class="p-3 rounded-lg bg-[#F8FAFC] border border-[#E2E8F0]">
                        <span class="block text-[11px] font-medium text-[#64748B]">Denyut Nadi</span>
                        <span class="block text-sm font-semibold text-[#0F172A] tabular-nums mt-0.5">
                            {{ $pemeriksaan?->nadi ? $pemeriksaan->nadi.' bpm' : '—' }}
                        </span>
                    </div>
                    <div class="p-3 rounded-lg bg-[#F8FAFC] border border-[#E2E8F0]">
                        <span class="block text-[11px] font-medium text-[#64748B]">Berat Badan</span>
                        <span class="block text-sm font-semibold text-[#0F172A] tabular-nums mt-0.5">
                            {{ $pemeriksaan?->berat_badan ? $pemeriksaan->berat_badan.' kg' : '—' }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Keluhan, Hasil Pemeriksaan & Catatan Tambahan -->
            <div class="space-y-3">
                <div class="p-4 rounded-lg bg-[#F8FAFC] border border-[#E2E8F0] space-y-1">
                    <span class="block text-xs font-medium text-[#475569]">Keluhan Utama</span>
                    <p class="text-[15px] text-[#0F172A]">{{ $pemeriksaan?->keluhan ?: '—' }}</p>
                </div>

                <div class="p-4 rounded-lg bg-[#F8FAFC] border border-[#E2E8F0] space-y-1">
                    <span class="block text-xs font-medium text-[#475569]">Hasil Pemeriksaan Fisik</span>
                    <p class="text-[15px] text-[#0F172A]">{{ $pemeriksaan?->hasil_pemeriksaan ?: '—' }}</p>
                </div>

                @if($pemeriksaan?->catatan_tambahan)
                    <div class="p-4 rounded-lg bg-[#F8FAFC] border border-[#E2E8F0] space-y-1">
                        <span class="block text-xs font-medium text-[#475569]">Catatan Tambahan</span>
                        <p class="text-[15px] text-[#0F172A]">{{ $pemeriksaan->catatan_tambahan }}</p>
                    </div>
                @endif
            </div>

            <!-- Daftar Tindakan Medis -->
            <div class="space-y-3 pt-4 border-t border-[#E2E8F0]">
                <h2 class="text-lg font-semibold text-[#0F172A]">Daftar Tindakan Medis</h2>

                @if($tindakans->isNotEmpty())
                    <div class="divide-y divide-[#E2E8F0] border border-[#E2E8F0] rounded-lg bg-white overflow-hidden">
                        @foreach($tindakans as $tindakan)
                            <div class="px-4 py-3 flex items-center justify-between gap-4">
                                <div class="min-w-0">
                                    <div class="text-sm font-medium text-[#0F172A]">{{ $tindakan->katalogTindakan->nama_tindakan }}</div>
                                    <div class="text-xs text-[#64748B] tabular-nums mt-0.5">
                                        {{ $tindakan->jumlah }} &times; Rp {{ number_format($tindakan->tarif_saat_itu, 0, ',', '.') }}
                                    </div>
                                </div>
                                <div class="text-sm font-semibold text-[#0F172A] tabular-nums shrink-0">
                                    Rp {{ number_format($tindakan->tarif_saat_itu * $tindakan->jumlah, 0, ',', '.') }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="p-4 rounded-lg border border-dashed border-[#E2E8F0] text-xs text-[#64748B]">
                        Tidak ada tindakan medis.
                    </div>
                @endif
            </div>

            <!-- Daftar Resep Obat -->
            <div class="space-y-3 pt-4 border-t border-[#E2E8F0]">
                <div class="flex items-center justify-between gap-2">
                    <h2 class="text-lg font-semibold text-[#0F172A]">Daftar Resep Obat</h2>
                    @if($resep)
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium capitalize
                            {{ $resep->status === 'ditebus' ? 'bg-[#ECFDF5] text-[#047857]' : ($resep->status === 'dibuat' ? 'bg-[#F0FDFA] text-[#0F766E] border border-[#0F766E]/20' : 'bg-[#FFF1F2] text-[#BE123C]') }}">
                            {{ $resep->status }}
                        </span>
                    @endif
                </div>

                @if($detailReseps->isNotEmpty())
                    <div class="divide-y divide-[#E2E8F0] border border-[#E2E8F0] rounded-lg bg-white overflow-hidden">
                        @foreach($detailReseps as $detail)
                            <div class="px-4 py-3 flex flex-wrap items-center justify-between gap-3">
                                <div class="min-w-0">
                                    <div class="text-sm font-medium text-[#0F172A]">{{ $detail->obat->nama_obat }}</div>
                                    <div class="text-xs text-[#64748B] mt-0.5">
                                        <span class="tabular-nums font-medium text-[#475569]">{{ $detail->jumlah }} {{ $detail->obat->satuan }}</span>
                                        <span>&bull;</span>
                                        <span>{{ $detail->aturan_pakai }}</span>
                                    </div>
                                </div>
                                <div class="shrink-0">
                                    @if($detail->tersedia_saat_resep)
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-[#ECFDF5] text-[#047857]">
                                            Tersedia di Klinik
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-[#FFFBEB] text-[#B45309] border border-[#FDE68A]">
                                            Stok Klinik Habis
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="p-4 rounded-lg border border-dashed border-[#E2E8F0] text-xs text-[#64748B]">
                        Tidak ada resep obat.
                    </div>
                @endif
            </div>
        </section>

        <!-- RIGHT COLUMN (45%): DIAGNOSIS HISTORY & REVISION FORM -->
        <div class="space-y-6">
            <!-- CARD 1: RIWAYAT DIAGNOSIS & LOG KRONOLOGIS -->
            <section class="bg-white border border-[#E2E8F0] rounded-xl p-6 shadow-sm space-y-5">
                <div class="flex items-center justify-between pb-4 border-b border-[#E2E8F0]">
                    <div class="flex items-center gap-2.5">
                        <span class="material-symbols-outlined text-[20px] text-[#0F766E]">history</span>
                        <h2 class="text-[22px] font-semibold text-[#0F172A]">Riwayat Diagnosis</h2>
                    </div>
                    <span class="text-xs font-medium text-[#475569] bg-[#F8FAFC] border border-[#E2E8F0] px-2.5 py-1 rounded-full tabular-nums">
                        {{ $diagnosisAktif->count() }} Aktif
                    </span>
                </div>

                @if($diagnosisAktif->isNotEmpty() || $riwayatDiagnosisLama->isNotEmpty())
                    <div class="relative pl-5 space-y-5 before:content-[''] before:absolute before:left-[7px] before:top-2 before:bottom-2 before:w-px before:bg-[#E2E8F0]">
                        @foreach($diagnosisAktif as $diag)
                            <div class="relative">
                                <span class="absolute -left-5 top-1.5 w-3.5 h-3.5 rounded-full bg-[#0F766E] ring-4 ring-[#F0FDFA]"></span>
                                <div class="p-3.5 rounded-lg bg-[#F0FDFA]/60 border border-[#0F766E]/25 space-y-1.5">
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-[#ECFDF5] text-[#047857]">
                                            Diagnosis Aktif
                                        </span>
                                        <span class="text-[11px] text-[#475569] tabular-nums">
                                            {{ $diag->waktu_catat?->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB
                                        </span>
                                    </div>
                                    <div class="text-sm font-semibold text-[#0F172A]">
                                        <span class="text-[#0F766E] tabular-nums">[{{ $diag->katalogDiagnosis->kode_icd }}]</span>
                                        {{ $diag->katalogDiagnosis->nama_diagnosis }}
                                    </div>
                                </div>
                            </div>
                        @endforeach

                        @foreach($riwayatDiagnosisLama as $lama)
                            <div class="relative">
                                <span class="absolute -left-5 top-1.5 w-3.5 h-3.5 rounded-full bg-[#CBD5E1] ring-4 ring-white"></span>
                                <div class="p-3.5 rounded-lg bg-[#F8FAFC] border border-[#E2E8F0] space-y-1.5">
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium bg-[#F1F5F9] text-[#475569]">
                                            Riwayat Sebelumnya / Direvisi
                                        </span>
                                        <span class="text-[11px] text-[#64748B] tabular-nums">
                                            {{ $lama->waktu_catat?->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB
                                        </span>
                                    </div>
                                    <div class="text-sm text-[#64748B] line-through">
                                        <span class="tabular-nums font-medium">[{{ $lama->katalogDiagnosis->kode_icd }}]</span>
                                        {{ $lama->katalogDiagnosis->nama_diagnosis }}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-xs text-[#64748B]">Belum ada riwayat diagnosis tercatat.</p>
                @endif

                @if(($pembayaran && $pembayaran->revisiTagihans->isNotEmpty()) || $logRevisi->isNotEmpty())
                    <div class="pt-4 border-t border-[#E2E8F0] space-y-3">
                        <span class="block text-xs font-semibold text-[#475569]">Log Kronologis Aktivitas &amp; Revisi</span>
                        <div class="space-y-2">
                            @if($pembayaran)
                                @foreach($pembayaran->revisiTagihans->sortByDesc('waktu') as $rev)
                                    <div class="p-3 rounded-lg bg-[#FFFBEB]/60 border border-[#FDE68A] text-xs space-y-1">
                                        <div class="flex items-center justify-between text-[#92400E] tabular-nums">
                                            <span>{{ $rev->waktu?->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB</span>
                                            <span>Sinkron Kasir &bull; Selisih: Rp {{ number_format($rev->selisih, 0, ',', '.') }}</span>
                                        </div>
                                        <p class="text-[#0F172A] font-medium">{{ $rev->alasan }}</p>
                                    </div>
                                @endforeach
                            @endif

                            @foreach($logRevisi as $log)
                                <div class="p-3 rounded-lg bg-[#F8FAFC] border border-[#E2E8F0] text-xs space-y-1">
                                    <div class="flex items-center justify-between text-[#64748B] tabular-nums">
                                        <span class="font-semibold text-[#0F766E]">{{ $log->aksi }}</span>
                                        <span>{{ $log->created_at?->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB</span>
                                    </div>
                                    <p class="text-[#0F172A]">{{ $log->deskripsi }}</p>
                                    <div class="text-[11px] text-[#64748B]">Oleh: {{ $log->user?->name ?? 'Sistem' }}</div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </section>

            <!-- CARD 2: FORM REVISI DIAGNOSIS -->
            <section class="bg-white border border-[#E2E8F0] rounded-xl p-6 shadow-sm space-y-5">
                <div class="flex flex-wrap items-center justify-between gap-2 pb-4 border-b border-[#E2E8F0]">
                    <div class="flex items-center gap-2.5">
                        <span class="material-symbols-outlined text-[20px] text-[#0F766E]">edit_note</span>
                        <h2 class="text-[22px] font-semibold text-[#0F172A]">Revisi Diagnosis</h2>
                    </div>
                    @if($pembayaran)
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-[#F0FDFA] text-[#0F766E] border border-[#0F766E]/20">
                            Sinkron ke Kasir
                        </span>
                    @endif
                </div>

                <form wire:submit="simpanRevisiDiagnosis" class="space-y-4">
                    <div class="space-y-2.5">
                        <div class="flex items-center justify-between">
                            <span class="text-[13px] font-medium text-[#0F172A]">Diagnosis Baru (ICD-10) *</span>
                            <button
                                type="button"
                                wire:click="tambahDiagnosis"
                                class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[#0F766E] hover:bg-[#F0FDFA] text-xs font-medium transition-colors cursor-pointer"
                            >
                                <span class="material-symbols-outlined text-[16px]">add</span>
                                <span>Tambah</span>
                            </button>
                        </div>

                        <div class="space-y-2.5">
                            @foreach($newDiagnosisList as $index => $item)
                                <div class="space-y-1">
                                    <div class="flex items-center gap-2">
                                        <select
                                            wire:model="newDiagnosisList.{{ $index }}.diagnosis_id"
                                            required
                                            aria-label="Pilih Diagnosis Baru ICD-10"
                                            class="w-full px-3.5 py-2.5 rounded-lg bg-white border border-[#E2E8F0] text-[#0F172A] text-[14px] focus:border-[#0F766E] focus:ring-1 focus:ring-[#0F766E] focus:outline-none transition-colors"
                                        >
                                            <option value="">Pilih diagnosis ICD-10</option>
                                            @foreach($katalogDiagnoses as $diag)
                                                <option value="{{ $diag->id }}">
                                                    [{{ $diag->kode_icd }}] {{ $diag->nama_diagnosis }}
                                                </option>
                                            @endforeach
                                        </select>

                                        @if(count($newDiagnosisList) > 1)
                                            <button
                                                type="button"
                                                wire:click="hapusDiagnosis({{ $index }})"
                                                title="Hapus Diagnosis"
                                                aria-label="Hapus Diagnosis"
                                                class="p-2 text-[#64748B] hover:text-[#BE123C] hover:bg-[#FFF1F2] rounded-lg transition-colors cursor-pointer shrink-0"
                                            >
                                                <span class="material-symbols-outlined text-[18px]">delete</span>
                                            </button>
                                        @endif
                                    </div>
                                    @error("newDiagnosisList.{$index}.diagnosis_id")
                                        <span class="text-xs text-[#BE123C] block">{{ $message }}</span>
                                    @enderror
                                </div>
                            @endforeach
                        </div>
                        @error('newDiagnosisList')
                            <span class="text-xs text-[#BE123C] block">{{ $message }}</span>
                        @enderror
                    </div>

                    <label class="block">
                        <span class="block text-[13px] font-medium text-[#0F172A] mb-1.5">Alasan Revisi Diagnosis *</span>
                        <textarea
                            rows="3"
                            wire:model="alasan_revisi"
                            required
                            placeholder="Alasan perubahan atau pembaruan diagnosis"
                            class="w-full px-3.5 py-2.5 rounded-lg bg-white border border-[#E2E8F0] text-[#0F172A] text-[14px] focus:border-[#0F766E] focus:ring-1 focus:ring-[#0F766E] focus:outline-none resize-y transition-colors"
                        ></textarea>
                        @error('alasan_revisi')
                            <span class="text-xs text-[#BE123C] mt-1 block">{{ $message }}</span>
                        @enderror
                    </label>

                    <div class="pt-2">
                        <button
                            type="submit"
                            wire:loading.attr="disabled"
                            class="w-full inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-lg bg-[#0F766E] hover:bg-[#115E59] disabled:opacity-60 text-white font-semibold text-sm transition-colors shadow-sm cursor-pointer"
                        >
                            <span class="material-symbols-outlined text-[18px]">save</span>
                            <span>Simpan Revisi Diagnosis</span>
                        </button>
                    </div>
                </form>
            </section>
        </div>
    </div>
</div>
