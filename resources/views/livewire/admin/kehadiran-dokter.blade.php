<div class="space-y-8">
  <!-- TOP BAR -->
  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-[#E2E8F0]/60">
    <div>
      <h1 class="text-[28px] font-semibold text-[#0F172A] tracking-tight">Jadwal Dokter</h1>
      <p class="text-xs text-[#475569] mt-0.5">Manajemen kehadiran dan pengalihan pasien antar dokter bertugas (Hari {{ $hariIndonesia }})</p>
    </div>
    <div class="flex flex-wrap items-center gap-3 shrink-0">
      <div class="relative flex items-center">
        <span class="absolute left-3.5 text-[#475569] material-symbols-outlined text-[18px] pointer-events-none">calendar_month</span>
        <input type="date" wire:model.live="tanggal" aria-label="Pilih tanggal jadwal dokter" class="pl-10 pr-3.5 py-2.5 rounded-lg bg-white border border-[#E2E8F0] text-[#0F172A] text-[13px] focus:border-[#0F766E] focus:ring-1 focus:ring-[#0F766E] focus:outline-none transition-colors">
      </div>
      <button type="button"
        wire:click="bukaModalTambahDokter"
        class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-lg bg-[#0F766E] hover:bg-[#115E59] text-white text-xs font-medium transition-colors shadow-xs cursor-pointer">
        <span>+ Tambah Dokter</span>
      </button>
      <a href="{{ route('admin.dashboard') }}"
        class="inline-flex items-center gap-1.5 px-3.5 py-2.5 rounded-lg border border-[#E2E8F0] bg-white hover:bg-[#F8FAFC] text-[#475569] text-xs font-medium transition-colors">
        <span class="material-symbols-outlined text-[18px]">arrow_back</span>
        <span>Dashboard</span>
      </a>
    </div>
  </div>

  <!-- FLASH ALERTS (Livewire Reactive) -->
  @if (session('success'))
    <div class="p-4 rounded-xl bg-[#F0FDF4] border border-[#BBF7D0] text-xs text-[#166534] flex items-center gap-2.5 shadow-xs">
      <span class="material-symbols-outlined text-[18px] text-[#16A34A] shrink-0">check_circle</span>
      <div>{{ session('success') }}</div>
    </div>
  @endif

  @if (session('warning'))
    <div class="p-4 rounded-xl bg-[#FFFBEB] border border-[#FDE68A] text-xs text-[#92400E] flex items-center gap-2.5 shadow-xs">
      <span class="material-symbols-outlined text-[18px] text-[#D97706] shrink-0">warning</span>
      <div>{{ session('warning') }}</div>
    </div>
  @endif

  @if (session('error'))
    <div class="p-4 rounded-xl bg-[#FFF1F2] border border-[#FECDD3] text-xs text-[#BE123C] flex items-center gap-2.5 shadow-xs">
      <span class="material-symbols-outlined text-[18px] text-[#E11D48] shrink-0">error</span>
      <div>{{ session('error') }}</div>
    </div>
  @endif

  <!-- SECTION 1 — Grid Kartu Dokter Hari Ini (3 Columns) -->
  <section class="space-y-4">
    <div class="flex items-center justify-between">
      <h2 class="text-[22px] font-semibold text-[#0F172A]">Daftar Dokter</h2>
      <span class="text-xs text-[#475569] font-medium bg-white border border-[#E2E8F0] px-3 py-1 rounded-full shadow-xs">
        {{ $dokters->count() }} Dokter Terjadwal (Hari {{ $hariIndonesia }})
      </span>
    </div>

    @if($dokters->isNotEmpty())
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @foreach($dokters as $dokter)
          <article class="bg-white border border-[#E2E8F0] rounded-xl p-5 shadow-sm flex flex-col justify-between transition-all">
            <div>
              <div class="flex items-start justify-between gap-3 mb-3">
                <div class="w-12 h-12 rounded-full bg-[#F0FDFA] text-[#0F766E] text-[20px] font-bold flex items-center justify-center shrink-0 border border-[#0F766E]/20">
                  {{ strtoupper(substr($dokter->nama, 0, 2)) }}
                </div>
                <div class="flex items-center gap-1.5">
                  @if($dokter->status_kehadiran === 'hadir')
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-[#ECFDF5] text-[#047857]">
                      <span class="w-1.5 h-1.5 rounded-full bg-[#047857]"></span>
                      Hadir
                    </span>
                  @else
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-[#FFF1F2] text-[#BE123C]">
                      <span class="w-1.5 h-1.5 rounded-full bg-[#BE123C]"></span>
                      Tidak Hadir
                    </span>
                  @endif
                  <button type="button"
                    wire:click="bukaModalEditDokter({{ $dokter->id }})"
                    title="Ubah Profil & Jadwal Dokter"
                    aria-label="Edit {{ $dokter->nama }}"
                    class="w-7 h-7 rounded-lg border border-[#E2E8F0] bg-white hover:bg-[#F0FDFA] hover:border-[#0F766E]/40 text-[#475569] hover:text-[#0F766E] flex items-center justify-center transition-colors cursor-pointer">
                    <span class="material-symbols-outlined text-[16px]">edit</span>
                  </button>
                  <button type="button"
                    wire:click="hapusDokter({{ $dokter->id }})"
                    wire:confirm="Yakin ingin menghapus {{ $dokter->nama }} beserta seluruh jadwal praktik dan akun loginnya?"
                    title="Hapus Dokter"
                    aria-label="Hapus {{ $dokter->nama }}"
                    class="w-7 h-7 rounded-lg border border-[#E2E8F0] bg-white hover:bg-[#FFF1F2] hover:border-[#FECDD3] text-[#475569] hover:text-[#BE123C] flex items-center justify-center transition-colors cursor-pointer">
                    <span class="material-symbols-outlined text-[16px]">delete</span>
                  </button>
                </div>
              </div>

              <h3 class="text-lg font-semibold text-[#0F172A] leading-snug">{{ $dokter->nama }}</h3>
              <p class="text-xs text-[#475569] mt-0.5">{{ $dokter->spesialis }} <span class="text-[#94A3B8]">({{ $dokter->kode_dokter }})</span></p>

              <div class="mt-4 pt-3 border-t border-[#E2E8F0] grid grid-cols-2 gap-2 text-xs">
                <div>
                  <span class="text-[#475569] block">Jam Praktik:</span>
                  @forelse($dokter->jadwalPrakteks as $j)
                    <span class="text-[#0F172A] font-medium tabular-nums block">{{ $j->jam_mulai }} - {{ $j->jam_selesai }} WIB</span>
                  @empty
                    <span class="text-[#94A3B8] italic block">-</span>
                  @endforelse
                </div>
                <div>
                  <span class="text-[#475569] block">Antrean Aktif Hari Ini:</span>
                  <div class="mt-1 flex flex-wrap items-center gap-1.5">
                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-semibold tabular-nums {{ ($dokter->jumlah_antrean_hari_ini ?? 0) > 0 ? 'bg-[#F0FDFA] text-[#0F766E] border border-[#0F766E]/25' : 'bg-[#F1F5F9] text-[#64748B]' }}">
                      {{ $dokter->jumlah_antrean_hari_ini ?? 0 }} Pasien
                    </span>
                    @if($tanggal !== now('Asia/Jakarta')->toDateString())
                      <span class="text-[11px] text-[#64748B] tabular-nums">
                        (Tgl pilih: {{ $dokter->jumlah_antrean }})
                      </span>
                    @endif
                  </div>
                </div>
              </div>
            </div>

            <div class="mt-5 pt-3 border-t border-[#E2E8F0] flex items-center justify-between">
              <span class="text-xs font-medium text-[#475569]">Ubah Status:</span>
              @if($dokter->status_kehadiran === 'hadir')
                <button type="button"
                  wire:click="ubahStatusKehadiran({{ $dokter->id }}, 'tidak_hadir')"
                  class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-[#F1F5F9] hover:bg-[#FFF1F2] hover:text-[#BE123C] hover:border-[#FECDD3] text-[#0F172A] font-medium text-xs border border-[#E2E8F0] transition-colors cursor-pointer">
                  <span class="material-symbols-outlined text-[16px] text-[#BE123C]">toggle_on</span>
                  <span>Tandai Tidak Hadir</span>
                </button>
              @else
                <button type="button"
                  wire:click="ubahStatusKehadiran({{ $dokter->id }}, 'hadir')"
                  class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-[#F0FDFA] hover:bg-[#CCFBF1] text-[#0F766E] hover:text-[#115E59] hover:border-[#0F766E]/40 font-medium text-xs border border-[#0F766E]/20 transition-colors cursor-pointer">
                  <span class="material-symbols-outlined text-[16px]">check_circle</span>
                  <span>Tandai Hadir</span>
                </button>
              @endif
            </div>
          </article>
        @endforeach
      </div>
    @else
      <div class="bg-white border border-[#E2E8F0] rounded-xl p-10 text-center text-[#64748B] shadow-sm">
        <div class="w-12 h-12 mx-auto mb-3 rounded-full bg-[#F1F5F9] text-[#94A3B8] flex items-center justify-center">
          <span class="material-symbols-outlined text-[24px]">event_busy</span>
        </div>
        <p class="font-medium text-[#0F172A] text-sm">Tidak ada dokter yang berjadwal pada hari {{ $hariIndonesia }}</p>
        <p class="text-xs text-[#64748B] mt-1">Silakan pilih tanggal lain menggunakan pemilih tanggal di atas.</p>
      </div>
    @endif
  </section>

  <!-- SECTION 2B — Daftar Ringkas Semua Dokter Terdaftar -->
  <section class="bg-white border border-[#E2E8F0] rounded-xl shadow-sm overflow-hidden">
    <div class="p-5 border-b border-[#E2E8F0] flex flex-col sm:flex-row sm:items-center justify-between gap-2">
      <div>
        <h2 class="text-[20px] font-semibold text-[#0F172A]">Semua Dokter Terdaftar</h2>
        <p class="text-xs text-[#475569] mt-0.5">Kelola seluruh profil dokter, akun login, serta hari dan jam praktik mingguan</p>
      </div>
      <span class="text-xs text-[#475569] font-medium bg-[#F8FAFC] border border-[#E2E8F0] px-3 py-1 rounded-full">
        Total: {{ $semuaDokters->count() }} Dokter
      </span>
    </div>
    <div class="w-full overflow-x-auto">
      <table class="w-full text-left border-collapse">
        <thead>
          <tr class="border-b border-[#E2E8F0] bg-[#F8FAFC] text-[#475569] text-xs font-semibold">
            <th class="py-3 px-6">Kode & Nama Dokter</th>
            <th class="py-3 px-6">Spesialisasi</th>
            <th class="py-3 px-6">Email Login</th>
            <th class="py-3 px-6">Jadwal Praktik</th>
            <th class="py-3 px-6 text-right">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-[#E2E8F0] text-[13px]">
          @forelse($semuaDokters as $itemDokter)
            <tr class="hover:bg-[#F8FAFC] transition-colors">
              <td class="py-3.5 px-6">
                <div class="font-medium text-[#0F172A]">{{ $itemDokter->nama }}</div>
                <div class="text-xs text-[#64748B] font-mono">{{ $itemDokter->kode_dokter }}</div>
              </td>
              <td class="py-3.5 px-6 text-xs text-[#475569]">
                {{ $itemDokter->spesialis }}
              </td>
              <td class="py-3.5 px-6 text-xs text-[#475569]">
                {{ $itemDokter->user?->email ?? '-' }}
              </td>
              <td class="py-3.5 px-6">
                @if($itemDokter->jadwalPrakteks->isNotEmpty())
                  @php
                    $firstSlot = $itemDokter->jadwalPrakteks->first();
                  @endphp
                  <div class="flex flex-wrap gap-1 mb-1">
                    @foreach($itemDokter->jadwalPrakteks as $jadwal)
                      <span class="px-2 py-0.5 rounded-md bg-[#F0FDFA] text-[#0F766E] border border-[#0F766E]/20 text-[11px] font-medium">
                        {{ $jadwal->hari }}
                      </span>
                    @endforeach
                  </div>
                  <span class="text-[11px] text-[#64748B] tabular-nums">
                    {{ substr($firstSlot->jam_mulai, 0, 5) }} - {{ substr($firstSlot->jam_selesai, 0, 5) }} WIB
                  </span>
                @else
                  <span class="text-xs text-[#94A3B8] italic">Belum ada jadwal</span>
                @endif
              </td>
              <td class="py-3.5 px-6">
                <div class="flex items-center justify-end gap-1.5">
                  <button type="button"
                    wire:click="bukaModalEditDokter({{ $itemDokter->id }})"
                    title="Edit Dokter"
                    class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg border border-[#E2E8F0] bg-white hover:bg-[#F0FDFA] hover:border-[#0F766E]/40 text-[#475569] hover:text-[#0F766E] text-xs font-medium transition-colors cursor-pointer">
                    <span class="material-symbols-outlined text-[15px]">edit</span>
                    <span>Edit</span>
                  </button>
                  <button type="button"
                    wire:click="hapusDokter({{ $itemDokter->id }})"
                    wire:confirm="Yakin ingin menghapus {{ $itemDokter->nama }} beserta seluruh jadwal praktik dan akun loginnya?"
                    title="Hapus Dokter"
                    class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg border border-[#E2E8F0] bg-white hover:bg-[#FFF1F2] hover:border-[#FECDD3] text-[#475569] hover:text-[#BE123C] text-xs font-medium transition-colors cursor-pointer">
                    <span class="material-symbols-outlined text-[15px]">delete</span>
                    <span>Hapus</span>
                  </button>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="py-8 text-center text-xs text-[#64748B]">
                Belum ada dokter terdaftar.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </section>

  <!-- SECTION 3 — Tabel Riwayat Pemindahan (Audit Log) -->
  <section class="bg-white border border-[#E2E8F0] rounded-xl shadow-sm overflow-hidden">
    <div class="p-5 border-b border-[#E2E8F0] flex flex-col sm:flex-row sm:items-center justify-between gap-2">
      <div>
        <h2 class="text-[22px] font-semibold text-[#0F172A]">Riwayat Pemindahan</h2>
        <p class="text-xs text-[#475569] mt-0.5">Jejak audit pengalihan pasien dari dokter berhalangan hadir ke dokter pengganti</p>
      </div>
      <span class="text-xs text-[#475569] font-medium bg-[#F8FAFC] border border-[#E2E8F0] px-3 py-1 rounded-full">
        Total: {{ $riwayatPemindahan->count() }} Pemindahan
      </span>
    </div>
    <div class="w-full overflow-x-auto">
      <table class="w-full text-left border-collapse">
        <thead>
          <tr class="border-b border-[#E2E8F0] bg-[#F8FAFC] text-[#475569] text-xs font-semibold">
            <th class="py-3.5 px-6">Waktu</th>
            <th class="py-3.5 px-6">Pasien</th>
            <th class="py-3.5 px-6">Dokter Asal → Dokter Tujuan</th>
            <th class="py-3.5 px-6">Alasan</th>
            <th class="py-3.5 px-6">Petugas</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-[#E2E8F0] text-[14px]">
          @forelse($riwayatPemindahan as $log)
            <tr class="hover:bg-[#F8FAFC] transition-colors">
              <td class="py-4 px-6 text-xs text-[#475569] tabular-nums font-mono whitespace-nowrap">
                {{ $log->waktu_pindah->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB
              </td>
              <td class="py-4 px-6">
                <div class="font-medium text-[#0F172A]">{{ $log->pendaftaran->pasien->nama }}</div>
                <div class="text-xs text-[#64748B] flex items-center gap-1.5 mt-0.5">
                  <span>RM: {{ $log->pendaftaran->pasien->no_rm }}</span>
                  <span>•</span>
                  <span>Antrean #{{ $log->pendaftaran->nomor_antrean }}</span>
                </div>
              </td>
              <td class="py-4 px-6">
                <div class="flex items-center gap-2 flex-wrap text-xs">
                  <span class="font-medium text-[#BE123C]">{{ $log->dokterAsal->nama }}</span>
                  <span class="material-symbols-outlined text-[16px] text-[#475569]">arrow_forward</span>
                  <span class="font-medium text-[#0F766E]">{{ $log->dokterTujuan->nama }}</span>
                </div>
              </td>
              <td class="py-4 px-6 text-xs text-[#475569]">
                {{ $log->alasan }}
              </td>
              <td class="py-4 px-6 text-xs font-medium text-[#0F172A]">
                {{ $log->petugas->name }}
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="py-12 text-center text-[#64748B]">
                <div class="w-12 h-12 mx-auto mb-3 rounded-full bg-[#F1F5F9] text-[#94A3B8] flex items-center justify-center">
                  <span class="material-symbols-outlined text-[24px]">history</span>
                </div>
                <p class="font-medium text-[#0F172A] text-sm">Belum ada riwayat pemindahan dokter pada tanggal ini</p>
                <p class="text-xs text-[#64748B] mt-1">Data pemindahan akan otomatis tercatat ketika ada pengalihan dokter.</p>
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </section>

  <!-- SECTION 2 — Modal Pemindahan Pasien -->
  @if($showModalPemindahan)
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/45 p-4">
      <div class="bg-white border border-[#E2E8F0] rounded-2xl p-6 shadow-2xl max-w-lg w-full space-y-5">
        <div class="flex items-center justify-between pb-3 border-b border-[#E2E8F0]">
          <div class="flex items-center gap-2.5">
            <div class="w-8 h-8 rounded-lg bg-[#FFF1F2] text-[#BE123C] flex items-center justify-center">
              <span class="material-symbols-outlined text-[20px]">person_off</span>
            </div>
            <div>
              <h2 class="font-semibold text-[#0F172A] text-lg leading-tight">Konfirmasi Ketidakhadiran Dokter</h2>
              @if($dokterAsalObj)
                <p class="text-xs text-[#475569] mt-0.5">{{ $dokterAsalObj->nama }} ({{ $dokterAsalObj->spesialis }})</p>
              @endif
            </div>
          </div>
          <button type="button" wire:click="tutupModal" class="text-[#475569] hover:text-[#0F172A] p-1 rounded-lg cursor-pointer">
            <span class="material-symbols-outlined text-[20px]">close</span>
          </button>
        </div>

        <div>
          <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium bg-[#FFF1F2] text-[#BE123C]">
            <span class="material-symbols-outlined text-[16px]">warning</span>
            <span>{{ $jumlahPasienTerdampak }} Pasien Terdaftar Perlu Dialihkan</span>
          </span>
        </div>

        <div class="space-y-4">
          <label class="block">
            <span class="block text-[13px] font-medium text-[#0F172A] mb-1">Pilih Dokter Pengganti (Praktik Hari {{ $hariIndonesia }}) *</span>
            <select wire:model="dokterPenggantiId" class="w-full px-3.5 py-2.5 rounded-lg bg-white border border-[#E2E8F0] text-[#0F172A] text-[13px] focus:border-[#0F766E] focus:ring-1 focus:ring-[#0F766E] focus:outline-none">
              <option value="">-- Pilih Dokter Pengganti --</option>
              @foreach($dokterPenggantis as $pengganti)
                <option value="{{ $pengganti->id }}">
                  {{ $pengganti->nama }} ({{ $pengganti->spesialis }})
                </option>
              @endforeach
            </select>
            @error('dokterPenggantiId') <span class="text-xs text-[#BE123C] mt-1 block">{{ $message }}</span> @enderror
          </label>

          <label class="block">
            <span class="block text-[13px] font-medium text-[#0F172A] mb-1">Alasan Pemindahan *</span>
            <input type="text" wire:model="alasanPemindahan" placeholder="Alasan pemindahan" class="w-full px-3.5 py-2.5 rounded-lg bg-white border border-[#E2E8F0] text-[#0F172A] text-[13px] focus:border-[#0F766E] focus:ring-1 focus:ring-[#0F766E] focus:outline-none">
            @error('alasanPemindahan') <span class="text-xs text-[#BE123C] mt-1 block">{{ $message }}</span> @enderror
          </label>

          <div class="pt-3 border-t border-[#E2E8F0] flex flex-col sm:flex-row items-center justify-between gap-3">
            <button type="button" wire:click="batalkanSemuaPasienTerdampak"
              wire:confirm="Yakin ingin membatalkan semua ({{ $jumlahPasienTerdampak }}) antrean pasien terdaftar ini?"
              class="w-full sm:w-auto inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-lg text-[#BE123C] hover:bg-[#FFF1F2] border border-[#FECDD3] font-medium text-[13px] transition-colors cursor-pointer">
              <span class="material-symbols-outlined text-[18px]">cancel</span>
              <span>Batalkan Antrean</span>
            </button>

            <div class="w-full sm:w-auto flex items-center justify-end gap-2.5">
              <button type="button" wire:click="tutupModal" class="px-3.5 py-2.5 rounded-lg border border-[#E2E8F0] bg-white hover:bg-[#F1F5F9] text-[#0F172A] font-medium text-[13px] cursor-pointer transition-colors">
                Batal
              </button>
              <button type="button" wire:click="eksekusiPemindahan" class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-lg bg-[#0F766E] hover:bg-[#115E59] text-white font-medium text-[13px] transition-colors shadow-sm cursor-pointer">
                <span class="material-symbols-outlined text-[18px]">sync_alt</span>
                <span>Pindahkan Antrean</span>
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  @endif

  <!-- SECTION 4 — Modal Form Tambah / Edit Dokter & Jadwal Praktik -->
  @if($showModalDokter)
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/45 p-4 overflow-y-auto">
      <div class="bg-white border border-[#E2E8F0] rounded-2xl p-6 shadow-2xl max-w-xl w-full space-y-5 my-auto">
        <div class="flex items-center justify-between pb-3 border-b border-[#E2E8F0]">
          <div class="flex items-center gap-2.5">
            <div class="w-9 h-9 rounded-lg bg-[#F0FDFA] text-[#0F766E] border border-[#0F766E]/20 flex items-center justify-center">
              <span class="material-symbols-outlined text-[20px]">{{ $editingDokterId ? 'edit_square' : 'person_add' }}</span>
            </div>
            <div>
              <h2 class="font-semibold text-[#0F172A] text-lg leading-tight">
                {{ $editingDokterId ? 'Edit Dokter & Jadwal Praktik' : 'Tambah Dokter & Jadwal Praktik' }}
              </h2>
              <p class="text-xs text-[#475569] mt-0.5">
                {{ $editingDokterId ? 'Perbarui profil dokter, akun login, dan hari praktik mingguan' : 'Otomatis membuat akun login role dokter dengan password default: password' }}
              </p>
            </div>
          </div>
          <button type="button" wire:click="tutupModalDokter" class="text-[#475569] hover:text-[#0F172A] p-1 rounded-lg cursor-pointer">
            <span class="material-symbols-outlined text-[20px]">close</span>
          </button>
        </div>

        <form wire:submit.prevent="simpanDokter" class="space-y-4">
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <label class="block sm:col-span-2">
              <span class="block text-[13px] font-medium text-[#0F172A] mb-1">Nama Dokter (beserta gelar) *</span>
              <input type="text" wire:model="namaDokter" placeholder="Contoh: dr. Andi Wijaya, Sp.THT" class="w-full px-3.5 py-2.5 rounded-lg bg-white border border-[#E2E8F0] text-[#0F172A] text-[13px] focus:border-[#0F766E] focus:ring-1 focus:ring-[#0F766E] focus:outline-none">
              @error('namaDokter') <span class="text-xs text-[#BE123C] mt-1 block">{{ $message }}</span> @enderror
            </label>

            <label class="block">
              <span class="block text-[13px] font-medium text-[#0F172A] mb-1">Spesialisasi / Poli *</span>
              <input type="text" wire:model="spesialis" placeholder="Contoh: Spesialis THT" class="w-full px-3.5 py-2.5 rounded-lg bg-white border border-[#E2E8F0] text-[#0F172A] text-[13px] focus:border-[#0F766E] focus:ring-1 focus:ring-[#0F766E] focus:outline-none">
              @error('spesialis') <span class="text-xs text-[#BE123C] mt-1 block">{{ $message }}</span> @enderror
            </label>

            <label class="block">
              <span class="block text-[13px] font-medium text-[#0F172A] mb-1">Kode Dokter (Opsional)</span>
              <input type="text" wire:model="kodeDokter" placeholder="Otomatis (misal: DOK003)" class="w-full px-3.5 py-2.5 rounded-lg bg-white border border-[#E2E8F0] text-[#0F172A] text-[13px] focus:border-[#0F766E] focus:ring-1 focus:ring-[#0F766E] focus:outline-none">
              @error('kodeDokter') <span class="text-xs text-[#BE123C] mt-1 block">{{ $message }}</span> @enderror
            </label>

            <label class="block">
              <span class="block text-[13px] font-medium text-[#0F172A] mb-1">Email Login *</span>
              <input type="email" wire:model="emailDokter" placeholder="dokter@klinik.test" class="w-full px-3.5 py-2.5 rounded-lg bg-white border border-[#E2E8F0] text-[#0F172A] text-[13px] focus:border-[#0F766E] focus:ring-1 focus:ring-[#0F766E] focus:outline-none">
              @error('emailDokter') <span class="text-xs text-[#BE123C] mt-1 block">{{ $message }}</span> @enderror
            </label>

            <label class="block">
              <span class="block text-[13px] font-medium text-[#0F172A] mb-1">No. Telepon (Opsional)</span>
              <input type="text" wire:model="noTelepon" placeholder="0812xxxxxxxx" class="w-full px-3.5 py-2.5 rounded-lg bg-white border border-[#E2E8F0] text-[#0F172A] text-[13px] focus:border-[#0F766E] focus:ring-1 focus:ring-[#0F766E] focus:outline-none">
              @error('noTelepon') <span class="text-xs text-[#BE123C] mt-1 block">{{ $message }}</span> @enderror
            </label>
          </div>

          <div>
            <span class="block text-[13px] font-medium text-[#0F172A] mb-2">Hari Praktik (Senin–Sabtu) *</span>
            <div class="grid grid-cols-3 sm:grid-cols-6 gap-2">
              @foreach(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'] as $hariItem)
                <label class="flex items-center gap-2 px-3 py-2 rounded-lg border border-[#E2E8F0] bg-[#F8FAFC] hover:bg-[#F0FDFA] hover:border-[#0F766E]/40 text-xs font-medium text-[#0F172A] cursor-pointer transition-colors">
                  <input type="checkbox" wire:model="hariPraktik" value="{{ $hariItem }}" class="rounded border-[#CBD5E1] text-[#0F766E] focus:ring-[#0F766E]">
                  <span>{{ $hariItem }}</span>
                </label>
              @endforeach
            </div>
            @error('hariPraktik') <span class="text-xs text-[#BE123C] mt-1 block">{{ $message }}</span> @enderror
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <label class="block">
              <span class="block text-[13px] font-medium text-[#0F172A] mb-1">Jam Mulai *</span>
              <input type="time" wire:model="jamMulai" class="w-full px-3.5 py-2.5 rounded-lg bg-white border border-[#E2E8F0] text-[#0F172A] text-[13px] focus:border-[#0F766E] focus:ring-1 focus:ring-[#0F766E] focus:outline-none">
              @error('jamMulai') <span class="text-xs text-[#BE123C] mt-1 block">{{ $message }}</span> @enderror
            </label>

            <label class="block">
              <span class="block text-[13px] font-medium text-[#0F172A] mb-1">Jam Selesai *</span>
              <input type="time" wire:model="jamSelesai" class="w-full px-3.5 py-2.5 rounded-lg bg-white border border-[#E2E8F0] text-[#0F172A] text-[13px] focus:border-[#0F766E] focus:ring-1 focus:ring-[#0F766E] focus:outline-none">
              @error('jamSelesai') <span class="text-xs text-[#BE123C] mt-1 block">{{ $message }}</span> @enderror
            </label>
          </div>

          <div class="pt-3 border-t border-[#E2E8F0] flex items-center justify-end gap-2.5">
            <button type="button" wire:click="tutupModalDokter" class="px-4 py-2.5 rounded-lg border border-[#E2E8F0] bg-white hover:bg-[#F1F5F9] text-[#0F172A] font-medium text-[13px] cursor-pointer transition-colors">
              Batal
            </button>
            <button type="submit" class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-lg bg-[#0F766E] hover:bg-[#115E59] text-white font-medium text-[13px] transition-colors shadow-sm cursor-pointer">
              <span class="material-symbols-outlined text-[18px]">save</span>
              <span>{{ $editingDokterId ? 'Perbarui Dokter' : 'Simpan Dokter' }}</span>
            </button>
          </div>
        </form>
      </div>
    </div>
  @endif
</div>
