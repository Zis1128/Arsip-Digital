<?php

namespace App\Filament\Widgets;

use App\Models\SuratKeluar;
use App\Models\SuratMasuk;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;

class SuratPerBulanChart extends ChartWidget
{
    protected static ?string $heading = 'Grafik Surat Masuk & Keluar';
    
    protected static ?int $sort = 3;

    protected function getData(): array
    {
        $months = collect(range(1, 12))->map(function ($month) {
            return Carbon::create(now()->year, $month, 1)->format('M');
        });

        $suratMasuk = collect(range(1, 12))->map(function ($month) {
            return SuratMasuk::whereYear('tanggal_diterima', now()->year)
                ->whereMonth('tanggal_diterima', $month)
                ->count();
        });

        $suratKeluar = collect(range(1, 12))->map(function ($month) {
            return SuratKeluar::whereYear('tanggal_surat', now()->year)
                ->whereMonth('tanggal_surat', $month)
                ->count();
        });

        return [
            'datasets' => [
                [
                    'label' => 'Surat Masuk',
                    'data' => $suratMasuk->toArray(),
                    'backgroundColor' => 'rgba(59, 130, 246, 0.5)',
                    'borderColor' => 'rgb(59, 130, 246)',
                ],
                [
                    'label' => 'Surat Keluar',
                    'data' => $suratKeluar->toArray(),
                    'backgroundColor' => 'rgba(34, 197, 94, 0.5)',
                    'borderColor' => 'rgb(34, 197, 94)',
                ],
            ],
            'labels' => $months->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}