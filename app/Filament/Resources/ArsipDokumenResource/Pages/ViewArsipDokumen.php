<?php

namespace App\Filament\Resources\ArsipDokumenResource\Pages;

use App\Filament\Resources\ArsipDokumenResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Illuminate\Support\Facades\Auth;

class ViewArsipDokumen extends ViewRecord
{
    protected static string $resource = ArsipDokumenResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('download_all')
                ->label('Download Semua Dokumen')
                ->icon('heroicon-o-arrow-down-tray')
                ->color('info')
                ->visible(fn () => $this->record->hasMedia('dokumen'))
                ->action(function () {
                    // Download all documents as ZIP
                    $media = $this->record->getMedia('dokumen');
                    if ($media->count() === 1) {
                        return response()->download($media->first()->getPath(), $media->first()->file_name);
                    }
                    // For multiple files, you can implement ZIP download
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
                Infolists\Components\Section::make('Informasi Arsip')
                    ->schema([
                        Infolists\Components\Grid::make(3)
                            ->schema([
                                Infolists\Components\TextEntry::make('kode_arsip')
                                    ->label('Kode Arsip')
                                    ->badge()
                                    ->color('primary')
                                    ->copyable()
                                    ->icon('heroicon-o-archive-box')
                                    ->size('lg')
                                    ->weight('bold'),

                                Infolists\Components\TextEntry::make('nomor_dokumen')
                                    ->label('Nomor Dokumen')
                                    ->copyable()
                                    ->icon('heroicon-o-hashtag')
                                    ->placeholder('Tidak ada nomor dokumen')
                                    ->default('Tidak ada nomor dokumen'),

                                Infolists\Components\TextEntry::make('tahun_arsip')
                                    ->label('Tahun Arsip')
                                    ->badge()
                                    ->color('info')
                                    ->icon('heroicon-o-calendar')
                                    ->size('lg'),
                            ]),

                        Infolists\Components\TextEntry::make('judul')
                            ->label('Judul Dokumen')
                            ->icon('heroicon-o-document-text')
                            ->columnSpanFull()
                            ->weight('bold')
                            ->size('xl'),

                        Infolists\Components\TextEntry::make('deskripsi')
                            ->label('Deskripsi')
                            ->markdown()
                            ->columnSpanFull()
                            ->placeholder('Tidak ada deskripsi')
                            ->default('Tidak ada deskripsi'),

                        Infolists\Components\Grid::make(3)
                            ->schema([
                                Infolists\Components\TextEntry::make('kategori.nama')
                                    ->label('Kategori')
                                    ->badge()
                                    ->color(fn ($record) => $record->kategori->color ?? 'gray'),

                                Infolists\Components\TextEntry::make('jenis_dokumen')
                                    ->label('Jenis Dokumen')
                                    ->badge()
                                    ->color('info')
                                    ->formatStateUsing(fn (string $state) => match($state) {
                                        'sk' => 'Surat Keputusan',
                                        'memo' => 'Memo',
                                        'nota_dinas' => 'Nota Dinas',
                                        'laporan' => 'Laporan',
                                        'surat' => 'Surat',
                                        'lainnya' => 'Lainnya',
                                    }),

                                Infolists\Components\TextEntry::make('tanggal_dokumen')
                                    ->label('Tanggal Dokumen')
                                    ->date('d M Y')
                                    ->icon('heroicon-o-calendar'),
                            ]),

                        Infolists\Components\Grid::make(2)
                            ->schema([
                                Infolists\Components\TextEntry::make('tingkat_keamanan')
                                    ->label('Tingkat Keamanan')
                                    ->badge()
                                    ->size('lg')
                                    ->color(fn (string $state): string => match ($state) {
                                        'publik' => 'success',
                                        'internal' => 'info',
                                        'terbatas' => 'warning',
                                        'rahasia' => 'danger',
                                    })
                                    ->formatStateUsing(fn (string $state) => strtoupper($state))
                                    ->icon(fn (string $state): string => match ($state) {
                                        'publik' => 'heroicon-o-globe-alt',
                                        'internal' => 'heroicon-o-building-office',
                                        'terbatas' => 'heroicon-o-lock-closed',
                                        'rahasia' => 'heroicon-o-shield-check',
                                    }),

                                Infolists\Components\TextEntry::make('lokasi_fisik')
                                    ->label('Lokasi Fisik')
                                    ->icon('heroicon-o-map-pin')
                                    ->placeholder('Tidak ada informasi lokasi fisik')
                                    ->default('Tidak ada informasi lokasi fisik'),
                            ]),

                        Infolists\Components\TextEntry::make('tags')
                            ->label('Tags')
                            ->badge()
                            ->separator(',')
                            ->columnSpanFull()
                            ->placeholder('Tidak ada tags')
                            ->default('Tidak ada tags'),
                    ]),

                Infolists\Components\Section::make('Dokumen Digital')
                    ->schema([
                        Infolists\Components\RepeatableEntry::make('media_dokumen')
                            ->label('')
                            ->state(function ($record) {
                                return $record->getMedia('dokumen')->map(function ($media) {
                                    return [
                                        'nama' => $media->file_name,
                                        'ukuran' => number_format($media->size / 1024, 2) . ' KB',
                                        'tipe' => $media->mime_type,
                                        'url' => $media->getUrl(),
                                        'created_at' => $media->created_at->format('d M Y H:i'),
                                    ];
                                })->toArray();
                            })
                            ->schema([
                                Infolists\Components\Grid::make(4)
                                    ->schema([
                                        Infolists\Components\TextEntry::make('nama')
                                            ->label('Nama File')
                                            ->icon('heroicon-o-document')
                                            ->weight('bold')
                                            ->copyable(),

                                        Infolists\Components\TextEntry::make('ukuran')
                                            ->label('Ukuran')
                                            ->badge()
                                            ->color('info'),

                                        Infolists\Components\TextEntry::make('tipe')
                                            ->label('Tipe File')
                                            ->badge()
                                            ->color('gray'),

                                        Infolists\Components\TextEntry::make('created_at')
                                            ->label('Diupload')
                                            ->icon('heroicon-o-clock')
                                            ->color('gray'),
                                    ]),

                                Infolists\Components\TextEntry::make('url')
                                    ->label('Download')
                                    ->formatStateUsing(fn () => 'Klik untuk download')
                                    ->url(fn (array $state) => $state['url'], true)
                                    ->color('success')
                                    ->icon('heroicon-o-arrow-down-tray'),
                            ])
                            ->columnSpanFull()
                            ->visible(fn ($record) => $record->hasMedia('dokumen')),

                        Infolists\Components\TextEntry::make('no_dokumen')
                            ->label('')
                            ->default('Belum ada dokumen yang diupload')
                            ->color('gray')
                            ->icon('heroicon-o-information-circle')
                            ->visible(fn ($record) => !$record->hasMedia('dokumen')),
                    ]),

                Infolists\Components\Section::make('Informasi Tambahan')
                    ->schema([
                        Infolists\Components\Grid::make(3)
                            ->schema([
                                Infolists\Components\TextEntry::make('creator.name')
                                    ->label('Dibuat Oleh')
                                    ->icon('heroicon-o-user'),

                                Infolists\Components\TextEntry::make('created_at')
                                    ->label('Dibuat Pada')
                                    ->dateTime('d M Y H:i')
                                    ->icon('heroicon-o-clock'),

                                Infolists\Components\TextEntry::make('updated_at')
                                    ->label('Terakhir Diupdate')
                                    ->dateTime('d M Y H:i')
                                    ->icon('heroicon-o-arrow-path'),
                            ]),
                    ])
                    ->collapsible()
                    ->collapsed(),
            ]);
    }
}