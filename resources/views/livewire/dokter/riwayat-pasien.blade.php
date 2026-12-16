<div class="space-y-6">
    <!-- TOP BAR -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-[#E2E8F0]/60">
        <div>
            <h1 class="text-[28px] font-semibold text-[#0F172A] tracking-tight">Riwayat Pemeriksaan Pasien</h1>
            <p class="text-xs text-[#475569] mt-0.5">Telusuri seluruh rekam medis pasien yang pernah ditangani beserta TTV, diagnosis, tindakan, obat, dan revisi diagnosis</p>
        </div>

        <a href="{{ route('dokter.dashboard') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg border border-[#E2E8F0] bg-white hover:bg-[#F8FAFC] text-[#475569] text-xs font-medium transition-colors shrink-0">
            <span class="material-symbols-outlined text-[16px]">arrow_back</span>
            <span>Kembali ke Antrean</span>
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-[34%_minmax(0,1fr)] gap-6 items-start">
        <!-- PANEL KIRI: DAFTAR PASIEN YANG PERNAH DITANGANI -->
        <section class="bg-white border border-[#E2E8F0] rounded-xl shadow-sm overflow-hidden">
            <div class="p-4 border-b border-[#E2E8F0] space-y-3">
                <div class="flex items-center justify-between">
                    <h2 class="text-sm font-semibold text-[#0F172A]">Daftar Pasien</h2>
                    <span class="text-xs text-[#475569] bg-[#F8FAFC] border border-[#E2E8F0] px-2.5 py-0.5 rounded-full tabular-nums">
                        {{ $pasiens->count() }} Pasien
                    </span>
                </div>

                <div class="relative">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-[#475569] material-symbols-outlined text-[17px] pointer-events-none">search</span>
                    <input type="text"
                        wire:model.live.debounce.300ms="search"
                        placeholder="Cari nama, RM, NIK, keluhan, ICD-10..."
                        class="w-full pl-9 pr-3 py-2 rounded-lg bg-[#F8FAFC] border border-[#E2E8F0] text-xs text-[#0F172A] focus:bg-white focus:border-[#0F766E] focus:outline-none">
                </div>
            </div>

            <div class="divide-y divide-[#E2E8F0] max-h-[640px] overflow-y-auto">
                @forelse($pasiens as $pasien)
                    @php
                        $terakhir = $pasien->pendaftarans->first();
                        $isSelected = $selectedPasienId === $pasien->id;
                    @endphp
                    <button type="button"
                        wire:click="pilihPasien({{ $pasien->id }})"
                        class="w-full text-left p-4 transition-colors cursor-pointer {{ $isSelected ? 'bg-[#F0FDFA] border-l-4 border-l-[#0F766E]' : 'hover:bg-[#F8FAFC]' }}">
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <div class="font-semibold text-sm text-[#0F172A] truncate">{{ $pasien->nama }}</div>
                                <div class="text-xs text-[#64748B] tabular-nums mt-0.5">RM: {{ $pasien->no_rm }}</div>
                            </div>
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-white border border-[#E2E8F0] text-[#0F766E] tabular-nums shrink-0">
                                {{ $pasien->jumlah_kunjungan_dokter }}x
                            </span>
                        </div>
                        @if($terakhir)
                            <div class="text-[11px] text-[#64748B] mt-2 tabular-nums">
                                Kunjungan terakhir: {{ $terakhir->tanggal_daftar?->format('d/m/Y') }}
                            </div>
                        @endif
                    </button>
                @empty
                    <div class="p-8 text-center text-[#64748B] text-xs">
                        <span class="material-symbols-outlined text-[28px] text-[#94A3B8] mb-2 block">person_search</span>
                        Belum ada pasien yang sesuai dengan pencarian.
                    </div>
                @endforelse
            </div>
        </section>

        <!-- PANEL KANAN: DETAIL REKAM MEDIS LINTAS KUNJUNGAN -->
        <section class="space-y-4">
            @if($selectedPasien)
                <!-- Header Pasien Terpilih -->
                <div class="bg-white border border-[#E2E8F0] rounded-xl p-5 shadow-sm flex flex-wrap items-center justify-between gap-4">
                    <div class="flex items-center gap-3.5">
                        <div class="w-11 h-11 rounded-full bg-[#F0FDFA] border border-[#0F766E]/20 text-[#0F766E] flex items-center justify-center font-bold shrink-0">
                            {{ strtoupper(substr($selectedPasien->nama ?? 'P', 0, 2)) }}
                        </div>
                        <div>
                            <h2 class="text-lg font-semibold text-[#0F172A]">{{ $selectedPasien->nama }}</h2>
                            <div class="text-xs text-[#475569] tabular-nums flex flex-wrap items-center gap-2 mt-0.5">
                                <span>RM: {{ $selectedPasien->no_rm }}</span>
                                <span>&bull;</span>
                                <span>NIK: {{ $selectedPasien->nomor_identitas }}</span>
                                <span>&bull;</span>
                                <span>{{ \Carbon\Carbon::parse($selectedPasien->tanggal_lahir)->age }} thn</span>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-wrap gap-1.5">
                        @forelse($selectedPasien->asuransiPasiens as $asr)
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-xs font-medium bg-[#F1F5F9] text-[#0F172A] border border-[#E2E8F0]">
                                {{ $asr->perusahaanAsuransi->nama }} (P{{ $asr->prioritas }})
                            </span>
                        @empty
                            <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-medium bg-[#F8FAFC] text-[#64748B] border border-[#E2E8F0]">
                                Umum / Mandiri
                            </span>
                        @endforelse
                    </div>
                </div>

                <!-- Timeline Kunjungan -->
                @forelse($riwayatKunjungan as $kunjungan)
                    @php
                        $emr = $kunjungan->pemeriksaan;
                        $diagsAktif = $emr->diagnosisPemeriksaans->where('aktif', true);
                        $diagsRevisi = $emr->diagnosisPemeriksaans->where('aktif', false);
                        $resep = $emr->reseps->first();
                        $milikDokterIni = $dokter && $kunjungan->dokter_id === $dokter->id;
                    @endphp

                    <article class="bg-white border border-[#E2E8F0] rounded-xl p-6 shadow-sm space-y-4">
                        <div class="flex flex-wrap items-start justify-between gap-3 pb-3 border-b border-[#E2E8F0]">
                            <div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="text-sm font-semibold text-[#0F172A] tabular-nums">
                                        {{ $kunjungan->tanggal_daftar?->format('d/m/Y') }}
                                    </span>
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-medium bg-[#F0FDFA] text-[#0F766E] border border-[#0F766E]/20 tabular-nums">
                                        Antrean #{{ $kunjungan->nomor_antrean }}
                                    </span>
                                    @if($emr->waktu_pemeriksaan)
                                        <span class="text-xs text-[#64748B] tabular-nums">
                                            &bull; {{ $emr->waktu_pemeriksaan->timezone('Asia/Jakarta')->format('H:i') }} WIB
                                        </span>
                                    @endif
                                </div>
                                <p class="text-xs text-[#475569] mt-1">
                                    Dokter Pemeriksa: <strong class="text-[#0F172A]">{{ $kunjungan->dokter?->nama }}</strong>
                                    ({{ $kunjungan->dokter?->spesialis }})
                                </p>
                            </div>

                            @if($milikDokterIni)
                                <a href="{{ route('dokter.riwayat', $kunjungan->id) }}"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-[#0F766E] hover:bg-[#115E59] text-white text-xs font-medium transition-colors shadow-xs">
                                    <span class="material-symbols-outlined text-[16px]">edit_note</span>
                                    <span>Revisi Diagnosis</span>
                                </a>
                            @endif
                        </div>

                        <!-- Tanda Vital -->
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

                        <!-- Keluhan, Hasil Pemeriksaan & Catatan -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-xs">
                            <div class="p-3 rounded-lg bg-[#F8FAFC] border border-[#E2E8F0]">
                                <span class="block font-semibold text-[#475569] mb-1">Keluhan Utama</span>
                                <p class="text-[#0F172A]">{{ $emr->keluhan }}</p>
                            </div>
                            <div class="p-3 rounded-lg bg-[#F8FAFC] border border-[#E2E8F0]">
                                <span class="block font-semibold text-[#475569] mb-1">Hasil Pemeriksaan</span>
                                <p class="text-[#0F172A]">{{ $emr->hasil_pemeriksaan }}</p>
                            </div>
                        </div>

                        @if($emr->catatan_tambahan)
                            <div class="p-3 rounded-lg bg-[#F8FAFC] border border-[#E2E8F0] text-xs">
                                <span class="block font-semibold text-[#475569] mb-1">Catatan Tambahan</span>
                                <p class="text-[#0F172A]">{{ $emr->catatan_tambahan }}</p>
                            </div>
                        @endif

                        <!-- Diagnosis ICD-10 -->
                        <div class="space-y-1.5">
                            <span class="block text-xs font-semibold text-[#475569]">Diagnosis ICD-10</span>
                            <div class="flex flex-wrap gap-2">
                                @foreach($diagsAktif as $diag)
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-medium bg-[#ECFDF5] text-[#047857] border border-[#BBF7D0]">
                                        <span class="font-mono font-semibold">[{{ $diag->katalogDiagnosis->kode_icd }}]</span>
                                        <span>{{ $diag->katalogDiagnosis->nama_diagnosis }}</span>
                                    </span>
                                @endforeach
                                @foreach($diagsRevisi as $diagLama)
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs bg-[#F1F5F9] text-[#64748B] line-through">
                                        <span class="font-mono">[{{ $diagLama->katalogDiagnosis->kode_icd }}]</span>
                                        <span>{{ $diagLama->katalogDiagnosis->nama_diagnosis }}</span>
                                    </span>
                                @endforeach
                            </div>
                        </div>

                        <!-- Tindakan & Resep -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-3 border-t border-[#E2E8F0] text-xs">
                            <div>
                                <span class="block font-semibold text-[#475569] mb-1.5">Tindakan Medis</span>
                                @if($emr->tindakanPemeriksaans->isNotEmpty())
                                    <ul class="space-y-1 text-[#0F172A]">
                                        @foreach($emr->tindakanPemeriksaans as $t)
                                            <li>&bull; {{ $t->katalogTindakan->nama_tindakan }} ({{ $t->jumlah }}x)</li>
                                        @endforeach
                                    </ul>
                                @else
                                    <span class="text-[#94A3B8]">Tidak ada tindakan medis</span>
                                @endif
                            </div>

                            <div>
                                <span class="block font-semibold text-[#475569] mb-1.5">
                                    Resep Obat
                                    @if($resep)
                                        <span class="ml-1 px-1.5 py-0.5 rounded bg-[#F1F5F9] text-[#475569] capitalize text-[10px]">{{ $resep->status }}</span>
                                    @endif
                                </span>
                                @if($resep && $resep->detailReseps->isNotEmpty())
                                    <ul class="space-y-1 text-[#0F172A]">
                                        @foreach($resep->detailReseps as $dr)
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
                    <div class="bg-white border border-[#E2E8F0] rounded-xl p-10 text-center text-[#64748B] text-sm">
                        Belum ada catatan pemeriksaan untuk pasien ini.
                    </div>
                @endforelse
            @else
                <div class="bg-white border border-[#E2E8F0] rounded-xl p-12 text-center text-[#64748B]">
                    <span class="material-symbols-outlined text-[36px] text-[#94A3B8] mb-2 block">folder_shared</span>
                    <p class="font-medium text-[#0F172A] text-sm">Pilih pasien di panel kiri untuk melihat rekam medis lengkap</p>
                </div>
            @endif
        </section>
    </div>
</div>
