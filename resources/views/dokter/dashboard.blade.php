@extends('layouts.app', ['title' => 'Dashboard Dokter', 'header' => 'Dashboard Dokter'])

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold text-lg">
                👨‍⚕️
            </div>
            <div>
                <h2 class="text-base font-bold text-slate-900">Selamat Datang, {{ auth()->user()->name }}</h2>
                <p class="text-xs text-slate-500">Anda masuk dengan peran Dokter (Spesialis). Modul Pemeriksaan & Resep (Fase 4) akan dikerjakan pada tahap berikutnya.</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
            <h3 class="text-xs font-bold text-slate-900 uppercase tracking-wider mb-2">Informasi Profil Praktik</h3>
            @if(auth()->user()->dokter)
                <div class="text-xs space-y-1.5 text-slate-600">
                    <p><span class="font-medium text-slate-800">Kode Dokter:</span> {{ auth()->user()->dokter->kode_dokter }}</p>
                    <p><span class="font-medium text-slate-800">Spesialisasi:</span> {{ auth()->user()->dokter->spesialis }}</p>
                    <p><span class="font-medium text-slate-800">No Telepon:</span> {{ auth()->user()->dokter->no_telepon }}</p>
                </div>
            @else
                <p class="text-xs text-slate-500">Profil dokter belum ditautkan.</p>
            @endif
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
            <h3 class="text-xs font-bold text-slate-900 uppercase tracking-wider mb-2">Jadwal Praktik Aktif</h3>
            @if(auth()->user()->dokter && auth()->user()->dokter->jadwalPrakteks->isNotEmpty())
                <ul class="text-xs space-y-1.5 text-slate-600">
                    @foreach(auth()->user()->dokter->jadwalPrakteks as $jadwal)
                        <li class="flex items-center justify-between border-b border-slate-100 pb-1">
                            <span class="font-medium text-slate-800">{{ $jadwal->hari }}</span>
                            <span class="text-emerald-700 font-mono">{{ $jadwal->jam_mulai }} - {{ $jadwal->jam_selesai }}</span>
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="text-xs text-slate-500">Belum ada jadwal praktik.</p>
            @endif
        </div>
    </div>
</div>
@endsection
