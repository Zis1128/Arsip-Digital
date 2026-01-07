<?php

namespace App\Filament\Resources\SuratKeluarResource\Pages;

use App\Filament\Resources\SuratKeluarResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Illuminate\Support\Facades\Auth;

class ViewSuratKeluar extends ViewRecord
{
    protected static string $resource = SuratKeluarResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('download_surat')
                ->label('Download Surat')
                ->icon('heroicon-o-arrow-down-tray')
                ->color('info')
                ->visible(fn () => $this->record->hasMedia('dokumen_surat'))
                ->action(function () {
                    $media = $this->record->getFirstMedia('dokumen_surat');
                    if ($media) {
                        return response()->download($media->getPath(), $media->file_name);
                    }
                }),

            Actions\EditAction::make()
                ->visible(fn () => Auth::user()->isAdmin() || Auth::user()->isKepalaTU()),
            
            Actions\DeleteAction::make()
                ->visible(fn () => Auth::user()->isAdmin()),
        ];
    }

    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make('Informasi Surat Keluar')
                    ->schema([
                        Infolists\Components\Grid::make(3)
                            ->schema([
                                Infolists\Components\TextEntry::make('nomor_agenda')
                                    ->label('Nomor Agenda')
                                    ->badge()
                                    ->color('primary')
                                    ->copyable()
                                    ->icon('heroicon-o-document-text')
                                    ->size('lg')
                                    ->weight('bold'),

                                Infolists\Components\TextEntry::make('nomor_surat')
                                    ->label('Nomor Surat')
                                    ->copyable()
                                    ->icon('heroicon-o-hashtag')
                                    ->weight('bold'),

                                Infolists\Components\TextEntry::make('status')
                                    ->badge()
                                    ->color(fn (string $state): string => match ($state) {
                                        'draft' => 'gray',
                                        'menunggu_ttd' => 'warning',
                                        'terkirim' => 'success',
                                        'arsip' => 'info',
                                    })
                                    ->formatStateUsing(fn (string $state) => str_replace('_', ' ', strtoupper($state))),
                            ]),

                        Infolists\Components\Grid::make(2)
                            ->schema([
                                Infolists\Components\TextEntry::make('tanggal_surat')
                                    ->label('Tanggal Surat')
                                    ->date('d M Y')
                                    ->icon('heroicon-o-calendar'),

                                Infolists\Components\TextEntry::make('tanggal_kirim')
                                    ->label('Tanggal Kirim')
                                    ->formatStateUsing(function ($state) {
                                        return $state ? $state->format('d M Y') : 'Belum dikirim';
                                    })
                                    ->placeholder('Belum dikirim')
                                    ->icon('heroicon-o-paper-airplane'),
                            ]),

                        Infolists\Components\TextEntry::make('tujuan')
                            ->label('Tujuan')
                            ->icon('heroicon-o-building-office')
                            ->weight('bold'),

                        Infolists\Components\TextEntry::make('perihal')
                            ->label('Perihal')
                            ->icon('heroicon-o-document-text')
                            ->columnSpanFull()
                            ->weight('bold')
                            ->size('lg'),

                        Infolists\Components\TextEntry::make('isi_ringkas')
                            ->label('Isi Ringkas')
                            ->markdown()
                            ->columnSpanFull()
                            ->placeholder('Tidak ada isi ringkas')
                            ->default('Tidak ada isi ringkas'),

                        Infolists\Components\Grid::make(3)
                            ->schema([
                                Infolists\Components\TextEntry::make('kategori.nama')
                                    ->label('Kategori')
                                    ->badge()
                                    ->color(fn ($record) => $record->kategori->color ?? 'gray'),

                                Infolists\Components\TextEntry::make('tingkat_kepentingan')
                                    ->label('Tingkat Kepentingan')
                                    ->badge()
                                    ->color(fn (string $state): string => match ($state) {
                                        'biasa' => 'gray',
                                        'penting' => 'warning',
                                        'segera' => 'danger',
                                        'rahasia' => 'info',
                                    })
                                    ->formatStateUsing(fn (string $state) => strtoupper($state)),

                                Infolists\Components\TextEntry::make('penandatangan.name')
                                    ->label('Penandatangan')
                                    ->icon('heroicon-o-user')
                                    ->placeholder('Belum ditentukan')
                                    ->default('Belum ditentukan'),
                            ]),

                        Infolists\Components\TextEntry::make('keterangan')
                            ->label('Keterangan')
                            ->columnSpanFull()
                            ->placeholder('Tidak ada keterangan')
                            ->default('Tidak ada keterangan')
                            ->markdown(),
                    ]),

                Infolists\Components\Section::make('Dokumen & Lampiran')
                    ->schema([
                        Infolists\Components\TextEntry::make('dokumen_surat')
                            ->label('Dokumen Surat')
                            ->formatStateUsing(function ($record) {
                                if ($record->hasMedia('dokumen_surat')) {
                                    $media = $record->getFirstMedia('dokumen_surat');
                                    $size = number_format($media->size / 1024, 2);
                                    return "{$media->file_name} ({$size} KB)";
                                }
                                return 'Tidak ada dokumen';
                            })
                            ->icon('heroicon-o-document')
                            ->url(function ($record) {
                                if ($record->hasMedia('dokumen_surat')) {
                                    return $record->getFirstMediaUrl('dokumen_surat');
                                }
                                return null;
                            }, true)
                            ->color(fn ($record) => $record->hasMedia('dokumen_surat') ? 'success' : 'gray'),

                        Infolists\Components\TextEntry::make('lampiran')
                            ->label('Lampiran Tambahan')
                            ->listWithLineBreaks()
                            ->formatStateUsing(function ($record) {
                                if ($record->hasMedia('lampiran')) {
                                    return $record->getMedia('lampiran')->map(function ($media) {
                                        $size = number_format($media->size / 1024, 2);
                                        return "{$media->file_name} ({$size} KB)";
                                    })->toArray();
                                }
                                return ['Tidak ada lampiran'];
                            })
                            ->icon('heroicon-o-paper-clip')
                            ->columnSpanFull(),
                    ])
                    ->collapsible(),

                Infolists\Components\Section::make('Informasi Tambahan')
                    ->schema([
                        Infolists\Components\Grid::make(2)
                            ->schema([
                                Infolists\Components\TextEntry::make('creator.name')
                                    ->label('Dibuat Oleh')
                                    ->icon('heroicon-o-user'),

                                Infolists\Components\TextEntry::make('updated_at')
                                    ->label('Terakhir Diupdate')
                                    ->dateTime('d M Y H:i')
                                    ->icon('heroicon-o-clock'),
                            ]),
                    ])
                    ->collapsible()
                    ->collapsed(),
            ]);
    }
}