@extends('layouts.app', ['title' => 'Dashboard Kasir', 'header' => 'Dashboard Kasir & Tagihan'])

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center font-bold text-lg">
                💳
            </div>
            <div>
                <h2 class="text-base font-bold text-slate-900">Selamat Datang, {{ auth()->user()->name }}</h2>
                <p class="text-xs text-slate-500">Anda masuk dengan peran Kasir. Modul Pembayaran, Komponen Biaya & Klaim Asuransi (Fase 5) akan dikerjakan pada tahap berikutnya.</p>
            </div>
        </div>
    </div>
</div>
@endsection
