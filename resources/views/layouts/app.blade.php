<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Dashboard' }} — Klinik Sehat Bersama</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Inisialisasi state sidebar sinkron sebelum render DOM via atribut data-sidebar pada <html> -->
    <script>
        (function () {
            function syncSidebarState() {
                try {
                    var saved = localStorage.getItem('clinic_sidebar_open');
                    document.documentElement.dataset.sidebar = (saved === 'false' ? 'closed' : 'open');
                } catch (e) {
                    document.documentElement.dataset.sidebar = 'open';
                }
            }
            syncSidebarState();
            document.addEventListener('livewire:navigated', syncSidebarState);
        })();

        window.toggleClinicSidebar = function () {
            var current = document.documentElement.dataset.sidebar === 'open' ? 'open' : 'closed';
            var next = current === 'open' ? 'closed' : 'open';
            document.documentElement.dataset.sidebar = next;
            try {
                localStorage.setItem('clinic_sidebar_open', next === 'open' ? 'true' : 'false');
            } catch (e) {}
        };

        window.closeClinicSidebar = function () {
            document.documentElement.dataset.sidebar = 'closed';
            try {
                localStorage.setItem('clinic_sidebar_open', 'false');
            } catch (e) {}
        };
    </script>
    <style>
        [x-cloak] { display: none !important; }

        /* Transisi halus elemen sidebar */
        #appSidebar {
            transition: width 0.25s ease, transform 0.25s ease, margin 0.25s ease, opacity 0.2s ease;
        }

        /* STATE: OPEN */
        html[data-sidebar="open"] #appSidebar {
            transform: translateX(0) !important;
            width: 16rem !important;
            min-width: 16rem !important;
            display: flex !important;
            opacity: 1 !important;
            pointer-events: auto !important;
            margin-left: 0 !important;
        }

        /* STATE: CLOSED */
        html[data-sidebar="closed"] #appSidebar {
            transform: translateX(-100%) !important;
            width: 0 !important;
            min-width: 0 !important;
            max-width: 0 !important;
            margin-left: 0 !important;
            overflow: hidden !important;
            pointer-events: none !important;
            opacity: 0 !important;
            border-right-width: 0 !important;
        }

        /* Backdrop di layar kecil/mobile saat sidebar terbuka */
        #sidebarBackdrop {
            transition: opacity 0.2s ease;
        }
        html[data-sidebar="closed"] #sidebarBackdrop {
            display: none !important;
            opacity: 0 !important;
            pointer-events: none !important;
        }
        html[data-sidebar="open"] #sidebarBackdrop {
            display: block !important;
            opacity: 1 !important;
        }
        @media (min-width: 1024px) {
            html[data-sidebar="open"] #sidebarBackdrop {
                display: none !important;
            }
        }
    </style>
