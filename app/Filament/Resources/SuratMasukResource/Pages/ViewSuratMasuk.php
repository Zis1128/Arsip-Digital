<?php

namespace App\Filament\Resources\SuratMasukResource\Pages;

use App\Filament\Resources\SuratMasukResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Illuminate\Support\Facades\Auth;

class ViewSuratMasuk extends ViewRecord
{
    protected static string $resource = SuratMasukResource::class;

    protected function getHeaderActions(): array
{
    return [
        Actions\Action::make('buat_disposisi')
            ->label('Buat Disposisi')
            ->icon('heroicon-o-arrow-right-circle')
            ->color('success')
            ->visible(fn () => Auth::user()->isAdmin() || Auth::user()->isKepalaTU())
            ->url(fn () => route('filament.admin.resources.disposisis.create', [
                'surat_masuk_id' => $this->record->id
            ])),

        Actions\Action::make('generate_qr')
            ->label('Generate QR Code')
            ->icon('heroicon-o-qr-code')
            ->color('info')
            ->action(function () {
                $this->record->generateQrCode();
            })
            ->successNotificationTitle('QR Code berhasil di-generate!')
            ->after(fn () => $this->redirect(request()->header('Referer'))),

        Actions\Action::make('view_qr')
            ->label('Lihat QR Code')
            ->icon('heroicon-o-eye')
            ->color('success')
            ->visible(fn () => $this->record->getQrCodeUrl() !== null)
            ->url(fn () => route('qr.view', [
                'model' => 'surat-masuk',
                'id' => $this->record->id
            ]))
            ->openUrlInNewTab(),
        
        Actions\Action::make('download_qr_label')
            ->label('Download Label QR')
            ->icon('heroicon-o-printer')
            ->color('warning')
            ->visible(fn () => $this->record->getQrCodeUrl() !== null)
            ->url(fn () => route('download.qr.label', [
                'model' => 'surat-masuk',
                'id' => $this->record->id
            ]))
            ->openUrlInNewTab(),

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
                Infolists\Components\Section::make('Informasi Surat Masuk')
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
                                    ->icon('heroicon-o-hashtag'),

                                Infolists\Components\TextEntry::make('status')
                                    ->badge()
                                    ->color(fn (string $state): string => match ($state) {
                                        'pending' => 'gray',
                                        'disposisi' => 'warning',
                                        'selesai' => 'success',
                                        'arsip' => 'info',
                                    })
                                    ->formatStateUsing(fn (string $state) => strtoupper($state)),
                            ]),

                        Infolists\Components\Grid::make(2)
                            ->schema([
                                Infolists\Components\TextEntry::make('tanggal_surat')
                                    ->label('Tanggal Surat')
                                    ->date('d M Y')
                                    ->icon('heroicon-o-calendar'),

                                Infolists\Components\TextEntry::make('tanggal_diterima')
                                    ->label('Tanggal Diterima')
                                    ->date('d M Y')
                                    ->icon('heroicon-o-inbox-arrow-down'),
                            ]),

                        Infolists\Components\Grid::make(2)
                            ->schema([
                                Infolists\Components\TextEntry::make('pengirim')
                                    ->label('Pengirim')
                                    ->icon('heroicon-o-user')
                                    ->weight('bold'),

                                Infolists\Components\TextEntry::make('penerima.name')
                                    ->label('Penerima')
                                    ->icon('heroicon-o-user-circle')
                                    ->placeholder('Belum ditentukan')
                                    ->default('Belum ditentukan'),
                            ]),

                        Infolists\Components\TextEntry::make('perihal')
                            ->label('Perihal')
                            ->icon('heroicon-o-document-text')
                            ->columnSpanFull()
                            ->weight('bold')
                            ->size('lg'),

                        Infolists\Components\TextEntry::make('isi_ringkas')
                            ->label('Isi Ringkas')
                            ->html()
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

                                Infolists\Components\TextEntry::make('created_at')
                                    ->label('Dibuat Pada')
                                    ->dateTime('d M Y H:i')
                                    ->icon('heroicon-o-clock'),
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
                            ->copyable(fn ($record) => $record->hasMedia('dokumen_surat'))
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

