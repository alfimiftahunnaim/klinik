<?php

use App\Http\Controllers\Auth\LoginController;
use App\Livewire\Admin\Dashboard as AdminDashboard;
use App\Livewire\Admin\KehadiranDokter as AdminKehadiranDokter;
use App\Livewire\Admin\LaporanAudit as AdminLaporanAudit;
use App\Livewire\Admin\MasterObat as AdminMasterObat;
use App\Livewire\Admin\MasterPasien as AdminMasterPasien;
use App\Livewire\Admin\MasterTindakan as AdminMasterTindakan;
use App\Livewire\Admin\PendaftaranPasien as AdminPendaftaranPasien;
use App\Livewire\Dokter\Dashboard as DokterDashboard;
use App\Livewire\Dokter\FormPemeriksaan as DokterFormPemeriksaan;
use App\Livewire\Dokter\RevisiDiagnosis as DokterRevisiDiagnosis;
use App\Livewire\Dokter\RiwayatPasien as DokterRiwayatPasien;
use App\Livewire\Kasir\Dashboard as KasirDashboard;
use App\Livewire\Kasir\ProsesPembayaran as KasirProsesPembayaran;
use Illuminate\Support\Facades\Route;

// Redirect root ke login atau dashboard role
Route::get('/', function () {
    if (auth()->check()) {
        return app(LoginController::class)->redirectBasedOnRole(auth()->user());
    }

    return redirect()->route('login');
});

// Autentikasi Guest
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});

// Logout
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// 1. Modul Loket & Antrean Admin (Fase 3)
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', AdminDashboard::class)->name('dashboard');
    Route::get('/pendaftaran', AdminPendaftaranPasien::class)->name('pendaftaran');
    Route::get('/kehadiran-dokter', AdminKehadiranDokter::class)->name('kehadiran-dokter');
    Route::get('/master-pasien', AdminMasterPasien::class)->name('master-pasien');
    Route::get('/master-obat', AdminMasterObat::class)->name('master-obat');
    Route::get('/master-tindakan', AdminMasterTindakan::class)->name('master-tindakan');
    Route::get('/laporan', AdminLaporanAudit::class)->name('laporan');
});

// 2. Modul Pelayanan Medis & Resep Dokter (Fase 4)
Route::middleware(['auth', 'role:dokter'])->prefix('dokter')->name('dokter.')->group(function () {
    Route::get('/dashboard', DokterDashboard::class)->name('dashboard');
    Route::get('/periksa/{pendaftaran}', DokterFormPemeriksaan::class)->name('periksa');
    Route::get('/riwayat-pasien', DokterRiwayatPasien::class)->name('riwayat-pasien');
    Route::get('/riwayat/{pendaftaran}', DokterRevisiDiagnosis::class)->name('riwayat');
});

// 3. Modul Kasir, Billing, & Asuransi (Fase 5)
Route::middleware(['auth', 'role:kasir'])->prefix('kasir')->name('kasir.')->group(function () {
    Route::get('/dashboard', KasirDashboard::class)->name('dashboard');
    Route::get('/pembayaran/{pendaftaran}', KasirProsesPembayaran::class)->name('pembayaran');
});
