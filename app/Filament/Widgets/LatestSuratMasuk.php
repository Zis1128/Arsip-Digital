<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\SuratMasukResource;
use App\Models\SuratMasuk;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class LatestSuratMasuk extends BaseWidget
{
    protected int | string | array $columnSpan = 'full';
    
    protected static ?int $sort = 2;

    public function table(Table $table): Table
    {
        return $table
            ->heading('Surat Masuk Terbaru')
            ->query(
                SuratMasuk::query()->latest('tanggal_diterima')->limit(5)
            )
            ->columns([
                Tables\Columns\TextColumn::make('nomor_agenda')
                    ->label('No. Agenda')
                    ->weight('bold'),
                
                Tables\Columns\TextColumn::make('tanggal_diterima')
                    ->label('Tanggal')
                    ->date('d M Y'),
                
                Tables\Columns\TextColumn::make('pengirim')
                    ->label('Pengirim')
                    ->limit(30),
                
                Tables\Columns\TextColumn::make('perihal')
                    ->label('Perihal')
                    ->limit(50),
                
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'gray',
                        'disposisi' => 'warning',
                        'selesai' => 'success',
                        'arsip' => 'info',
                    }),
            ])
            ->actions([
                Tables\Actions\Action::make('view')
                    ->label('Lihat')
                    ->icon('heroicon-o-eye')
                    ->url(fn (SuratMasuk $record): string => SuratMasukResource::getUrl('view', ['record' => $record])),
            ]);
    }
}