                // 👇 SIMPLIFIED QR CODE SECTION - NO BASE64
                Infolists\Components\Section::make('QR Code Tracking')
                    ->schema([
                        Infolists\Components\TextEntry::make('qr_code_status')
                            ->label('Status QR Code')
                            ->state(function ($record) {
                                return $record->getQrCodeUrl() ? 'Sudah di-generate' : 'Belum di-generate';
                            })
                            ->badge()
                            ->color(fn ($state) => $state === 'Sudah di-generate' ? 'success' : 'gray')
                            ->icon(fn ($state) => $state === 'Sudah di-generate' ? 'heroicon-o-check-circle' : 'heroicon-o-x-circle'),
                        
                        Infolists\Components\TextEntry::make('qr_url')
                            ->label('QR Code Image')
                            ->state(fn ($record) => $record->getQrCodeUrl() ?? 'Klik tombol "Generate QR Code" di header untuk membuat QR Code')
                            ->url(fn ($record) => $record->getQrCodeUrl(), true)
                            ->color(fn ($record) => $record->getQrCodeUrl() ? 'success' : 'gray')
                            ->icon('heroicon-o-qr-code')
                            ->copyable(fn ($record) => $record->getQrCodeUrl() !== null),
                        
                        Infolists\Components\TextEntry::make('scan_url')
                            ->label('Scan URL')
                            ->state(fn ($record) => url("/admin/surat-masuks/{$record->id}"))
                            ->copyable()
                            ->icon('heroicon-o-link')
                            ->color('info'),
                    ])
                    ->collapsible()
                    ->collapsed(),

                Infolists\Components\Section::make('Disposisi')
                    ->schema([
                        Infolists\Components\RepeatableEntry::make('disposisis')
                            ->label('')
                            ->schema([
                                Infolists\Components\Grid::make(3)
                                    ->schema([
                                        Infolists\Components\TextEntry::make('tanggal_disposisi')
                                            ->label('Tanggal')
                                            ->date('d M Y')
                                            ->icon('heroicon-o-calendar'),

                                        Infolists\Components\TextEntry::make('dariUser.name')
                                            ->label('Dari')
                                            ->icon('heroicon-o-user'),

                                        Infolists\Components\TextEntry::make('kepada.name')
                                            ->label('Kepada')
                                            ->icon('heroicon-o-user-circle'),
                                    ]),

                                Infolists\Components\TextEntry::make('isi_disposisi')
                                    ->label('Isi Disposisi')
                                    ->columnSpanFull()
                                    ->markdown(),

                                Infolists\Components\Grid::make(3)
                                    ->schema([
                                        Infolists\Components\TextEntry::make('sifat')
                                            ->label('Sifat')
                                            ->badge()
                                            ->color(fn (string $state): string => match ($state) {
                                                'biasa' => 'gray',
                                                'penting' => 'warning',
                                                'segera' => 'danger',
                                            })
                                            ->formatStateUsing(fn (string $state) => strtoupper($state)),

                                        Infolists\Components\TextEntry::make('status')
                                            ->label('Status')
                                            ->badge()
                                            ->color(fn (string $state): string => match ($state) {
                                                'pending' => 'gray',
                                                'dibaca' => 'info',
                                                'diproses' => 'warning',
                                                'selesai' => 'success',
                                            })
                                            ->formatStateUsing(fn (string $state) => strtoupper($state)),

                                        Infolists\Components\TextEntry::make('selesai_at')
                                            ->label('Selesai')
                                            ->formatStateUsing(function ($state) {
                                                return $state ? $state->format('d M Y H:i') : 'Belum selesai';
                                            })
                                            ->placeholder('Belum selesai')
                                            ->icon('heroicon-o-check-circle'),
                                    ]),

                                Infolists\Components\TextEntry::make('catatan')
                                    ->label('Catatan')
                                    ->columnSpanFull()
                                    ->placeholder('Tidak ada catatan')
                                    ->default('Tidak ada catatan')
                                    ->markdown(),
                            ])
                            ->columnSpanFull()
                            ->visible(fn ($record) => $record->disposisis->count() > 0),

                        Infolists\Components\TextEntry::make('no_disposisi')
                            ->label('')
                            ->default('Belum ada disposisi untuk surat ini')
                            ->color('gray')
                            ->icon('heroicon-o-information-circle')
                            ->visible(fn ($record) => $record->disposisis->count() === 0),
                    ])
                    ->collapsible()
                    ->collapsed(fn ($record) => $record->disposisis->count() === 0),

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