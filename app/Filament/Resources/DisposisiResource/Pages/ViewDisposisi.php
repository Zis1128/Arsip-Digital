<?php

namespace App\Filament\Resources\DisposisiResource\Pages;

use App\Filament\Resources\DisposisiResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Illuminate\Support\Facades\Auth;

class ViewDisposisi extends ViewRecord
{
    protected static string $resource = DisposisiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('lihat_surat')
                ->label('Lihat Surat Masuk')
                ->icon('heroicon-o-document-text')
                ->color('info')
                ->url(fn () => route('filament.admin.resources.surat-masuks.view', [
                    'record' => $this->record->surat_masuk_id
                ])),

            Actions\Action::make('tandai_dibaca')
                ->label('Tandai Dibaca')
                ->icon('heroicon-o-eye')
                ->color('info')
                ->visible(fn () => 
                    $this->record->status === 'pending' && 
                    $this->record->kepada_user_id === Auth::id()
                )
                ->requiresConfirmation()
                ->action(function () {
                    $this->record->update([
                        'status' => 'dibaca',
                        'dibaca_at' => now(),
                    ]);
                })
                ->successNotificationTitle('Disposisi ditandai sudah dibaca'),

            Actions\Action::make('tandai_diproses')
                ->label('Tandai Diproses')
                ->icon('heroicon-o-arrow-path')
                ->color('warning')
                ->visible(fn () => 
                    $this->record->status === 'dibaca' && 
                    $this->record->kepada_user_id === Auth::id()
                )
                ->requiresConfirmation()
                ->action(function () {
                    $this->record->update([
                        'status' => 'diproses',
                    ]);
                })
                ->successNotificationTitle('Disposisi ditandai sedang diproses'),

            Actions\Action::make('tandai_selesai')
                ->label('Tandai Selesai')
                ->icon('heroicon-o-check-circle')
                ->color('success')
                ->visible(fn () => 
                    in_array($this->record->status, ['dibaca', 'diproses']) && 
                    $this->record->kepada_user_id === Auth::id()
                )
                ->form([
                    \Filament\Forms\Components\Textarea::make('catatan_selesai')
                        ->label('Catatan Penyelesaian')
                        ->placeholder('Opsional: Tambahkan catatan penyelesaian...')
                        ->rows(3),
                ])
                ->action(function (array $data) {
                    $catatan = $this->record->catatan;
                    if (!empty($data['catatan_selesai'])) {
                        $catatan = ($catatan ? $catatan . "\n\n" : '') . 
                                   "**Catatan Penyelesaian (" . now()->format('d M Y H:i') . "):**\n" . 
                                   $data['catatan_selesai'];
                    }
                    
                    $this->record->update([
                        'status' => 'selesai',
                        'selesai_at' => now(),
                        'catatan' => $catatan,
                    ]);
                })
                ->successNotificationTitle('Disposisi ditandai selesai'),

            Actions\EditAction::make()
                ->visible(fn () => 
                    Auth::user()->isAdmin() || 
                    Auth::user()->isKepalaTU() ||
                    $this->record->dari_user_id === Auth::id()
                ),
            
