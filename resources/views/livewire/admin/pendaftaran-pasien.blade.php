<div class="space-y-6">
  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-[#E2E8F0]/60">
    <div>
      <h1 class="text-[28px] font-semibold text-[#0F172A] tracking-tight">Pendaftaran Pasien</h1>
      <p class="text-xs text-[#475569] mt-0.5">Pencarian data rekam medis pasien atau pendaftaran pasien baru beserta penerbitan nomor antrean</p>
    </div>
    <a href="{{ route('admin.dashboard') }}"
      class="inline-flex items-center gap-2 px-3.5 py-2 rounded-lg border border-[#E2E8F0] bg-white hover:bg-[#F8FAFC] text-[#475569] text-xs font-medium transition-colors">
      <span class="material-symbols-outlined text-[18px]">arrow_back</span>
      <span>Kembali ke Dashboard</span>
    </a>
  </div>

  <!-- 2-COLUMN ASYMMETRIC GRID -->
  <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
    
    <!-- LEFT COLUMN: 65% Form Area (lg:col-span-8) -->
    <div class="lg:col-span-8 space-y-6">
      
      <!-- CARD 1: Pencarian & Identitas Pasien -->
      <section class="bg-white border border-[#E2E8F0] rounded-xl p-6 sm:p-7 shadow-sm space-y-6">
        <div class="flex items-center justify-between border-b border-[#E2E8F0] pb-4">
          <div class="flex items-center gap-2.5">
            <div class="w-8 h-8 rounded-lg bg-[#F0FDFA] text-[#0F766E] flex items-center justify-center">
              <span class="material-symbols-outlined text-[18px]">person_search</span>
            </div>
            <h2 class="text-[22px] font-semibold text-[#0F172A]">Identitas Pasien</h2>
          </div>
          <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium {{ $isPasienLama ? 'bg-[#ECFDF5] text-[#047857]' : 'bg-[#F1F5F9] text-[#475569]' }}">
            {{ $isPasienLama ? 'Pasien Lama' : 'Pasien Baru' }}
          </span>
        </div>

        <!-- Search Input -->
        <div class="relative">
          <label class="block text-[13px] font-medium text-[#0F172A] mb-1.5">Pencarian Rekam Medis (NIK / No. RM)</label>
          <div class="relative flex items-center">
            <span class="absolute left-3.5 text-[#475569] material-symbols-outlined text-[20px] pointer-events-none">search</span>
            <input type="text" wire:model.live="search" placeholder="Cari NIK / RM..." class="w-full pl-11 pr-24 py-3 rounded-lg bg-white border border-[#E2E8F0] text-[#0F172A] placeholder:text-[#475569] text-[15px] focus:border-[#0F766E] focus:ring-1 focus:ring-[#0F766E] focus:outline-none transition-colors">
            @if($search || $isPasienLama)
              <button type="button" wire:click="resetPasien" class="absolute right-3 px-2.5 py-1 rounded-lg bg-[#F1F5F9] hover:bg-[#E2E8F0] text-[#475569] text-xs font-medium transition-colors cursor-pointer">
                Reset
              </button>
            @endif
          </div>
        </div>

        @if($isPasienLama)
          <!-- STATE A: Existing Patient Profile Card -->
          <div class="p-5 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0] space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
              <div class="flex items-start gap-3.5">
                <div class="w-12 h-12 rounded-full bg-[#F0FDFA] text-[#0F766E] text-lg font-bold flex items-center justify-center shrink-0 border border-[#0F766E]/20">
                  {{ strtoupper(substr(($pasienLama?->nama ?? $nama) ?? 'P', 0, 2)) }}
                </div>
                <div>
                  <div class="flex items-center gap-2 flex-wrap">
                    <h3 class="text-lg text-[#0F172A] font-semibold">{{ $pasienLama?->nama ?? $nama }}</h3>
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-[#F1F5F9] text-[#0F172A] tabular-nums border border-[#E2E8F0]">
                      No. RM: <strong class="ml-1">{{ $pasienLama?->no_rm ?? '-' }}</strong>
                    </span>
                  </div>
                  <p class="text-xs text-[#475569] mt-1">NIK: <span class="tabular-nums font-medium text-[#0F172A]">{{ $pasienLama?->nomor_identitas ?? $nomor_identitas }}</span></p>
                </div>
              </div>
              <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium bg-[#ECFDF5] text-[#047857] shrink-0">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                <span>Rekam Medis Aktif</span>
              </span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-3 border-t border-[#E2E8F0]">
              <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-[17px] text-[#475569]">cake</span>
                <span class="text-xs text-[#475569]">Tanggal Lahir:</span>
                <span class="text-xs font-medium text-[#0F172A] tabular-nums">
                  {{ $pasienLama?->tanggal_lahir ? $pasienLama->tanggal_lahir->format('d/m/Y') : ($tanggal_lahir ?: '-') }}
                </span>
              </div>
              <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-[17px] text-[#475569]">phone</span>
                <span class="text-xs text-[#475569]">No. Telepon:</span>
                <span class="text-xs font-medium text-[#0F172A] tabular-nums">{{ ($pasienLama?->no_telepon ?? $no_telepon) ?: '-' }}</span>
              </div>
              <div class="flex items-start gap-2 sm:col-span-2">
                <span class="material-symbols-outlined text-[17px] text-[#475569] mt-0.5">location_on</span>
                <span class="text-xs text-[#475569]">Alamat:</span>
                <span class="text-xs font-medium text-[#0F172A]">{{ ($pasienLama?->alamat ?? $alamat) ?: '-' }}</span>
              </div>
            </div>

            <!-- Active Insurance Pills -->
            <div class="pt-3 border-t border-[#E2E8F0]">
              <span class="text-xs font-medium text-[#475569] block mb-2">Asuransi & Penjamin Aktif:</span>
              <div class="flex flex-wrap items-center gap-2">
                @if($pasienLama && $pasienLama->asuransiPasiens->isNotEmpty())
                  @foreach($pasienLama->asuransiPasiens as $asuransi)
                    <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-white border border-[#E2E8F0] text-xs shadow-xs">
                      <span class="w-2 h-2 rounded-full {{ $asuransi->prioritas === '1' ? 'bg-[#0F766E]' : 'bg-[#6366F1]' }}"></span>
                      <span class="font-medium text-[#0F172A]">{{ $asuransi->perusahaanAsuransi->nama }}</span>
                      <span class="text-[#475569] font-mono tabular-nums">({{ $asuransi->nomor_polis }})</span>
                      <span class="px-1.5 py-0.5 rounded text-[10px] font-semibold {{ $asuransi->prioritas === '1' ? 'bg-[#F0FDFA] text-[#0F766E]' : 'bg-[#F5F3FF] text-[#6366F1]' }}">
                        P{{ $asuransi->prioritas }}
                      </span>
                    </div>
                  @endforeach
                @else
                  <span class="text-xs text-[#64748B] italic">Pasien Umum (Tanpa Asuransi)</span>
                @endif
              </div>
            </div>
          </div>
        @else
          <!-- STATE B: New Patient 2-Column Form + Insurance Rows -->
          <div class="space-y-6 pt-2">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <label class="block">
                <span class="block text-[13px] font-medium text-[#0F172A] mb-1">NIK (16 Digit) *</span>
                <input type="text" wire:model="nomor_identitas" maxlength="16" placeholder="Contoh: 320101..." class="w-full px-3.5 py-2.5 rounded-lg bg-white border border-[#E2E8F0] text-[#0F172A] text-[15px] focus:border-[#0F766E] focus:ring-1 focus:ring-[#0F766E] focus:outline-none">
                @error('nomor_identitas') <span class="text-xs text-[#BE123C] mt-1 block">{{ $message }}</span> @enderror
              </label>

              <label class="block">
                <span class="block text-[13px] font-medium text-[#0F172A] mb-1">Nama Lengkap Pasien *</span>
                <input type="text" wire:model="nama" placeholder="Nama lengkap" class="w-full px-3.5 py-2.5 rounded-lg bg-white border border-[#E2E8F0] text-[#0F172A] text-[15px] focus:border-[#0F766E] focus:ring-1 focus:ring-[#0F766E] focus:outline-none">
                @error('nama') <span class="text-xs text-[#BE123C] mt-1 block">{{ $message }}</span> @enderror
              </label>

              <label class="block">
                <span class="block text-[13px] font-medium text-[#0F172A] mb-1">Tanggal Lahir *</span>
                <input type="date" wire:model="tanggal_lahir" class="w-full px-3.5 py-2.5 rounded-lg bg-white border border-[#E2E8F0] text-[#0F172A] text-[15px] focus:border-[#0F766E] focus:ring-1 focus:ring-[#0F766E] focus:outline-none">
                @error('tanggal_lahir') <span class="text-xs text-[#BE123C] mt-1 block">{{ $message }}</span> @enderror
              </label>

              <label class="block">
                <span class="block text-[13px] font-medium text-[#0F172A] mb-1">No. Telepon *</span>
                <input type="tel" wire:model="no_telepon" placeholder="0812..." class="w-full px-3.5 py-2.5 rounded-lg bg-white border border-[#E2E8F0] text-[#0F172A] text-[15px] focus:border-[#0F766E] focus:ring-1 focus:ring-[#0F766E] focus:outline-none">
                @error('no_telepon') <span class="text-xs text-[#BE123C] mt-1 block">{{ $message }}</span> @enderror
              </label>

              <label class="block sm:col-span-2">
                <span class="block text-[13px] font-medium text-[#0F172A] mb-1">Alamat Domisili *</span>
                <input type="text" wire:model="alamat" placeholder="Alamat domisili" class="w-full px-3.5 py-2.5 rounded-lg bg-white border border-[#E2E8F0] text-[#0F172A] text-[15px] focus:border-[#0F766E] focus:ring-1 focus:ring-[#0F766E] focus:outline-none">
                @error('alamat') <span class="text-xs text-[#BE123C] mt-1 block">{{ $message }}</span> @enderror
              </label>
            </div>

            <!-- Asuransi Pasien (Maks. 2) -->
            <div class="border border-[#E2E8F0] rounded-xl p-4 bg-[#F8FAFC] space-y-3">
              <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-[18px] text-[#0F766E]">health_and_safety</span>
                <span class="text-[13px] text-[#0F172A] font-semibold">Asuransi Pasien (Maks. 2)</span>
                <span class="text-xs font-medium px-2 py-0.5 rounded-full bg-[#F1F5F9] text-[#475569]">Opsional</span>
              </div>

              <!-- Row 1: Asuransi 1 -->
              <div class="p-3.5 rounded-lg bg-white border border-[#E2E8F0] grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
                <div class="sm:col-span-5">
                  <label class="block text-xs font-medium text-[#475569] mb-1">Perusahaan Asuransi</label>
                  <select wire:model="asuransi_1_id" class="w-full px-3 py-2 rounded-lg bg-white border border-[#E2E8F0] text-[#0F172A] text-[13px] focus:border-[#0F766E] focus:ring-1 focus:ring-[#0F766E] focus:outline-none">
                    <option value="">-- Tanpa Asuransi 1 --</option>
                    @foreach($perusahaanAsuransis as $perusahaan)
                      <option value="{{ $perusahaan->id }}">{{ $perusahaan->nama }} ({{ $perusahaan->kode_asuransi }})</option>
                    @endforeach
                  </select>
                </div>
                <div class="sm:col-span-4">
                  <label class="block text-xs font-medium text-[#475569] mb-1">Nomor Polis</label>
                  <input type="text" wire:model="nomor_polis_1" placeholder="Nomor polis" class="w-full px-3 py-2 rounded-lg bg-white border border-[#E2E8F0] text-[#0F172A] text-[13px] focus:border-[#0F766E] focus:ring-1 focus:ring-[#0F766E] focus:outline-none font-mono">
                </div>
                <div class="sm:col-span-3">
                  <label class="block text-xs font-medium text-[#475569] mb-1">Prioritas</label>
                  <span class="inline-flex items-center justify-center w-full px-3 py-2 rounded-lg bg-[#F0FDFA] text-[#0F766E] text-xs font-medium border border-[#0F766E]/20">1 (Utama)</span>
                </div>
              </div>

              <!-- Row 2: Asuransi 2 -->
              <div class="p-3.5 rounded-lg bg-white border border-[#E2E8F0] grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
                <div class="sm:col-span-5">
                  <label class="block text-xs font-medium text-[#475569] mb-1">Perusahaan Asuransi</label>
                  <select wire:model="asuransi_2_id" class="w-full px-3 py-2 rounded-lg bg-white border border-[#E2E8F0] text-[#0F172A] text-[13px] focus:border-[#0F766E] focus:ring-1 focus:ring-[#0F766E] focus:outline-none">
                    <option value="">-- Tanpa Asuransi 2 --</option>
                    @foreach($perusahaanAsuransis as $perusahaan)
                      <option value="{{ $perusahaan->id }}">{{ $perusahaan->nama }} ({{ $perusahaan->kode_asuransi }})</option>
                    @endforeach
                  </select>
                </div>
                <div class="sm:col-span-4">
                  <label class="block text-xs font-medium text-[#475569] mb-1">Nomor Polis</label>
                  <input type="text" wire:model="nomor_polis_2" placeholder="Nomor polis" class="w-full px-3 py-2 rounded-lg bg-white border border-[#E2E8F0] text-[#0F172A] text-[13px] focus:border-[#0F766E] focus:ring-1 focus:ring-[#0F766E] focus:outline-none font-mono">
                </div>
                <div class="sm:col-span-3">
                  <label class="block text-xs font-medium text-[#475569] mb-1">Prioritas</label>
                  <span class="inline-flex items-center justify-center w-full px-3 py-2 rounded-lg bg-[#F1F5F9] text-[#475569] text-xs font-medium border border-[#E2E8F0]">2 (Sekunder)</span>
                </div>
              </div>
            </div>
          </div>
        @endif
      </section>

      <!-- CARD 2: Pilih Jadwal & Dokter -->
      <section class="bg-white border border-[#E2E8F0] rounded-xl p-6 sm:p-7 shadow-sm space-y-6">
        <div class="flex items-center justify-between border-b border-[#E2E8F0] pb-4">
          <div class="flex items-center gap-2.5">
            <div class="w-8 h-8 rounded-lg bg-[#F0FDFA] text-[#0F766E] flex items-center justify-center">
              <span class="material-symbols-outlined text-[18px]">calendar_clock</span>
            </div>
            <h2 class="text-[22px] font-semibold text-[#0F172A]">Jadwal & Dokter</h2>
          </div>
          <span class="text-xs font-medium px-2.5 py-1 rounded-full bg-[#F0FDFA] text-[#0F766E] border border-[#0F766E]/20">
            Hari: <strong>{{ $hariPilihan }}</strong>
          </span>
        </div>

        <div class="max-w-xs">
          <label class="block text-[13px] font-medium text-[#0F172A] mb-1.5">Tanggal Kunjungan *</label>
          <div class="relative flex items-center">
            <span class="absolute left-3.5 text-[#475569] material-symbols-outlined text-[18px] pointer-events-none">calendar_today</span>
            <input type="date" wire:model.live="tanggal_daftar" min="{{ now('Asia/Jakarta')->toDateString() }}" class="w-full pl-10 pr-3.5 py-2.5 rounded-lg bg-white border border-[#E2E8F0] text-[#0F172A] text-[15px] focus:border-[#0F766E] focus:ring-1 focus:ring-[#0F766E] focus:outline-none">
          </div>
          @error('tanggal_daftar') <span class="text-xs text-[#BE123C] mt-1 block">{{ $message }}</span> @enderror
        </div>

        <div>
          <label class="block text-[13px] font-medium text-[#0F172A] mb-2.5">Pilih Dokter Bertugas (Hari {{ $hariPilihan }}) *</label>
          @if($doktersTersedia->isNotEmpty())
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5">
              @foreach($doktersTersedia as $dokter)
                <label class="relative flex flex-col justify-between p-4 rounded-xl border cursor-pointer transition-all {{ $dokter_id == $dokter->id ? 'border-[#0F766E] bg-[#F0FDFA]/60 ring-2 ring-[#0F766E]/20 shadow-xs' : 'border-[#E2E8F0] bg-white hover:border-[#CBD5E1] hover:bg-[#F8FAFC]' }}">
                  <div class="flex items-start justify-between gap-2">
                    <div class="flex items-center gap-3">
                      <div class="w-10 h-10 rounded-full {{ $dokter_id == $dokter->id ? 'bg-[#0F766E] text-white' : 'bg-[#F1F5F9] text-[#475569]' }} font-semibold text-xs flex items-center justify-center shrink-0">
                        {{ strtoupper(substr($dokter->nama, 0, 2)) }}
                      </div>
                      <div>
                        <div class="text-[14px] font-semibold text-[#0F172A] leading-snug">{{ $dokter->nama }}</div>
                        <div class="text-xs text-[#475569]">{{ $dokter->spesialis }}</div>
                      </div>
                    </div>
                    <input type="radio" wire:model.live="dokter_id" value="{{ $dokter->id }}" class="mt-1 text-[#0F766E] focus:ring-[#0F766E] h-4 w-4">
                  </div>
                  @if($dokter->jadwalPrakteks->isNotEmpty())
                    <div class="mt-3 pt-2.5 border-t border-[#E2E8F0] space-y-1">
                      @foreach($dokter->jadwalPrakteks as $j)
                        <div class="flex items-center gap-1.5 text-[11px] text-[#0F766E] font-medium">
                          <span class="material-symbols-outlined text-[14px]">schedule</span>
                          <span class="tabular-nums">{{ $j->jam_mulai }} - {{ $j->jam_selesai }} WIB</span>
                        </div>
                      @endforeach
                    </div>
                  @endif
                </label>
              @endforeach
            </div>
            @error('dokter_id') <span class="text-xs text-[#BE123C] mt-2 block">{{ $message }}</span> @enderror
          @else
            <div class="p-4 rounded-xl bg-[#FFFBEB] border border-[#FDE68A] text-xs text-[#92400E] flex items-start gap-2.5">
              <span class="material-symbols-outlined text-[20px] text-[#D97706] shrink-0">warning</span>
              <div>
                <span class="font-semibold block">Tidak ada dokter bertugas</span>
                <span>Tidak ada dokter yang memiliki jadwal atau dokter berstatus tidak hadir pada hari {{ $hariPilihan }}. Silakan pilih tanggal lain.</span>
              </div>
            </div>
          @endif
        </div>
      </section>
    </div>

    <!-- RIGHT COLUMN: 35% Sticky Summary Card (lg:col-span-4) -->
    <div class="lg:col-span-4 sticky top-6 space-y-4">
      <section class="bg-white border border-[#E2E8F0] rounded-xl p-6 shadow-sm space-y-5">
        <div class="border-b border-[#E2E8F0] pb-4">
          <div class="flex items-center justify-between">
            <span class="text-xs text-[#475569] uppercase tracking-wider font-semibold">Ringkasan Pendaftaran</span>
            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
          </div>
          <h2 class="text-[22px] font-semibold text-[#0F172A] mt-1">Verifikasi Pasien</h2>
        </div>

        <div class="space-y-4 text-xs">
          <div class="p-3.5 rounded-lg bg-[#F8FAFC] border border-[#E2E8F0]">
            <span class="text-xs font-medium text-[#475569] block mb-0.5">Nama Pasien</span>
            <div class="text-lg font-semibold text-[#0F172A]">{{ ($isPasienLama ? $pasienLama?->nama : $nama) ?: 'Belum diisi' }}</div>
            @if($isPasienLama && $pasienLama)
              <div class="text-[11px] text-[#475569] mt-1">No. RM: <strong class="font-mono text-[#0F172A]">{{ $pasienLama->no_rm }}</strong></div>
            @endif
          </div>

          <div class="p-3.5 rounded-lg bg-[#F8FAFC] border border-[#E2E8F0]">
            <span class="text-xs font-medium text-[#475569] block mb-0.5">Tanggal Kunjungan</span>
            <span class="text-xs font-semibold text-[#0F172A] tabular-nums block">
              {{ $tanggal_daftar ? \Carbon\Carbon::parse($tanggal_daftar)->translatedFormat('l, d F Y') : '-' }}
            </span>
          </div>

          <div class="p-3.5 rounded-lg bg-[#F8FAFC] border border-[#E2E8F0]">
            <span class="text-xs font-medium text-[#475569] block mb-0.5">Dokter Tujuan</span>
            @php
              $selectedDokter = $doktersTersedia->firstWhere('id', $dokter_id);
            @endphp
            @if($selectedDokter)
              <div class="text-[14px] font-semibold text-[#0F172A]">{{ $selectedDokter->nama }}</div>
              <div class="text-xs text-[#475569]">{{ $selectedDokter->spesialis }}</div>
            @else
              <span class="text-xs text-[#94A3B8] italic">Belum dipilih</span>
            @endif
          </div>
        </div>

        <div class="pt-2">
          <button type="button" wire:click="simpanPendaftaran"
            @disabled($doktersTersedia->isEmpty() || ! $dokter_id)
            class="w-full inline-flex items-center justify-center gap-2 px-3 py-3 rounded-lg bg-[#0F766E] hover:bg-[#115E59] disabled:bg-[#E2E8F0] disabled:text-[#94A3B8] disabled:cursor-not-allowed text-white font-semibold text-[13px] transition-colors shadow-sm cursor-pointer">
            <span class="material-symbols-outlined text-[19px]">confirmation_number</span>
            <span class="truncate">Terbitkan Nomor Antrean</span>
          </button>
        </div>
      </section>
    </div>
  </div>

  <!-- MODAL: Sleek Modal for Printable Queue Ticket -->
  @if($tiketAntrean)
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/45 p-4">
      <div class="bg-white border border-[#E2E8F0] rounded-2xl p-6 shadow-2xl max-w-sm w-full">
        <div class="flex items-center justify-between pb-3 border-b border-[#E2E8F0]">
          <div class="flex items-center gap-2">
            <span class="material-symbols-outlined text-[#0F766E] text-[20px]">local_hospital</span>
            <span class="font-semibold text-[#0F172A] text-[13px]">Klinik Sehat Bersama</span>
          </div>
          <button type="button" wire:click="tutupTiket" class="text-[#475569] hover:text-[#0F172A] p-1 rounded-lg cursor-pointer">
            <span class="material-symbols-outlined text-[20px]">close</span>
          </button>
        </div>

        <div class="py-5 text-center space-y-4">
          <div class="p-5 rounded-xl bg-[#F0FDFA] border border-[#0F766E]/20 text-center">
            <span class="text-xs text-[#0F766E] uppercase tracking-wider font-semibold block">Nomor Antrean</span>
            <span class="text-[40px] text-[#0F766E] font-bold tabular-nums block my-1 tracking-tight">#{{ $tiketAntrean['nomor_antrean'] ?? '' }}</span>
          </div>

          <div class="p-3.5 rounded-lg bg-[#F8FAFC] border border-[#E2E8F0] text-left space-y-2 text-xs">
            <div class="flex justify-between"><span class="text-[#475569]">Nama Pasien:</span><span class="font-semibold text-[#0F172A]">{{ $tiketAntrean['pasien_nama'] ?? ($tiketAntrean['nama_pasien'] ?? '') }}</span></div>
            <div class="flex justify-between"><span class="text-[#475569]">No. RM:</span><span class="font-semibold text-[#0F172A] tabular-nums">{{ $tiketAntrean['no_rm'] ?? '' }}</span></div>
            <div class="flex justify-between"><span class="text-[#475569]">Dokter:</span><span class="font-semibold text-[#0F172A]">{{ $tiketAntrean['dokter'] ?? '' }}</span></div>
            @if(!empty($tiketAntrean['spesialis']))
              <div class="flex justify-between"><span class="text-[#475569]">Spesialis:</span><span class="font-semibold text-[#0F172A]">{{ $tiketAntrean['spesialis'] }}</span></div>
            @endif
            <div class="flex justify-between"><span class="text-[#475569]">Tanggal:</span><span class="font-semibold text-[#0F172A] tabular-nums">{{ $tiketAntrean['tanggal'] ?? '' }}</span></div>
          </div>
        </div>

        <div class="pt-4 border-t border-[#E2E8F0] flex items-center justify-end gap-2.5">
          <button type="button" wire:click="tutupTiket" class="px-4 py-2 rounded-lg bg-[#0F766E] hover:bg-[#115E59] text-white font-medium text-[13px] transition-colors cursor-pointer">
            Selesai
          </button>
        </div>
      </div>
    </div>
  @endif
</div>
