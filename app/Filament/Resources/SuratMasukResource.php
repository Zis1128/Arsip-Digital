<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SuratMasukResource\Pages;
use App\Models\SuratMasuk;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use App\Exports\SuratMasukExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

class SuratMasukResource extends Resource
{
    protected static ?string $model = SuratMasuk::class;

    protected static ?string $navigationIcon = 'heroicon-o-inbox-arrow-down';

    protected static ?string $navigationLabel = 'Surat Masuk';

    protected static ?string $navigationGroup = 'Surat & Disposisi';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'nomor_agenda';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Surat')
                    ->schema([
                        Forms\Components\Grid::make(3)
                            ->schema([
                                Forms\Components\TextInput::make('nomor_agenda')
                                    ->label('Nomor Agenda')
                                    ->required()
                                    ->unique(ignoreRecord: true)
                                    ->default(fn () => 'SM-' . date('Ymd') . '-' . str_pad((SuratMasuk::whereDate('created_at', today())->count() + 1), 3, '0', STR_PAD_LEFT))
                                    ->disabled()
                                    ->dehydrated(),

                                Forms\Components\TextInput::make('nomor_surat')
                                    ->label('Nomor Surat')
                                    ->required()
                                    ->maxLength(255),

                                Forms\Components\Select::make('kategori_id')
                                    ->label('Kategori')
                                    ->relationship('kategori', 'nama')
                                    ->required()
                                    ->searchable()
                                    ->preload()
                                    ->createOptionForm([
                                        Forms\Components\TextInput::make('kode')
                                            ->required()
                                            ->maxLength(10),
                                        Forms\Components\TextInput::make('nama')
                                            ->required()
                                            ->maxLength(255),
                                    ]),
                            ]),

                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\DatePicker::make('tanggal_surat')
                                    ->label('Tanggal Surat')
                                    ->required()
                                    ->default(now())
                                    ->native(false),

                                Forms\Components\DatePicker::make('tanggal_diterima')
                                    ->label('Tanggal Diterima')
                                    ->required()
                                    ->default(now())
                                    ->native(false),
                            ]),

                        Forms\Components\TextInput::make('pengirim')
                            ->label('Pengirim')
                            ->required()
                            ->maxLength(255),