</head>
<body class="bg-[#F8FAFC] text-[#0F172A] antialiased selection:bg-[#0F766E]/10 selection:text-[#0F766E] min-h-screen">
    <div class="min-h-screen flex flex-row bg-[#F8FAFC] text-[#0F172A] relative">
        <!-- Mobile / Split Screen Sidebar Backdrop -->
        <div
            id="sidebarBackdrop"
            onclick="window.closeClinicSidebar()"
            class="fixed inset-0 bg-slate-900/40 z-30"
            style="display: none;"
        ></div>

        <!-- LEFT SIDEBAR -->
        <aside
            id="appSidebar"
            class="fixed inset-y-0 left-0 z-40 w-64 bg-white border-r border-[#E2E8F0] shrink-0 flex flex-col justify-between overflow-x-hidden md:static md:sticky md:top-0 md:h-screen"
        >
            <div class="flex-1 overflow-y-auto">
                <!-- Sidebar Header / Brand (Tanpa tombol ganda) -->
                <div class="h-16 px-6 flex items-center gap-3 border-b border-[#E2E8F0] shrink-0">
                    <div class="w-8 h-8 rounded-lg bg-[#0F766E] flex items-center justify-center text-white shadow-xs shrink-0">
                        <span class="material-symbols-outlined text-[20px]">local_hospital</span>
                    </div>
                    <div class="min-w-0">
                        <span class="font-semibold text-[#0F172A] text-sm tracking-tight block leading-tight truncate">Klinik Sehat Bersama</span>
                        <span class="text-xs text-[#475569] block leading-tight truncate">Sistem Informasi</span>
                    </div>
                </div>

                <!-- Navigation Links (Tanpa event penutup otomatis saat pindah menu) -->
                <nav class="p-4 space-y-1">
                    @if(auth()->user()?->role === 'admin')
                        <div class="px-3 py-1.5 text-[11px] font-semibold text-[#94A3B8] uppercase tracking-wider">
                            Menu Loket & Admin
                        </div>

                        <a href="{{ route('admin.dashboard') }}"
                           class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-[#F0FDFA] text-[#0F766E] font-semibold' : 'text-[#475569] hover:text-[#0F172A] hover:bg-[#F1F5F9]' }} text-[13px] font-medium transition-colors">
                            <span class="material-symbols-outlined text-[20px]">dashboard</span>
                            <span>Dashboard &amp; Antrean</span>
                            @if(request()->routeIs('admin.dashboard'))
                                <span class="ml-auto w-1.5 h-1.5 rounded-full bg-[#0F766E]"></span>
                            @endif
                        </a>

                        <a href="{{ route('admin.pendaftaran') }}"
                           class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.pendaftaran*') ? 'bg-[#F0FDFA] text-[#0F766E] font-semibold' : 'text-[#475569] hover:text-[#0F172A] hover:bg-[#F1F5F9]' }} text-[13px] font-medium transition-colors">
                            <span class="material-symbols-outlined text-[20px]">how_to_reg</span>
                            <span>Pendaftaran Pasien</span>
                            @if(request()->routeIs('admin.pendaftaran*'))
                                <span class="ml-auto w-1.5 h-1.5 rounded-full bg-[#0F766E]"></span>
                            @endif
                        </a>

                        <a href="{{ route('admin.kehadiran-dokter') }}"
                           class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.kehadiran-dokter*') ? 'bg-[#F0FDFA] text-[#0F766E] font-semibold' : 'text-[#475569] hover:text-[#0F172A] hover:bg-[#F1F5F9]' }} text-[13px] font-medium transition-colors">
                            <span class="material-symbols-outlined text-[20px]">stethoscope</span>
                            <span>Dokter &amp; Kehadiran</span>
                            @if(request()->routeIs('admin.kehadiran-dokter*'))
                                <span class="ml-auto w-1.5 h-1.5 rounded-full bg-[#0F766E]"></span>
                            @endif
                        </a>

                        <div class="px-3 pt-4 pb-1.5 text-[11px] font-semibold text-[#94A3B8] uppercase tracking-wider">
                            Master Data &amp; Laporan
                        </div>

                        <a href="{{ route('admin.master-pasien') }}"
                           class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.master-pasien*') ? 'bg-[#F0FDFA] text-[#0F766E] font-semibold' : 'text-[#475569] hover:text-[#0F172A] hover:bg-[#F1F5F9]' }} text-[13px] font-medium transition-colors">
                            <span class="material-symbols-outlined text-[20px]">badge</span>
                            <span>Master Pasien &amp; Asuransi</span>
                            @if(request()->routeIs('admin.master-pasien*'))
                                <span class="ml-auto w-1.5 h-1.5 rounded-full bg-[#0F766E]"></span>
                            @endif
                        </a>

                        <a href="{{ route('admin.master-obat') }}"
                           class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.master-obat*') ? 'bg-[#F0FDFA] text-[#0F766E] font-semibold' : 'text-[#475569] hover:text-[#0F172A] hover:bg-[#F1F5F9]' }} text-[13px] font-medium transition-colors">
                            <span class="material-symbols-outlined text-[20px]">medication</span>
                            <span>Master Obat &amp; Stok</span>
                            @if(request()->routeIs('admin.master-obat*'))
                                <span class="ml-auto w-1.5 h-1.5 rounded-full bg-[#0F766E]"></span>
                            @endif
                        </a>

                        <a href="{{ route('admin.master-tindakan') }}"
                           class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.master-tindakan*') ? 'bg-[#F0FDFA] text-[#0F766E] font-semibold' : 'text-[#475569] hover:text-[#0F172A] hover:bg-[#F1F5F9]' }} text-[13px] font-medium transition-colors">
                            <span class="material-symbols-outlined text-[20px]">medical_services</span>
                            <span>Master Tindakan &amp; Tarif</span>
                            @if(request()->routeIs('admin.master-tindakan*'))
                                <span class="ml-auto w-1.5 h-1.5 rounded-full bg-[#0F766E]"></span>
                            @endif
                        </a>

                        <a href="{{ route('admin.laporan') }}"
                           class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.laporan*') ? 'bg-[#F0FDFA] text-[#0F766E] font-semibold' : 'text-[#475569] hover:text-[#0F172A] hover:bg-[#F1F5F9]' }} text-[13px] font-medium transition-colors">
                            <span class="material-symbols-outlined text-[20px]">analytics</span>
                            <span>Laporan &amp; Audit Log</span>
                            @if(request()->routeIs('admin.laporan*'))
                                <span class="ml-auto w-1.5 h-1.5 rounded-full bg-[#0F766E]"></span>
                            @endif
                        </a>
                    @elseif(auth()->user()?->role === 'dokter')
                        <div class="px-3 py-1.5 text-[11px] font-semibold text-[#94A3B8] uppercase tracking-wider">
                            Menu Dokter
                        </div>

                        <a href="{{ route('dokter.dashboard') }}"
                           class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('dokter.dashboard', 'dokter.periksa*') ? 'bg-[#F0FDFA] text-[#0F766E] font-semibold' : 'text-[#475569] hover:text-[#0F172A] hover:bg-[#F1F5F9]' }} text-[13px] font-medium transition-colors">
                            <span class="material-symbols-outlined text-[20px]">clinical_notes</span>
                            <span>Antrean &amp; Pemeriksaan</span>
                            @if(request()->routeIs('dokter.dashboard', 'dokter.periksa*'))
                                <span class="ml-auto w-1.5 h-1.5 rounded-full bg-[#0F766E]"></span>
                            @endif
                        </a>

                        <a href="{{ route('dokter.riwayat-pasien') }}"
                           class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('dokter.riwayat-pasien*', 'dokter.riwayat') ? 'bg-[#F0FDFA] text-[#0F766E] font-semibold' : 'text-[#475569] hover:text-[#0F172A] hover:bg-[#F1F5F9]' }} text-[13px] font-medium transition-colors">
                            <span class="material-symbols-outlined text-[20px]">folder_shared</span>
                            <span>Riwayat Pemeriksaan</span>
                            @if(request()->routeIs('dokter.riwayat-pasien*', 'dokter.riwayat'))
                                <span class="ml-auto w-1.5 h-1.5 rounded-full bg-[#0F766E]"></span>
                            @endif
                        </a>
                    @elseif(auth()->user()?->role === 'kasir')
                        <div class="px-3 py-1.5 text-[11px] font-semibold text-[#94A3B8] uppercase tracking-wider">
                            Menu Kasir
                        </div>

                        <a href="{{ route('kasir.dashboard') }}"
                           class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('kasir.*') ? 'bg-[#F0FDFA] text-[#0F766E] font-semibold' : 'text-[#475569] hover:text-[#0F172A] hover:bg-[#F1F5F9]' }} text-[13px] font-medium transition-colors">
                            <span class="material-symbols-outlined text-[20px]">point_of_sale</span>
                            <span>Dashboard Kasir</span>
                            @if(request()->routeIs('kasir.*'))
                                <span class="ml-auto w-1.5 h-1.5 rounded-full bg-[#0F766E]"></span>
                            @endif
                        </a>
                    @endif
                </nav>
            </div>

            <!-- User Profile & System Status (Pinned to bottom) -->
            <div class="p-4 border-t border-[#E2E8F0] space-y-3 shrink-0">
                <div class="px-3 py-2 rounded-lg bg-[#F8FAFC] border border-[#E2E8F0] flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-[#047857]"></span>
                        <span class="text-xs text-[#475569]">Sistem Aktif</span>
                    </div>
                    <span class="tabular-nums text-xs font-medium text-[#475569]">Online</span>
                </div>

                <div class="flex items-center justify-between gap-2 pt-1">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <div class="w-8 h-8 rounded-full bg-[#0F766E] text-white flex items-center justify-center text-xs font-semibold shrink-0">
                            {{ strtoupper(substr(auth()->user()?->name ?? 'U', 0, 2)) }}
                        </div>
                        <div class="min-w-0">
                            <span class="text-xs font-medium text-[#0F172A] block truncate">{{ auth()->user()?->name ?? 'Pengguna' }}</span>
                            <span class="text-xs text-[#475569] capitalize block truncate">{{ auth()->user()?->role ?? '' }}</span>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}" onsubmit="return confirm('Apakah Anda yakin ingin keluar dari sistem?');">
                        @csrf
                        <button type="submit" title="Keluar dari Sistem" aria-label="Logout" class="w-9 h-9 rounded-lg border border-[#E2E8F0] bg-white hover:bg-[#FFF1F2] hover:border-[#BE123C]/30 hover:text-[#BE123C] text-[#475569] flex items-center justify-center transition-colors shrink-0 cursor-pointer">
                            <span class="material-symbols-outlined text-[19px]">logout</span>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- MAIN APP SHELL -->
        <div class="flex-1 flex flex-col min-w-0">
            <!-- Top Header Bar: SATU-SATUNYA Tombol Toggle -->
            <header class="h-16 bg-white border-b border-[#E2E8F0] px-4 sm:px-8 flex items-center justify-between shrink-0">
                <div class="flex items-center gap-3 text-xs text-[#475569] font-medium min-w-0">
                    <button
                        type="button"
                        onclick="window.toggleClinicSidebar()"
                        aria-label="Toggle menu"
                        title="Buka/Tutup Sidebar"
                        class="w-9 h-9 rounded-lg border border-[#E2E8F0] bg-white hover:bg-[#F1F5F9] text-[#0F172A] flex items-center justify-center cursor-pointer transition-colors shrink-0"
                    >
                        <span class="material-symbols-outlined text-[20px]">menu</span>
                    </button>
                    <div class="flex items-center gap-2 truncate">
                        <span class="text-[#0F172A] font-semibold hidden sm:inline">Klinik Sehat Bersama</span>
                        <span class="hidden sm:inline text-[#94A3B8]">/</span>
                        <span class="text-[#0F766E] font-medium truncate">{{ $header ?? ($title ?? 'Dashboard') }}</span>
                    </div>
                </div>
                <div class="flex items-center gap-2 px-3 py-1.5 rounded-lg bg-[#F8FAFC] border border-[#E2E8F0] text-xs font-medium text-[#475569] shrink-0">
                    <span class="material-symbols-outlined text-[#0F766E] text-[17px]">calendar_today</span>
                    <span class="tabular-nums hidden sm:inline">{{ now('Asia/Jakarta')->translatedFormat('l, d M Y') }}</span>
                    <span class="tabular-nums sm:hidden">{{ now('Asia/Jakarta')->translatedFormat('d/m/Y') }}</span>
                </div>
            </header>

            <!-- DASHBOARD CONTENT -->
            <main class="flex-1 p-6 sm:p-8 pb-24 space-y-6 max-w-7xl w-full mx-auto">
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

                {{ $slot ?? '' }}
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
