<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login — Klinik Sehat Bersama</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F8FAFC] text-[#0F172A] antialiased selection:bg-[#0F766E]/10 selection:text-[#0F766E] min-h-screen">
    <main class="min-h-screen w-full flex flex-col lg:flex-row">
        <!-- LEFT SIDE (55%): Subtle soft-teal abstract medical geometric pattern & branding -->
        <section class="relative lg:w-[55%] w-full bg-[#F0FDFA] flex flex-col justify-between p-8 sm:p-12 lg:p-16 border-b lg:border-b-0 lg:border-r border-[#E2E8F0] overflow-hidden">
            <div class="absolute inset-0 pointer-events-none opacity-80" aria-hidden="true">
                <svg class="w-full h-full" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <pattern id="medical-grid" width="36" height="36" patternUnits="userSpaceOnUse">
                            <circle cx="2" cy="2" r="1.25" fill="#0F766E" fill-opacity="0.12"></circle>
                        </pattern>
                        <linearGradient id="soft-teal-grad" x1="0%" y1="0%" x2="100%" y2="100%">
                            <stop offset="0%" stop-color="#0F766E" stop-opacity="0.08"></stop>
                            <stop offset="100%" stop-color="#14B8A6" stop-opacity="0.02"></stop>
                        </linearGradient>
                        <linearGradient id="cross-accent" x1="0%" y1="0%" x2="100%" y2="100%">
                            <stop offset="0%" stop-color="#0F766E" stop-opacity="0.18"></stop>
                            <stop offset="100%" stop-color="#0F766E" stop-opacity="0.04"></stop>
                        </linearGradient>
                    </defs>
                    <rect width="100%" height="100%" fill="url(#medical-grid)"></rect>
                    <g transform="translate(180, 80)">
                        <circle cx="240" cy="240" r="220" fill="none" stroke="#0F766E" stroke-opacity="0.06" stroke-width="1.5" stroke-dasharray="6 6"></circle>
                        <circle cx="240" cy="240" r="160" fill="url(#soft-teal-grad)" stroke="#0F766E" stroke-opacity="0.08" stroke-width="1"></circle>
                        <circle cx="240" cy="240" r="100" fill="none" stroke="#0F766E" stroke-opacity="0.1" stroke-width="1"></circle>
                        <path d="M 226 195 H 254 V 226 H 285 V 254 H 254 V 285 H 226 V 254 H 195 V 226 H 226 Z" fill="url(#cross-accent)" stroke="#0F766E" stroke-opacity="0.25" stroke-width="1.5" stroke-linejoin="round"></path>
                        <circle cx="240" cy="240" r="3" fill="#0F766E" fill-opacity="0.6"></circle>
                    </g>
                    <g transform="translate(-40, 480)">
                        <circle cx="120" cy="120" r="140" fill="none" stroke="#0F766E" stroke-opacity="0.06" stroke-width="1"></circle>
                        <path d="M 112 90 H 128 V 112 H 150 V 128 H 128 V 150 H 112 V 128 H 90 V 112 H 112 Z" fill="#0F766E" fill-opacity="0.04" stroke="#0F766E" stroke-opacity="0.15" stroke-width="1"></path>
                    </g>
                    <circle cx="85%" cy="85%" r="180" fill="#CCFBF1" fill-opacity="0.45"></circle>
                </svg>
            </div>

            <div class="relative z-10">
                <div class="inline-flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-[#0F766E] flex items-center justify-center text-white shadow-sm">
                        <span class="material-symbols-outlined text-[24px]">local_hospital</span>
                    </div>
                    <div>
                        <span class="font-semibold text-[#0F172A] text-lg tracking-tight block">Klinik Sehat Bersama</span>
                        <span class="text-xs text-[#475569] block">Portal Layanan Klinis</span>
                    </div>
                </div>
            </div>

            <div class="relative z-10 my-auto py-12 max-w-xl">
                <h1 class="text-4xl font-bold text-[#0F172A] tracking-tight">
                    Klinik Sehat Bersama
                </h1>
                <p class="mt-4 text-base text-[#475569] leading-relaxed">
                    Sistem Informasi Manajemen Pelayanan Klinik terpadu untuk administrasi pendaftaran pasien, rekam medis dokter, dan transaksi kasir.
                </p>
            </div>

            <div class="relative z-10 text-xs text-[#64748B]">
                &copy; {{ date('Y') }} Klinik Sehat Bersama. Seluruh hak cipta dilindungi.
            </div>
        </section>

        <!-- RIGHT SIDE (45%): Centered crisp white login card -->
        <section class="lg:w-[45%] w-full bg-[#F8FAFC] flex flex-col justify-center items-center p-6 sm:p-10 lg:p-12">
            <div class="w-full max-w-[420px]">
                <div class="bg-white border border-[#E2E8F0] rounded-2xl p-7 sm:p-9 shadow-sm">
                    <div class="mb-7">
                        <h2 class="text-[22px] font-semibold text-[#0F172A]">Masuk</h2>
                        <p class="text-xs text-[#475569] mt-1">Silakan masukkan email dan kata sandi akun Anda</p>
                    </div>

                    @if (session('status'))
                        <div class="mb-5 p-3 rounded-lg bg-[#F0FDF4] border border-[#BBF7D0] text-xs text-[#166534] flex items-center gap-2">
                            <span class="material-symbols-outlined text-[18px] text-[#16A34A] shrink-0">check_circle</span>
                            <span>{{ session('status') }}</span>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}" class="space-y-4">
                        @csrf
                        <label class="block">
                            <span class="block text-[13px] font-medium text-[#0F172A] mb-1.5">Email Address</span>
                            <input id="emailInput" name="email" type="email" value="{{ old('email') }}" required autofocus placeholder="nama@klinik.test" class="w-full px-3.5 py-2.5 rounded-lg bg-white border @error('email') border-red-500 ring-1 ring-red-500 @else border-[#E2E8F0] focus:border-[#0F766E] focus:ring-1 focus:ring-[#0F766E] @enderror text-[#0F172A] placeholder:text-[#475569] text-[15px] focus:outline-none transition-colors">
                            @error('email')
                                <p class="mt-1.5 text-xs text-red-600 flex items-center gap-1">
                                    <span class="material-symbols-outlined text-[14px]">error</span>
                                    <span>{{ $message }}</span>
                                </p>
                            @enderror
                        </label>

                        <label class="block">
                            <div class="flex items-center justify-between mb-1.5">
                                <span class="text-[13px] font-medium text-[#0F172A]">Password</span>
                            </div>
                            <div class="relative flex items-center">
                                <input id="passwordInput" name="password" type="password" required placeholder="••••••••" class="w-full px-3.5 py-2.5 pr-11 rounded-lg bg-white border @error('password') border-red-500 ring-1 ring-red-500 @else border-[#E2E8F0] focus:border-[#0F766E] focus:ring-1 focus:ring-[#0F766E] @enderror text-[#0F172A] placeholder:text-[#475569] text-[15px] focus:outline-none transition-colors tracking-wide">
                                <button type="button" onclick="togglePasswordVisibility()" aria-label="Tampilkan atau sembunyikan kata sandi" class="absolute right-3 p-1 rounded-lg text-[#475569] hover:text-[#0F172A] hover:bg-[#F1F5F9] transition-colors cursor-pointer">
                                    <span id="passwordEyeIcon" class="material-symbols-outlined text-[19px]">visibility</span>
                                </button>
                            </div>
                            @error('password')
                                <p class="mt-1.5 text-xs text-red-600 flex items-center gap-1">
                                    <span class="material-symbols-outlined text-[14px]">error</span>
                                    <span>{{ $message }}</span>
                                </p>
                            @enderror
                        </label>

                        <div class="pt-1 flex items-center justify-between">
                            <label class="inline-flex items-center gap-2 cursor-pointer select-none">
                                <input type="checkbox" name="remember" class="w-4 h-4 rounded text-[#0F766E] focus:ring-[#0F766E] border-[#E2E8F0] bg-white">
                                <span class="text-[13px] text-[#475569]">Ingat saya di perangkat ini</span>
                            </label>
                            <span id="activeRoleBadge" class="hidden items-center px-2 py-0.5 rounded-full text-xs font-medium bg-[#ECFDF5] text-[#047857]">Siap</span>
                        </div>

                        <div class="pt-2">
                            <button type="submit" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg bg-[#0F766E] hover:bg-[#115E59] text-white font-semibold text-sm transition-colors shadow-sm cursor-pointer">
                                <span>Masuk ke Sistem</span>
                                <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                            </button>
                        </div>
                    </form>

                    <div class="relative my-7">
                        <div class="absolute inset-0 flex items-center" aria-hidden="true">
                            <div class="w-full border-t border-[#E2E8F0]"></div>
                        </div>
                        <div class="relative flex justify-center">
                            <span class="bg-white px-3 text-xs font-medium text-[#475569]">Akses Cepat Demo</span>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center justify-center gap-2">
                        <button type="button" onclick="fillCredentials('admin@klinik.test', 'password', 'Admin Loket')" class="demo-chip inline-flex items-center px-3 py-1.5 rounded-full bg-[#F8FAFC] hover:bg-[#F0FDFA] border border-[#E2E8F0] hover:border-[#0F766E]/40 text-[#0F172A] font-medium text-xs transition-colors cursor-pointer">Admin Loket</button>
                        <button type="button" onclick="fillCredentials('dokter1@klinik.test', 'password', 'dr. Budi')" class="demo-chip inline-flex items-center px-3 py-1.5 rounded-full bg-[#F8FAFC] hover:bg-[#F0FDFA] border border-[#E2E8F0] hover:border-[#0F766E]/40 text-[#0F172A] font-medium text-xs transition-colors cursor-pointer">dr. Budi</button>
                        <button type="button" onclick="fillCredentials('dokter2@klinik.test', 'password', 'dr. Siti')" class="demo-chip inline-flex items-center px-3 py-1.5 rounded-full bg-[#F8FAFC] hover:bg-[#F0FDFA] border border-[#E2E8F0] hover:border-[#0F766E]/40 text-[#0F172A] font-medium text-xs transition-colors cursor-pointer">dr. Siti</button>
                        <button type="button" onclick="fillCredentials('kasir@klinik.test', 'password', 'Kasir')" class="demo-chip inline-flex items-center px-3 py-1.5 rounded-full bg-[#F8FAFC] hover:bg-[#F0FDFA] border border-[#E2E8F0] hover:border-[#0F766E]/40 text-[#0F172A] font-medium text-xs transition-colors cursor-pointer">Kasir</button>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <script>
        function togglePasswordVisibility() {
            const passwordInput = document.getElementById('passwordInput');
            const eyeIcon = document.getElementById('passwordEyeIcon');
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.textContent = 'visibility_off';
            } else {
                passwordInput.type = 'password';
                eyeIcon.textContent = 'visibility';
            }
        }

        function fillCredentials(email, password, roleName) {
            const emailInput = document.getElementById('emailInput');
            const passwordInput = document.getElementById('passwordInput');
            const roleBadge = document.getElementById('activeRoleBadge');

            emailInput.value = email;
            passwordInput.value = password;

            if (roleBadge) {
                roleBadge.textContent = roleName;
                roleBadge.classList.remove('hidden');
                roleBadge.classList.add('inline-flex');
            }
        }
    </script>
</body>
</html>