            Actions\DeleteAction::make()
                ->visible(fn () => 
                    Auth::user()->isAdmin() || 
                    $this->record->dari_user_id === Auth::id()
                ),
        ];
    }

    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make('Status Disposisi')
                    ->schema([
                        Infolists\Components\Grid::make(4)
                            ->schema([
                                Infolists\Components\TextEntry::make('status')
                                    ->label('Status Saat Ini')
                                    ->badge()
                                    ->size('lg')
                                    ->color(fn (string $state): string => match ($state) {
                                        'pending' => 'gray',
                                        'dibaca' => 'info',
                                        'diproses' => 'warning',
                                        'selesai' => 'success',
                                    })
                                    ->formatStateUsing(fn (string $state) => strtoupper($state))
                                    ->icon(fn (string $state): string => match ($state) {
                                        'pending' => 'heroicon-o-clock',
                                        'dibaca' => 'heroicon-o-eye',
                                        'diproses' => 'heroicon-o-arrow-path',
                                        'selesai' => 'heroicon-o-check-circle',
                                    }),

                                Infolists\Components\TextEntry::make('sifat')
                                    ->label('Sifat Disposisi')
                                    ->badge()
                                    ->size('lg')
                                    ->color(fn (string $state): string => match ($state) {
                                        'biasa' => 'gray',
                                        'penting' => 'warning',
                                        'segera' => 'danger',
                                    })
                                    ->formatStateUsing(fn (string $state) => strtoupper($state))
                                    ->icon(fn (string $state): string => match ($state) {
                                        'biasa' => 'heroicon-o-document',
                                        'penting' => 'heroicon-o-exclamation-triangle',
                                        'segera' => 'heroicon-o-bolt',
                                    }),

                                Infolists\Components\TextEntry::make('tanggal_disposisi')
                                    ->label('Tanggal Disposisi')
                                    ->date('d M Y')
                                    ->icon('heroicon-o-calendar')
                                    ->size('lg'),

                                Infolists\Components\TextEntry::make('created_at')
                                    ->label('Dibuat Pada')
                                    ->dateTime('d M Y H:i')
                                    ->icon('heroicon-o-clock')
                                    ->color('gray'),
                            ]),
                    ])
                    ->compact(),

                Infolists\Components\Section::make('Timeline Disposisi')
                    ->schema([
                        Infolists\Components\Grid::make(3)
                            ->schema([
                                Infolists\Components\TextEntry::make('created_at')
                                    ->label('Dibuat')
                                    ->dateTime('d M Y H:i')
                                    ->icon('heroicon-o-plus-circle')
                                    ->color('gray'),

                                Infolists\Components\TextEntry::make('dibaca_at')
                                    ->label('Dibaca')
                                    ->formatStateUsing(function ($state) {
                                        return $state ? $state->format('d M Y H:i') : 'Belum dibaca';
                                    })
                                    ->placeholder('Belum dibaca')
                                    ->icon('heroicon-o-eye')
                                    ->color(fn ($state) => $state ? 'info' : 'gray'),

                                Infolists\Components\TextEntry::make('selesai_at')
                                    ->label('Selesai')
                                    ->formatStateUsing(function ($state) {
                                        return $state ? $state->format('d M Y H:i') : 'Belum selesai';
                                    })
                                    ->placeholder('Belum selesai')
                                    ->icon('heroicon-o-check-circle')
                                    ->color(fn ($state) => $state ? 'success' : 'gray'),
                            ]),
                    ])
                    ->collapsible()
                    ->collapsed(),

                Infolists\Components\Section::make('Informasi Surat Masuk Terkait')
                    ->schema([
                        Infolists\Components\Grid::make(2)
                            ->schema([
                                Infolists\Components\TextEntry::make('suratMasuk.nomor_agenda')
                                    ->label('Nomor Agenda Surat')
                                    ->badge()
                                    ->color('primary')
                                    ->copyable()
                                    ->icon('heroicon-o-document-text')
                                    ->size('lg')
                                    ->weight('bold'),

                                Infolists\Components\TextEntry::make('suratMasuk.tanggal_diterima')
                                    ->label('Tanggal Diterima')
                                    ->date('d M Y')
                                    ->icon('heroicon-o-calendar'),
                            ]),

                        Infolists\Components\TextEntry::make('suratMasuk.pengirim')
                            ->label('Pengirim Surat')
                            ->icon('heroicon-o-user')
                            ->weight('bold'),

                        Infolists\Components\TextEntry::make('suratMasuk.perihal')
                            ->label('Perihal Surat')
                            ->icon('heroicon-o-document-text')
                            ->columnSpanFull()
                            ->weight('bold')
                            ->size('lg'),

                        Infolists\Components\TextEntry::make('suratMasuk.isi_ringkas')
                            ->label('Isi Ringkas Surat')
                            ->markdown()
                            ->columnSpanFull()
                            ->placeholder('Tidak ada isi ringkas')
                            ->default('Tidak ada isi ringkas'),
                    ])
                    ->collapsible(),

                Infolists\Components\Section::make('Detail Disposisi')
                    ->schema([
                        Infolists\Components\Grid::make(2)
                            ->schema([
                                Infolists\Components\TextEntry::make('dariUser.name')
                                    ->label('Dari')
                                    ->icon('heroicon-o-user')
                                    ->weight('bold')
                                    ->size('lg')
                                    ->color('info'),

                                Infolists\Components\TextEntry::make('kepada.name')
                                    ->label('Kepada')
                                    ->icon('heroicon-o-user-circle')
                                    ->weight('bold')
                                    ->size('lg')
                                    ->color('success'),
                            ]),

                        Infolists\Components\TextEntry::make('isi_disposisi')
                            ->label('Isi Disposisi')
                            ->columnSpanFull()
                            ->markdown()
                            ->prose()
                            ->extraAttributes([
                                'class' => 'prose prose-lg max-w-none dark:prose-invert',
                            ]),

                        Infolists\Components\TextEntry::make('catatan')
                            ->label('Catatan')
                            ->columnSpanFull()
                            ->placeholder('Tidak ada catatan')
                            ->default('Tidak ada catatan')
                            ->markdown()
                            ->prose(),
                    ]),

                Infolists\Components\Section::make('Informasi Tambahan')
                    ->schema([
                        Infolists\Components\Grid::make(3)
                            ->schema([
                                Infolists\Components\TextEntry::make('dariUser.position')
                                    ->label('Jabatan Pemberi Disposisi')
                                    ->icon('heroicon-o-briefcase')
                                    ->placeholder('Tidak ada jabatan'),

                                Infolists\Components\TextEntry::make('kepada.position')
                                    ->label('Jabatan Penerima Disposisi')
                                    ->icon('heroicon-o-briefcase')
                                    ->placeholder('Tidak ada jabatan'),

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