                        Forms\Components\TextInput::make('perihal')
                            ->label('Perihal')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),

                        Forms\Components\Textarea::make('isi_ringkas')
                            ->label('Isi Ringkas')
                            ->rows(3)
                            ->columnSpanFull(),

                        Forms\Components\Grid::make(3)
                            ->schema([
                                Forms\Components\Select::make('tingkat_kepentingan')
                                    ->label('Tingkat Kepentingan')
                                    ->options([
                                        'biasa' => 'Biasa',
                                        'penting' => 'Penting',
                                        'segera' => 'Segera',
                                        'rahasia' => 'Rahasia',
                                    ])
                                    ->default('biasa')
                                    ->required(),

                                Forms\Components\Select::make('status')
                                    ->label('Status')
                                    ->options([
                                        'pending' => 'Pending',
                                        'disposisi' => 'Disposisi',
                                        'selesai' => 'Selesai',
                                        'arsip' => 'Arsip',
                                    ])
                                    ->default('pending')
                                    ->required(),

                                Forms\Components\Select::make('penerima_id')
                                    ->label('Penerima')
                                    ->relationship('penerima', 'name')
                                    ->searchable()
                                    ->preload(),
                            ]),

                        Forms\Components\Textarea::make('keterangan')
                            ->label('Keterangan')
                            ->rows(2)
                            ->columnSpanFull(),
                    ]),

                Forms\Components\Section::make('Lampiran')
                    ->schema([
                        Forms\Components\SpatieMediaLibraryFileUpload::make('dokumen_surat')
                            ->label('Dokumen Surat (PDF)')
                            ->collection('dokumen_surat')
                            ->acceptedFileTypes(['application/pdf'])
                            ->maxSize(5120)
                            ->downloadable()
                            ->openable()
                            ->columnSpanFull(),

                        Forms\Components\SpatieMediaLibraryFileUpload::make('lampiran')
                            ->label('Lampiran Tambahan')
                            ->collection('lampiran')
                            ->multiple()
                            ->maxFiles(5)
                            ->maxSize(5120)
                            ->downloadable()
                            ->columnSpanFull(),
                    ]),

                Forms\Components\Hidden::make('created_by')
                    ->default(Auth::id()),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nomor_agenda')
                    ->label('No. Agenda')
                    ->searchable()
                    ->sortable()
                    ->copyable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('tanggal_diterima')
                    ->label('Tgl Diterima')
                    ->date('d M Y')
                    ->sortable(),

                Tables\Columns\TextColumn::make('nomor_surat')
                    ->label('No. Surat')
                    ->searchable()
                    ->copyable(),

                Tables\Columns\TextColumn::make('pengirim')
                    ->label('Pengirim')
                    ->searchable()
                    ->limit(30),

                Tables\Columns\TextColumn::make('perihal')
                    ->label('Perihal')
                    ->searchable()
                    ->limit(40)
                    ->tooltip(fn (SuratMasuk $record) => $record->perihal),

                Tables\Columns\TextColumn::make('kategori.nama')
                    ->label('Kategori')
                    ->badge()
                    ->color(fn (SuratMasuk $record) => $record->kategori->color ?? 'gray'),

                Tables\Columns\TextColumn::make('tingkat_kepentingan')
                    ->label('Kepentingan')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'biasa' => 'gray',
                        'penting' => 'warning',
                        'segera' => 'danger',
                        'rahasia' => 'info',
                    })
                    ->formatStateUsing(fn (string $state) => ucfirst($state)),

                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'gray',
                        'disposisi' => 'warning',
                        'selesai' => 'success',
                        'arsip' => 'info',
                    })
                    ->formatStateUsing(fn (string $state) => ucfirst($state)),

                Tables\Columns\TextColumn::make('penerima.name')
                    ->label('Penerima')
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('kategori_id')
                    ->label('Kategori')
                    ->relationship('kategori', 'nama')
                    ->searchable()
                    ->preload(),

                Tables\Filters\SelectFilter::make('tingkat_kepentingan')
                    ->label('Kepentingan')
                    ->options([
                        'biasa' => 'Biasa',
                        'penting' => 'Penting',
                        'segera' => 'Segera',
                        'rahasia' => 'Rahasia',
                    ]),

                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'disposisi' => 'Disposisi',
                        'selesai' => 'Selesai',
                        'arsip' => 'Arsip',
                    ]),

                Tables\Filters\Filter::make('tanggal_diterima')
                    ->form([
                        Forms\Components\DatePicker::make('dari')
                            ->label('Dari Tanggal'),
                        Forms\Components\DatePicker::make('sampai')
                            ->label('Sampai Tanggal'),
                    ])
                    ->query(function ($query, array $data) {
                        return $query
                            ->when($data['dari'], fn ($q) => $q->whereDate('tanggal_diterima', '>=', $data['dari']))
                            ->when($data['sampai'], fn ($q) => $q->whereDate('tanggal_diterima', '<=', $data['sampai']));
                    }),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
                // 👇 ADD QR CODE ACTIONS
                Tables\Actions\Action::make('generate_qr')
                ->label('Generate QR')
                ->icon('heroicon-o-qr-code')
                ->color('info')
                ->action(function ($record) {
                $record->generateQrCode();
                })
                ->successNotificationTitle('QR Code berhasil di-generate!')
                ->requiresConfirmation(),
    
                Tables\Actions\Action::make('download_qr_label')
                ->label('Download Label QR')
                ->icon('heroicon-o-printer')
                ->color('success')
                ->visible(fn ($record) => $record->getQrCodeUrl() !== null)
                ->action(function ($record) {
                    return $record->downloadQrCodeLabel();
                }),
            ])
            
         
            ->headerActions([
    Tables\Actions\Action::make('export_excel')
        ->label('Export Excel')
        ->icon('heroicon-o-arrow-down-tray')
        ->color('success')
        ->form([
            Forms\Components\DatePicker::make('dari')
                ->label('Dari Tanggal'),
            Forms\Components\DatePicker::make('sampai')
                ->label('Sampai Tanggal'),
            Forms\Components\Select::make('kategori_id')
                ->label('Kategori')
                ->relationship('kategori', 'nama')
                ->searchable(),
            Forms\Components\Select::make('status')
                ->options([
                    'pending' => 'Pending',
                    'disposisi' => 'Disposisi',
                    'selesai' => 'Selesai',
                    'arsip' => 'Arsip',
                ]),
        ])
        ->action(function (array $data) {
            return Excel::download(
                new SuratMasukExport($data),
                'surat-masuk-' . now()->format('Y-m-d') . '.xlsx'
            );
        }),
        
    Tables\Actions\Action::make('export_pdf')
        ->label('Export PDF')
        ->icon('heroicon-o-document-arrow-down')
        ->color('danger')
        ->form([
            Forms\Components\DatePicker::make('dari')
                ->label('Dari Tanggal'),
            Forms\Components\DatePicker::make('sampai')
                ->label('Sampai Tanggal'),
        ])
        ->action(function (array $data) {
            $query = SuratMasuk::with(['kategori', 'penerima']);
            
            if (isset($data['dari'])) {
                $query->whereDate('tanggal_diterima', '>=', $data['dari']);
            }
            
            if (isset($data['sampai'])) {
                $query->whereDate('tanggal_diterima', '<=', $data['sampai']);
            }
            
            $suratMasuks = $query->orderBy('tanggal_diterima', 'desc')->get();
            
            $pdf = Pdf::loadView('pdf.surat-masuk', [
                'suratMasuks' => $suratMasuks,
                'filters' => $data,
            ]);
            
            return response()->streamDownload(function () use ($pdf) {
                echo $pdf->output();
            }, 'surat-masuk-' . now()->format('Y-m-d') . '.pdf');
        }),
])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('tanggal_diterima', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSuratMasuks::route('/'),
            'create' => Pages\CreateSuratMasuk::route('/create'),
            'view' => Pages\ViewSuratMasuk::route('/{record}'),
            'edit' => Pages\EditSuratMasuk::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::where('status', 'pending')->count();
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }
}