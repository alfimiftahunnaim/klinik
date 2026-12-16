<div class="space-y-6">
    <!-- TOP CONTEXT BAR -->
    <div class="flex flex-wrap items-center justify-between gap-4 pb-4 border-b border-[#E2E8F0]">
        <div class="flex items-center gap-3">
            <a href="{{ route('dokter.dashboard') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-[#E2E8F0] bg-white hover:bg-[#F1F5F9] text-[#475569] hover:text-[#0F172A] text-xs font-medium transition-colors">
                <span class="material-symbols-outlined text-[18px]">arrow_back</span>
                <span>Kembali ke Antrean</span>
            </a>
            <div class="h-5 w-px bg-[#E2E8F0] hidden sm:block"></div>
            <div class="flex items-center gap-2.5">
                <h1 class="text-lg font-semibold text-[#0F172A] tracking-tight">Pemeriksaan Klinis &amp; E-Resep</h1>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-[#F0FDFA] text-[#0F766E] border border-[#0F766E]/20 tabular-nums">
                    #{{ $pendaftaran->nomor_antrean }}
                </span>
            </div>
        </div>
    </div>

    <!-- MAIN 2-COLUMN WORKSPACE (30% Left Sticky Patient Context, 70% Right Clinical Form / EMR History) -->
    <div class="grid grid-cols-1 lg:grid-cols-[30%_minmax(0,1fr)] gap-6 items-start">

        <!-- LEFT STICKY COLUMN (30%): Patient Context -->
        <aside class="lg:sticky lg:top-6 space-y-4">
            <section class="bg-white border border-[#E2E8F0] rounded-xl p-6 shadow-sm space-y-5">
                <div class="flex items-center gap-3.5">
                    <div class="w-12 h-12 rounded-full bg-[#F0FDFA] border border-[#0F766E]/20 text-[#0F766E] flex items-center justify-center text-lg font-bold shrink-0">
                        {{ strtoupper(substr($pendaftaran->pasien->nama ?? 'P', 0, 2)) }}
                    </div>
                    <div class="min-w-0">
                        <h2 class="text-lg font-semibold text-[#0F172A] leading-snug">{{ $pendaftaran->pasien->nama }}</h2>
                        <p class="text-[13px] text-[#475569] tabular-nums mt-0.5">RM: {{ $pendaftaran->pasien->no_rm }}</p>
                    </div>
                </div>

                @if($pendaftaran->pemindahanDokters->isNotEmpty())
                    @php $pindah = $pendaftaran->pemindahanDokters->last(); @endphp
                    <div class="pt-4 border-t border-[#E2E8F0] space-y-1.5">
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium bg-[#F0FDFA] text-[#0F766E] border border-[#0F766E]/20">
                            <span class="material-symbols-outlined text-[14px]">sync_alt</span>
                            <span>Pindahan Dokter</span>
                        </span>
                        @if($pindah?->dokterAsal)
                            <p class="text-xs text-[#64748B]">
                                Dialihkan dari <span class="font-medium text-[#0F172A]">{{ $pindah->dokterAsal->nama }}</span>
                            </p>
                        @endif
                    </div>
                @endif

                <div class="grid grid-cols-2 gap-3 pt-4 border-t border-[#E2E8F0]">
                    <div>
                        <span class="block text-xs font-medium text-[#475569]">Usia / Tgl. Lahir</span>
                        <span class="block text-sm font-semibold text-[#0F172A] tabular-nums mt-0.5">
                            {{ \Carbon\Carbon::parse($pendaftaran->pasien->tanggal_lahir)->age }} thn
                        </span>
                        <span class="block text-xs text-[#64748B] tabular-nums">
                            {{ $pendaftaran->pasien->tanggal_lahir->format('d/m/Y') }}
                        </span>
                    </div>
                    <div>
                        <span class="block text-xs font-medium text-[#475569]">No. Telepon</span>
                        <span class="block text-sm font-semibold text-[#0F172A] tabular-nums mt-0.5">
                            {{ $pendaftaran->pasien->no_telepon ?: '—' }}
                        </span>
                    </div>
                </div>

                <!-- Insurance Badges -->
                <div class="pt-4 border-t border-[#E2E8F0] space-y-2">
                    <span class="block text-xs font-medium text-[#475569]">Jaminan Aktif</span>
                    <div class="flex flex-wrap gap-2">
                        @forelse($pendaftaran->pasien->asuransiPasiens as $asuransi)
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-medium bg-[#F1F5F9] text-[#0F172A] border border-[#E2E8F0]">
                                <span>{{ $asuransi->perusahaanAsuransi->nama }}</span>
                                <span class="text-[11px] font-semibold text-[#0F766E]">P{{ $asuransi->prioritas }}</span>
                            </span>
                        @empty
                            <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-medium bg-[#F8FAFC] text-[#64748B] border border-[#E2E8F0]">
                                Umum / Mandiri
                            </span>
                        @endforelse
                    </div>
                </div>

                <!-- Ringkasan Kunjungan Sebelumnya -->
                <div class="pt-4 border-t border-[#E2E8F0] flex items-center justify-between">
                    <div>
                        <span class="block text-xs font-medium text-[#475569]">Riwayat Kunjungan</span>
                        <span class="text-sm font-semibold text-[#0F172A] tabular-nums">{{ $riwayatKunjungan->count() }} Kunjungan Lalu</span>
                    </div>
                    <button type="button"
                        wire:click="$set('tabAktif', 'riwayat')"
                        class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-xs font-medium bg-[#F0FDFA] text-[#0F766E] hover:bg-[#CCFBF1] transition-colors cursor-pointer">
                        <span class="material-symbols-outlined text-[15px]">history</span>
                        <span>Lihat EMR</span>
                    </button>
                </div>
            </section>
        </aside>

        <!-- RIGHT COLUMN (70%) -->
        <div class="space-y-6">
            <!-- TAB SWITCHER -->
            <div class="inline-flex p-1 rounded-xl bg-[#F1F5F9] border border-[#E2E8F0] gap-1">
                <button type="button"
                    wire:click="$set('tabAktif', 'form')"
                    class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg text-xs font-semibold transition-colors cursor-pointer {{ $tabAktif === 'form' ? 'bg-white text-[#0F766E] shadow-xs' : 'text-[#475569] hover:text-[#0F172A]' }}">
                    <span class="material-symbols-outlined text-[16px]">edit_document</span>
                    <span>Form Pemeriksaan Saat Ini</span>
                </button>
                <button type="button"
                    wire:click="$set('tabAktif', 'riwayat')"
                    class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg text-xs font-semibold transition-colors cursor-pointer {{ $tabAktif === 'riwayat' ? 'bg-white text-[#0F766E] shadow-xs' : 'text-[#475569] hover:text-[#0F172A]' }}">
                    <span class="material-symbols-outlined text-[16px]">folder_shared</span>
                    <span>Riwayat Rekam Medis Pasien Ini</span>
                    <span class="px-1.5 py-0.5 rounded-full text-[11px] tabular-nums {{ $tabAktif === 'riwayat' ? 'bg-[#F0FDFA] text-[#0F766E]' : 'bg-white text-[#475569]' }}">
                        {{ $riwayatKunjungan->count() }}
                    </span>
                </button>
            </div>

            @if($tabAktif === 'form')
                <form wire:submit="simpanPemeriksaan" class="space-y-6">
                    <!-- CARD 1: TTV & ANAMNESIS -->
                    <section class="bg-white border border-[#E2E8F0] rounded-xl p-6 shadow-sm space-y-5">
                        <div class="flex items-center justify-between pb-4 border-b border-[#E2E8F0]">
                            <div class="flex items-center gap-2.5">
                                <span class="material-symbols-outlined text-[20px] text-[#0F766E]">clinical_notes</span>
                                <h2 class="text-[22px] font-semibold text-[#0F172A]">Tanda Vital &amp; Anamnesis</h2>
                            </div>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-[#F1F5F9] text-[#475569]">Tanda Vital Opsional</span>
                        </div>

                        <!-- Tanda-Tanda Vital (TTV) -->
                        <div class="p-4 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0] space-y-3">
                            <div class="flex items-center gap-2 text-xs font-semibold text-[#475569] uppercase tracking-wider">
                                <span class="material-symbols-outlined text-[16px] text-[#0F766E]">monitor_heart</span>
                                <span>Tanda-Tanda Vital (TTV)</span>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                                <label class="block">
                                    <span class="block text-xs font-medium text-[#475569] mb-1">Tekanan Darah (mmHg)</span>
                                    <input type="text"
                                        wire:model="tekananDarah"
                                        placeholder="mis. 120/80"
                                        class="w-full px-3 py-2 rounded-lg bg-white border border-[#E2E8F0] text-[#0F172A] text-sm tabular-nums focus:border-[#0F766E] focus:ring-1 focus:ring-[#0F766E] focus:outline-none">
                                    @error('tekananDarah')
                                        <span class="text-xs text-[#BE123C] mt-1 block">{{ $message }}</span>
                                    @enderror
                                </label>

                                <label class="block">
                                    <span class="block text-xs font-medium text-[#475569] mb-1">Suhu Tubuh (&deg;C)</span>
                                    <input type="number"
                                        step="0.1"
                                        wire:model="suhuTubuh"
                                        placeholder="mis. 36.8"
                                        class="w-full px-3 py-2 rounded-lg bg-white border border-[#E2E8F0] text-[#0F172A] text-sm tabular-nums focus:border-[#0F766E] focus:ring-1 focus:ring-[#0F766E] focus:outline-none">
                                    @error('suhuTubuh')
                                        <span class="text-xs text-[#BE123C] mt-1 block">{{ $message }}</span>
                                    @enderror
                                </label>

                                <label class="block">
                                    <span class="block text-xs font-medium text-[#475569] mb-1">Nadi (bpm)</span>
                                    <input type="number"
                                        wire:model="nadi"
                                        placeholder="mis. 82"
                                        class="w-full px-3 py-2 rounded-lg bg-white border border-[#E2E8F0] text-[#0F172A] text-sm tabular-nums focus:border-[#0F766E] focus:ring-1 focus:ring-[#0F766E] focus:outline-none">
                                    @error('nadi')
                                        <span class="text-xs text-[#BE123C] mt-1 block">{{ $message }}</span>
                                    @enderror
                                </label>

                                <label class="block">
                                    <span class="block text-xs font-medium text-[#475569] mb-1">Berat Badan (kg)</span>
                                    <input type="number"
                                        step="0.1"
                                        wire:model="beratBadan"
                                        placeholder="mis. 62.5"
                                        class="w-full px-3 py-2 rounded-lg bg-white border border-[#E2E8F0] text-[#0F172A] text-sm tabular-nums focus:border-[#0F766E] focus:ring-1 focus:ring-[#0F766E] focus:outline-none">
                                    @error('beratBadan')
                                        <span class="text-xs text-[#BE123C] mt-1 block">{{ $message }}</span>
                                    @enderror
                                </label>
                            </div>
                        </div>

                        <div class="space-y-4">
                            <label class="block">
                                <span class="block text-[13px] font-medium text-[#0F172A] mb-1.5">Keluhan Utama *</span>
                                <input
                                    type="text"
                                    wire:model="keluhan"
                                    required
                                    placeholder="Keluhan utama pasien"
                                    class="w-full px-3.5 py-2.5 rounded-lg bg-white border border-[#E2E8F0] text-[#0F172A] text-[15px] focus:border-[#0F766E] focus:ring-1 focus:ring-[#0F766E] focus:outline-none transition-colors"
                                >
                                @error('keluhan')
                                    <span class="text-xs text-[#BE123C] mt-1 block">{{ $message }}</span>
                                @enderror
                            </label>

                            <label class="block">
                                <span class="block text-[13px] font-medium text-[#0F172A] mb-1.5">Hasil Pemeriksaan Fisik *</span>
                                <textarea
                                    rows="3"
                                    wire:model="hasil_pemeriksaan"
                                    required
                                    placeholder="Hasil pemeriksaan klinis & tanda vital"
                                    class="w-full px-3.5 py-2.5 rounded-lg bg-white border border-[#E2E8F0] text-[#0F172A] text-[15px] focus:border-[#0F766E] focus:ring-1 focus:ring-[#0F766E] focus:outline-none resize-y transition-colors"
                                ></textarea>
                                @error('hasil_pemeriksaan')
                                    <span class="text-xs text-[#BE123C] mt-1 block">{{ $message }}</span>
                                @enderror
                            </label>

                            <label class="block">
                                <span class="block text-[13px] font-medium text-[#0F172A] mb-1.5">Catatan Tambahan</span>
                                <input
                                    type="text"
                                    wire:model="catatan_tambahan"
                                    placeholder="Edukasi atau catatan tindak lanjut (opsional)"
                                    class="w-full px-3.5 py-2.5 rounded-lg bg-white border border-[#E2E8F0] text-[#0F172A] text-[15px] focus:border-[#0F766E] focus:ring-1 focus:ring-[#0F766E] focus:outline-none transition-colors"
                                >
                                @error('catatan_tambahan')
                                    <span class="text-xs text-[#BE123C] mt-1 block">{{ $message }}</span>
                                @enderror
                            </label>
                        </div>
                    </section>

                    <!-- CARD 2: DIAGNOSIS (ICD-10) -->
                    <section class="bg-white border border-[#E2E8F0] rounded-xl p-6 shadow-sm space-y-4">
                        <div class="flex items-center justify-between pb-4 border-b border-[#E2E8F0]">
                            <div class="flex items-center gap-2.5">
                                <span class="material-symbols-outlined text-[20px] text-[#0F766E]">diagnosis</span>
                                <h2 class="text-[22px] font-semibold text-[#0F172A]">Diagnosis (ICD-10)</h2>
                            </div>
                            <button
                                type="button"
                                wire:click="tambahDiagnosis"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-[#0F766E] hover:bg-[#F0FDFA] text-xs font-medium transition-colors cursor-pointer"
                            >
                                <span class="material-symbols-outlined text-[18px]">add</span>
                                <span>Tambah Diagnosis</span>
                            </button>
                        </div>

                        <div class="space-y-3">
                            @foreach($diagnosisList as $index => $diag)
                                <div class="flex items-start gap-3 p-3.5 rounded-lg bg-[#F8FAFC] border border-[#E2E8F0]">
                                    <span class="w-7 h-7 rounded-md bg-white border border-[#E2E8F0] text-[#475569] flex items-center justify-center text-xs font-semibold tabular-nums shrink-0 mt-1">
                                        {{ $index + 1 }}
                                    </span>

                                    <div class="flex-1 min-w-0">
                                        <select
                                            wire:model="diagnosisList.{{ $index }}.diagnosis_id"
                                            required
                                            aria-label="Pilih Diagnosis ICD-10"
                                            class="w-full px-3.5 py-2.5 rounded-lg bg-white border border-[#E2E8F0] text-[#0F172A] text-[14px] focus:border-[#0F766E] focus:ring-1 focus:ring-[#0F766E] focus:outline-none transition-colors"
                                        >
                                            <option value="">Pilih diagnosis ICD-10</option>
                                            @foreach($katalogDiagnoses as $katalogDiag)
                                                <option value="{{ $katalogDiag->id }}">
                                                    [{{ $katalogDiag->kode_icd }}] {{ $katalogDiag->nama_diagnosis }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error("diagnosisList.{$index}.diagnosis_id")
                                            <span class="text-xs text-[#BE123C] mt-1 block">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    @if(count($diagnosisList) > 1)
                                        <button
                                            type="button"
                                            wire:click="hapusDiagnosis({{ $index }})"
                                            title="Hapus Diagnosis"
                                            aria-label="Hapus Diagnosis"
                                            class="p-2 text-[#64748B] hover:text-[#BE123C] hover:bg-[#FFF1F2] rounded-lg transition-colors cursor-pointer shrink-0 mt-0.5"
                                        >
                                            <span class="material-symbols-outlined text-[18px]">delete</span>
                                        </button>
                                    @endif
                                </div>
                            @endforeach
                        </div>

                        @error('diagnosisList')
                            <span class="text-xs text-[#BE123C] block">{{ $message }}</span>
                        @enderror
                    </section>

                    <!-- CARD 3: TINDAKAN MEDIS -->
                    <section class="bg-white border border-[#E2E8F0] rounded-xl p-6 shadow-sm space-y-4">
                        <div class="flex items-center justify-between pb-4 border-b border-[#E2E8F0]">
                            <div class="flex items-center gap-2.5">
                                <span class="material-symbols-outlined text-[20px] text-[#0F766E]">medical_information</span>
                                <h2 class="text-[22px] font-semibold text-[#0F172A]">Tindakan Medis</h2>
                            </div>
                            <button
                                type="button"
                                wire:click="tambahTindakan"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-[#0F766E] hover:bg-[#F0FDFA] text-xs font-medium transition-colors cursor-pointer"
                            >
                                <span class="material-symbols-outlined text-[18px]">add</span>
                                <span>Tambah Tindakan</span>
                            </button>
                        </div>

                        <div class="space-y-3">
                            @foreach($tindakanList as $index => $tindakan)
                                @php
                                    $selectedTindakan = !empty($tindakan['tindakan_id']) ? $katalogTindakans->firstWhere('id', $tindakan['tindakan_id']) : null;
                                    $jumlahTindakan = max(1, (int) ($tindakan['jumlah'] ?? 1));
                                    $subtotalTindakan = $selectedTindakan ? ($selectedTindakan->tarif * $jumlahTindakan) : 0;
                                @endphp

                                <div class="flex flex-col sm:flex-row sm:items-center gap-3 p-3.5 rounded-lg bg-[#F8FAFC] border border-[#E2E8F0]">
                                    <span class="w-7 h-7 rounded-md bg-white border border-[#E2E8F0] text-[#475569] flex items-center justify-center text-xs font-semibold tabular-nums shrink-0">
                                        {{ $index + 1 }}
                                    </span>

                                    <div class="flex-1 min-w-0">
                                        <select
                                            wire:model.live="tindakanList.{{ $index }}.tindakan_id"
                                            required
                                            aria-label="Pilih Tindakan Medis"
                                            class="w-full px-3.5 py-2.5 rounded-lg bg-white border border-[#E2E8F0] text-[#0F172A] text-[14px] focus:border-[#0F766E] focus:ring-1 focus:ring-[#0F766E] focus:outline-none transition-colors"
                                        >
                                            <option value="">Pilih tindakan medis</option>
                                            @foreach($katalogTindakans as $katalogTind)
                                                <option value="{{ $katalogTind->id }}">
                                                    {{ $katalogTind->nama_tindakan }} &mdash; Rp {{ number_format($katalogTind->tarif, 0, ',', '.') }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error("tindakanList.{$index}.tindakan_id")
                                            <span class="text-xs text-[#BE123C] mt-1 block">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="flex items-center gap-3 shrink-0">
                                        <div class="w-24">
                                            <input
                                                type="number"
                                                wire:model.live="tindakanList.{{ $index }}.jumlah"
                                                min="1"
                                                required
                                                aria-label="Jumlah tindakan"
                                                class="w-full px-3 py-2.5 rounded-lg bg-white border border-[#E2E8F0] text-[#0F172A] text-[14px] text-center tabular-nums focus:border-[#0F766E] focus:ring-1 focus:ring-[#0F766E] focus:outline-none transition-colors"
                                            >
                                            @error("tindakanList.{$index}.jumlah")
                                                <span class="text-xs text-[#BE123C] mt-1 block">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div class="min-w-[110px] text-right">
                                            <span class="block text-[11px] text-[#64748B]">Subtotal</span>
                                            <span class="text-sm font-semibold text-[#0F172A] tabular-nums">
                                                Rp {{ number_format($subtotalTindakan, 0, ',', '.') }}
                                            </span>
                                        </div>

                                        @if(count($tindakanList) > 1)
                                            <button
                                                type="button"
                                                wire:click="hapusTindakan({{ $index }})"
                                                title="Hapus Tindakan"
                                                aria-label="Hapus Tindakan"
                                                class="p-2 text-[#64748B] hover:text-[#BE123C] hover:bg-[#FFF1F2] rounded-lg transition-colors cursor-pointer shrink-0"
                                            >
                                                <span class="material-symbols-outlined text-[18px]">delete</span>
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        @error('tindakanList')
                            <span class="text-xs text-[#BE123C] block">{{ $message }}</span>
                        @enderror
                    </section>

                    <!-- CARD 4: RESEP OBAT (OPTIONAL WITH TOGGLE) -->
                    <section class="bg-white border border-[#E2E8F0] rounded-xl p-6 shadow-sm space-y-5">
                        <div class="flex flex-wrap items-center justify-between gap-4 pb-4 border-b border-[#E2E8F0]">
                            <div class="flex items-center gap-2.5">
                                <span class="material-symbols-outlined text-[20px] text-[#0F766E]">medication</span>
                                <h2 class="text-[22px] font-semibold text-[#0F172A]">Resep Obat</h2>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-[#F1F5F9] text-[#475569]">Opsional</span>
                            </div>

                            <label class="inline-flex items-center gap-3 cursor-pointer select-none">
                                <span class="text-[13px] font-medium text-[#0F172A]">Berikan Resep Obat</span>
                                <input type="checkbox" wire:model.live="berikanResep" class="sr-only peer">
                                <div class="relative w-11 h-6 bg-[#F1F5F9] border border-[#E2E8F0] rounded-full peer peer-checked:bg-[#0F766E] peer-checked:border-[#0F766E] transition-colors after:content-[''] after:absolute after:top-0.5 after:left-0.5 after:bg-white after:rounded-full after:w-[18px] after:h-[18px] after:shadow-xs after:transition-transform peer-checked:after:translate-x-5"></div>
                            </label>
                        </div>

                        @if($berikanResep)
                            <div class="space-y-4">
                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-medium text-[#475569]">Daftar Obat</span>
                                    <button
                                        type="button"
                                        wire:click="tambahObat"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-[#0F766E] hover:bg-[#F0FDFA] text-xs font-medium transition-colors cursor-pointer"
                                    >
                                        <span class="material-symbols-outlined text-[18px]">add</span>
                                        <span>Tambah Obat</span>
                                    </button>
                                </div>

                                <div class="space-y-3">
                                    @foreach($resepList as $index => $resep)
                                        @php
                                            $selectedObat = !empty($resep['obat_id']) ? $obats->firstWhere('id', $resep['obat_id']) : null;
                                            $stokHabis = $selectedObat && ($selectedObat->stok <= 0 || $selectedObat->stok < (int) ($resep['jumlah'] ?? 1));
                                        @endphp

                                        <div class="p-3.5 rounded-lg bg-[#F8FAFC] border border-[#E2E8F0] space-y-2.5">
                                            <div class="flex flex-col md:flex-row md:items-start gap-3">
                                                <span class="w-7 h-7 rounded-md bg-white border border-[#E2E8F0] text-[#475569] flex items-center justify-center text-xs font-semibold tabular-nums shrink-0 md:mt-1.5">
                                                    {{ $index + 1 }}
                                                </span>

                                                <div class="flex-1 min-w-0">
                                                    <select
                                                        wire:model.live="resepList.{{ $index }}.obat_id"
                                                        required
                                                        aria-label="Pilih Obat"
                                                        class="w-full px-3.5 py-2.5 rounded-lg bg-white border border-[#E2E8F0] text-[#0F172A] text-[14px] focus:border-[#0F766E] focus:ring-1 focus:ring-[#0F766E] focus:outline-none transition-colors"
                                                    >
                                                        <option value="">Pilih obat</option>
                                                        @foreach($obats as $obat)
                                                            <option value="{{ $obat->id }}">
                                                                {{ $obat->nama_obat }} (Stok: {{ $obat->stok }} {{ $obat->satuan }}) &mdash; Rp {{ number_format($obat->harga, 0, ',', '.') }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    @error("resepList.{$index}.obat_id")
                                                        <span class="text-xs text-[#BE123C] mt-1 block">{{ $message }}</span>
                                                    @enderror
                                                </div>

                                                <div class="w-full md:w-24 shrink-0">
                                                    <input
                                                        type="number"
                                                        wire:model.live="resepList.{{ $index }}.jumlah"
                                                        min="1"
                                                        required
                                                        aria-label="Jumlah Obat"
                                                        class="w-full px-3 py-2.5 rounded-lg bg-white border border-[#E2E8F0] text-[#0F172A] text-[14px] text-center tabular-nums focus:border-[#0F766E] focus:ring-1 focus:ring-[#0F766E] focus:outline-none transition-colors"
                                                    >
                                                    @error("resepList.{$index}.jumlah")
                                                        <span class="text-xs text-[#BE123C] mt-1 block">{{ $message }}</span>
                                                    @enderror
                                                </div>

                                                <div class="flex-1 min-w-0">
                                                    <input
                                                        type="text"
                                                        wire:model="resepList.{{ $index }}.aturan_pakai"
                                                        required
                                                        placeholder="Aturan pakai (mis. 3x1 sesudah makan)"
                                                        class="w-full px-3.5 py-2.5 rounded-lg bg-white border border-[#E2E8F0] text-[#0F172A] text-[14px] focus:border-[#0F766E] focus:ring-1 focus:ring-[#0F766E] focus:outline-none transition-colors"
                                                    >
                                                    @error("resepList.{$index}.aturan_pakai")
                                                        <span class="text-xs text-[#BE123C] mt-1 block">{{ $message }}</span>
                                                    @enderror
                                                </div>

                                                @if(count($resepList) > 1)
                                                    <button
                                                        type="button"
                                                        wire:click="hapusObat({{ $index }})"
                                                        title="Hapus Obat"
                                                        aria-label="Hapus Obat"
                                                        class="p-2 text-[#64748B] hover:text-[#BE123C] hover:bg-[#FFF1F2] rounded-lg transition-colors cursor-pointer shrink-0 md:mt-1 self-end md:self-start"
                                                    >
                                                        <span class="material-symbols-outlined text-[18px]">delete</span>
                                                    </button>
                                                @endif
                                            </div>

                                            @if($stokHabis)
                                                <div class="inline-flex items-center gap-2 px-3 py-2 rounded-lg bg-[#FFFBEB] text-[#B45309] border border-[#FDE68A] text-xs font-medium">
                                                    <span class="material-symbols-outlined text-[16px] shrink-0">warning</span>
                                                    <span>
                                                        Stok klinik tidak mencukupi (tersedia {{ $selectedObat->stok }} {{ $selectedObat->satuan }}). Resep tetap tersimpan untuk ditebus di luar.
                                                    </span>
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>

                                @error('resepList')
                                    <span class="text-xs text-[#BE123C] block">{{ $message }}</span>
                                @enderror
                            </div>
                        @else
                            <p class="text-xs text-[#64748B]">Aktifkan toggle di atas jika pasien memerlukan resep obat.</p>
                        @endif
                    </section>

                    <!-- BOTTOM ACTION BAR -->
                    <div class="flex flex-wrap items-center justify-end gap-3 pt-2">
                        <a href="{{ route('dokter.dashboard') }}" class="inline-flex items-center justify-center px-4 py-2.5 rounded-lg border border-[#E2E8F0] bg-white hover:bg-[#F8FAFC] text-[#475569] font-medium text-sm transition-colors">
                            Batal
                        </a>
                        <button
                            type="submit"
                            wire:loading.attr="disabled"
                            class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-lg bg-[#0F766E] hover:bg-[#115E59] disabled:opacity-60 text-white font-semibold text-sm transition-colors shadow-sm cursor-pointer"
                        >
                            <span class="material-symbols-outlined text-[20px]">check_circle</span>
                            <span>Simpan &amp; Selesaikan Pemeriksaan</span>
                        </button>
                    </div>
                </form>
            @else
                <!-- TAB 2: RIWAYAT REKAM MEDIS LINTAS KUNJUNGAN -->
                <section class="space-y-4">
                    @forelse($riwayatKunjungan as $kunjungan)
                        @php
                            $emr = $kunjungan->pemeriksaan;
                            $diagsAktif = $emr->diagnosisPemeriksaans->where('aktif', true);
                            $diagsRevisi = $emr->diagnosisPemeriksaans->where('aktif', false);
                            $resepLalu = $emr->reseps->first();
                        @endphp
                        <article class="bg-white border border-[#E2E8F0] rounded-xl p-6 shadow-sm space-y-4">
                            <div class="flex flex-wrap items-start justify-between gap-3 pb-3 border-b border-[#E2E8F0]">
                                <div>
                                    <div class="flex items-center gap-2">
                                        <span class="text-sm font-semibold text-[#0F172A] tabular-nums">
                                            {{ $kunjungan->tanggal_daftar?->format('d/m/Y') }}
                                        </span>
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-medium bg-[#F0FDFA] text-[#0F766E] border border-[#0F766E]/20 tabular-nums">
                                            Antrean #{{ $kunjungan->nomor_antrean }}
                                        </span>
                                    </div>
                                    <p class="text-xs text-[#475569] mt-0.5">
                                        Pemeriksa: <strong class="text-[#0F172A]">{{ $kunjungan->dokter?->nama }}</strong> ({{ $kunjungan->dokter?->spesialis }})
                                    </p>
                                </div>
                                @if($emr->waktu_pemeriksaan)
                                    <span class="text-xs text-[#64748B] tabular-nums">
                                        {{ $emr->waktu_pemeriksaan->timezone('Asia/Jakarta')->format('H:i') }} WIB
                                    </span>
                                @endif
                            </div>

                            <!-- TTV Ringkas -->
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                                <div class="p-2.5 rounded-lg bg-[#F8FAFC] border border-[#E2E8F0]">
                                    <span class="block text-[11px] text-[#64748B]">Tekanan Darah</span>
                                    <span class="text-xs font-semibold text-[#0F172A] tabular-nums">{{ $emr->tekanan_darah ? $emr->tekanan_darah.' mmHg' : '—' }}</span>
                                </div>
                                <div class="p-2.5 rounded-lg bg-[#F8FAFC] border border-[#E2E8F0]">
                                    <span class="block text-[11px] text-[#64748B]">Suhu Tubuh</span>
                                    <span class="text-xs font-semibold text-[#0F172A] tabular-nums">{{ $emr->suhu_tubuh ? $emr->suhu_tubuh.' °C' : '—' }}</span>
                                </div>
                                <div class="p-2.5 rounded-lg bg-[#F8FAFC] border border-[#E2E8F0]">
                                    <span class="block text-[11px] text-[#64748B]">Nadi</span>
                                    <span class="text-xs font-semibold text-[#0F172A] tabular-nums">{{ $emr->nadi ? $emr->nadi.' bpm' : '—' }}</span>
                                </div>
                                <div class="p-2.5 rounded-lg bg-[#F8FAFC] border border-[#E2E8F0]">
                                    <span class="block text-[11px] text-[#64748B]">Berat Badan</span>
                                    <span class="text-xs font-semibold text-[#0F172A] tabular-nums">{{ $emr->berat_badan ? $emr->berat_badan.' kg' : '—' }}</span>
                                </div>
                            </div>

                            <!-- Keluhan & Hasil Pemeriksaan -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-xs">
                                <div class="p-3 rounded-lg bg-[#F8FAFC] border border-[#E2E8F0]">
                                    <span class="block font-semibold text-[#475569] mb-1">Keluhan</span>
                                    <p class="text-[#0F172A]">{{ $emr->keluhan }}</p>
                                </div>
                                <div class="p-3 rounded-lg bg-[#F8FAFC] border border-[#E2E8F0]">
                                    <span class="block font-semibold text-[#475569] mb-1">Hasil Pemeriksaan</span>
                                    <p class="text-[#0F172A]">{{ $emr->hasil_pemeriksaan }}</p>
                                </div>
                            </div>

                            <!-- Diagnosis ICD-10 -->
                            <div class="space-y-1.5">
                                <span class="block text-xs font-semibold text-[#475569]">Diagnosis ICD-10</span>
                                <div class="flex flex-wrap gap-2">
                                    @foreach($diagsAktif as $d)
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-medium bg-[#ECFDF5] text-[#047857] border border-[#BBF7D0]">
                                            <span class="font-mono font-semibold">[{{ $d->katalogDiagnosis->kode_icd }}]</span>
                                            <span>{{ $d->katalogDiagnosis->nama_diagnosis }}</span>
                                            <span class="text-[10px] uppercase font-bold">(Aktif)</span>
                                        </span>
                                    @endforeach
                                    @foreach($diagsRevisi as $d)
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs bg-[#F1F5F9] text-[#64748B] line-through">
                                            <span class="font-mono">[{{ $d->katalogDiagnosis->kode_icd }}]</span>
                                            <span>{{ $d->katalogDiagnosis->nama_diagnosis }}</span>
                                        </span>
                                    @endforeach
                                </div>
                            </div>

                            <!-- Tindakan & Obat -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-xs pt-2 border-t border-[#E2E8F0]">
                                <div>
                                    <span class="block font-semibold text-[#475569] mb-1.5">Tindakan Medis</span>
                                    @if($emr->tindakanPemeriksaans->isNotEmpty())
                                        <ul class="space-y-1 text-[#0F172A]">
                                            @foreach($emr->tindakanPemeriksaans as $t)
                                                <li>&bull; {{ $t->katalogTindakan->nama_tindakan }} ({{ $t->jumlah }}x)</li>
                                            @endforeach
                                        </ul>
                                    @else
                                        <span class="text-[#94A3B8]">Tidak ada tindakan</span>
                                    @endif
                                </div>

                                <div>
                                    <span class="block font-semibold text-[#475569] mb-1.5">
                                        Obat Diresepkan
                                        @if($resepLalu)
                                            <span class="ml-1 px-1.5 py-0.5 rounded bg-[#F1F5F9] text-[#475569] capitalize text-[10px]">{{ $resepLalu->status }}</span>
                                        @endif
                                    </span>
                                    @if($resepLalu && $resepLalu->detailReseps->isNotEmpty())
                                        <ul class="space-y-1 text-[#0F172A]">
                                            @foreach($resepLalu->detailReseps as $dr)
                                                <li>&bull; {{ $dr->obat->nama_obat }} ({{ $dr->jumlah }} {{ $dr->obat->satuan }}) &mdash; {{ $dr->aturan_pakai }}</li>
                                            @endforeach
                                        </ul>
                                    @else
                                        <span class="text-[#94A3B8]">Tanpa resep obat</span>
                                    @endif
                                </div>
                            </div>
                        </article>
                    @empty
                        <div class="bg-white border border-[#E2E8F0] rounded-xl p-10 text-center text-[#64748B]">
                            <span class="material-symbols-outlined text-[32px] text-[#94A3B8] mb-2 block">folder_off</span>
                            <p class="font-medium text-[#0F172A] text-sm">Belum ada riwayat pemeriksaan sebelumnya</p>
                            <p class="text-xs mt-1">Ini adalah kunjungan pertama pasien yang memiliki rekam medis.</p>
                        </div>
                    @endforelse
                </section>
            @endif
        </div>
    </div>
</div>
