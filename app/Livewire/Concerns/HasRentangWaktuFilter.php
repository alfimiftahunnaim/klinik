<?php

namespace App\Livewire\Concerns;

use Carbon\Carbon;

trait HasRentangWaktuFilter
{
    public string $tanggal = '';

    public string $presetRentang = 'hari_ini';

    public string $tanggalMulai = '';

    public string $tanggalSelesai = '';

    /**
     * Inisialisasi state rentang waktu dengan zona waktu Asia/Jakarta.
     */
    protected function initRentangWaktu(string $defaultPreset = 'hari_ini'): void
    {
        $today = now('Asia/Jakarta')->toDateString();
        $this->tanggal = $today;
        $this->setPresetRentang($defaultPreset);
    }

    /**
     * Terapkan preset rentang waktu ('hari_ini', 'minggu_ini', 'bulan_ini', 'kustom').
     */
    public function setPresetRentang(string $preset): void
    {
        $now = now('Asia/Jakarta');

        if ($preset === 'minggu_ini') {
            $this->presetRentang = 'minggu_ini';
            $this->tanggalMulai = $now->copy()->startOfWeek(Carbon::MONDAY)->toDateString();
            $this->tanggalSelesai = $now->copy()->endOfWeek(Carbon::SUNDAY)->toDateString();

            return;
        }

        if ($preset === 'bulan_ini') {
            $this->presetRentang = 'bulan_ini';
            $this->tanggalMulai = $now->copy()->startOfMonth()->toDateString();
            $this->tanggalSelesai = $now->copy()->endOfMonth()->toDateString();

            return;
        }

        if ($preset === 'kustom') {
            $this->presetRentang = 'kustom';
            if ($this->tanggalMulai === '') {
                $this->tanggalMulai = $this->tanggal !== '' ? $this->tanggal : $now->toDateString();
            }
            if ($this->tanggalSelesai === '') {
                $this->tanggalSelesai = $this->tanggalMulai;
            }

            return;
        }

        $today = $now->toDateString();
        $this->presetRentang = 'hari_ini';
        $this->tanggal = $today;
        $this->tanggalMulai = $today;
        $this->tanggalSelesai = $today;
    }

    public function updatedPresetRentang(string $value): void
    {
        $this->setPresetRentang($value);
    }

    public function updatedTanggal(string $value): void
    {
        if ($value === '') {
            return;
        }

        $this->presetRentang = 'hari_ini';
        $this->tanggalMulai = $value;
        $this->tanggalSelesai = $value;
    }

    public function updatedTanggalMulai(): void
    {
        $this->presetRentang = 'kustom';
        if ($this->tanggalMulai !== '' && $this->tanggalSelesai !== '' && $this->tanggalMulai === $this->tanggalSelesai) {
            $this->tanggal = $this->tanggalMulai;
        }
    }

    public function updatedTanggalSelesai(): void
    {
        $this->presetRentang = 'kustom';
        if ($this->tanggalMulai !== '' && $this->tanggalSelesai !== '' && $this->tanggalMulai === $this->tanggalSelesai) {
            $this->tanggal = $this->tanggalMulai;
        }
    }

    /**
     * Kembalikan pasangan [tanggalMulai, tanggalSelesai] terurut aman (Y-m-d).
     *
     * @return array{0: string, 1: string}
     */
    protected function resolveRentangTanggal(): array
    {
        $fallback = $this->tanggal !== '' ? $this->tanggal : now('Asia/Jakarta')->toDateString();
        $start = $this->tanggalMulai !== '' ? $this->tanggalMulai : $fallback;
        $end = $this->tanggalSelesai !== '' ? $this->tanggalSelesai : $start;

        if ($start > $end) {
            [$start, $end] = [$end, $start];
        }

        return [$start, $end];
    }
}
