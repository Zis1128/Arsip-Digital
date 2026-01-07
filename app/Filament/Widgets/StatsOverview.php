<?php

namespace App\Filament\Widgets;

use App\Models\ArsipDokumen;
use App\Models\Disposisi;
use App\Models\SuratKeluar;
use App\Models\SuratMasuk;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Auth;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        $user = Auth::user();
        
        return [
            Stat::make('Surat Masuk (Bulan Ini)', SuratMasuk::whereMonth('tanggal_diterima', now()->month)
                ->whereYear('tanggal_diterima', now()->year)
                ->count())
                ->description('Total surat masuk bulan ini')
                ->descriptionIcon('heroicon-o-inbox-arrow-down')
                ->color('info')
                ->chart([7, 12, 15, 20, 18, 25, 30]),
            
            Stat::make('Surat Keluar (Bulan Ini)', SuratKeluar::whereMonth('tanggal_surat', now()->month)
                ->whereYear('tanggal_surat', now()->year)
                ->count())
                ->description('Total surat keluar bulan ini')
                ->descriptionIcon('heroicon-o-paper-airplane')
                ->color('success')
                ->chart([5, 8, 12, 15, 10, 18, 22]),
            
            Stat::make('Disposisi Pending', Disposisi::where('kepada_user_id', $user->id)
                ->where('status', 'pending')
                ->count())
                ->description('Menunggu tindakan Anda')
                ->descriptionIcon('heroicon-o-arrow-right-circle')
                ->color('warning'),
            
            Stat::make('Total Arsip Dokumen', ArsipDokumen::count())
                ->description('Dokumen terarsip')
                ->descriptionIcon('heroicon-o-archive-box')
                ->color('primary')
                ->chart([100, 120, 135, 150, 165, 180, 200]),
        ];
    }
}