<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SuratKeluarResource\Pages;
use App\Models\SuratKeluar;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use App\Exports\SuratKeluarExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

class SuratKeluarResource extends Resource
{
    protected static ?string $model = SuratKeluar::class;

    protected static ?string $navigationIcon = 'heroicon-o-paper-airplane';

    protected static ?string $navigationLabel = 'Surat Keluar';

    protected static ?string $navigationGroup = 'Surat & Disposisi';

    protected static ?int $navigationSort = 2;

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
                            ->default(fn () => 'SK-' . date('Ymd') . '-' . str_pad((SuratKeluar::whereDate('created_at', today())->count() + 1), 3, '0', STR_PAD_LEFT))
                            ->disabled()
                            ->dehydrated(),

                        Forms\Components\Group::make()
                            ->schema([
                                Forms\Components\Select::make('template_id')
                                    ->label('Pilih Template')
                                    ->options(function () {
                                        return \App\Models\TemplateSurat::where('is_active', true)
                                            ->where('jenis', 'surat_keluar')
                                            ->pluck('nama_template', 'id');
                                    })
                                    ->searchable()
                                    ->live()
                                    ->afterStateUpdated(function ($state, callable $set) {
                                        if ($state) {
                                            $template = \App\Models\TemplateSurat::find($state);
                                            if ($template) {
                                                $set('nomor_surat', $template->generateNomorSurat());
                                                $set('kategori_id', $template->kategori_id);
                                            }
                                        }
                                    }),

                                Forms\Components\TextInput::make('nomor_surat')
                                    ->label('Nomor Surat')
                                    ->required()
                                    ->unique(ignoreRecord: true)
                                    ->maxLength(255)
                                    ->placeholder('Atau masukkan manual'),
                            ]),

                        Forms\Components\Select::make('kategori_id')
                            ->label('Kategori')
                            ->relationship('kategori', 'nama')
                            ->required()
                            ->searchable()
                            ->preload(),
                    ]),

                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\DatePicker::make('tanggal_surat')
                                    ->label('Tanggal Surat')
                                    ->required()
                                    ->default(now())
                                    ->native(false),

                                Forms\Components\DatePicker::make('tanggal_kirim')
                                    ->label('Tanggal Kirim')
                                    ->native(false),
                            ]),

                        Forms\Components\TextInput::make('tujuan')
                            ->label('Tujuan')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Nama Instansi/Penerima'),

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
                                        'draft' => 'Draft',
                                        'menunggu_ttd' => 'Menunggu TTD',
                                        'terkirim' => 'Terkirim',
                                        'arsip' => 'Arsip',
                                    ])
                                    ->default('draft')
                                    ->required(),

                                Forms\Components\Select::make('penandatangan_id')
                                    ->label('Penandatangan')
                                    ->relationship('penandatangan', 'name')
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

                Tables\Columns\TextColumn::make('tanggal_surat')
                    ->label('Tgl Surat')
                    ->date('d M Y')
                    ->sortable(),

                Tables\Columns\TextColumn::make('nomor_surat')
                    ->label('No. Surat')
                    ->searchable()
                    ->copyable(),

                Tables\Columns\TextColumn::make('tujuan')
                    ->label('Tujuan')
                    ->searchable()
                    ->limit(30),

                Tables\Columns\TextColumn::make('perihal')
                    ->label('Perihal')
                    ->searchable()
                    ->limit(40)
                    ->tooltip(fn (SuratKeluar $record) => $record->perihal),

                Tables\Columns\TextColumn::make('kategori.nama')
                    ->label('Kategori')
                    ->badge()
                    ->color(fn (SuratKeluar $record) => $record->kategori->color ?? 'gray'),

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
                        'draft' => 'gray',
                        'menunggu_ttd' => 'warning',
                        'terkirim' => 'success',
                        'arsip' => 'info',
                    })
                    ->formatStateUsing(fn (string $state) => str_replace('_', ' ', ucwords($state, '_'))),

                Tables\Columns\TextColumn::make('penandatangan.name')
                    ->label('Penandatangan')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('kategori_id')
                    ->label('Kategori')
                    ->relationship('kategori', 'nama')
                    ->searchable()
                    ->preload(),

                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'draft' => 'Draft',
                        'menunggu_ttd' => 'Menunggu TTD',
                        'terkirim' => 'Terkirim',
                        'arsip' => 'Arsip',
                    ]),

                Tables\Filters\Filter::make('tanggal_surat')
                    ->form([
                        Forms\Components\DatePicker::make('dari'),
                        Forms\Components\DatePicker::make('sampai'),
                    ])
                    ->query(function ($query, array $data) {
                        return $query
                            ->when($data['dari'], fn ($q) => $q->whereDate('tanggal_surat', '>=', $data['dari']))
                            ->when($data['sampai'], fn ($q) => $q->whereDate('tanggal_surat', '<=', $data['sampai']));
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
                            'draft' => 'Draft',
                            'menunggu_ttd' => 'Menunggu TTD',
                            'terkirim' => 'Terkirim',
                            'arsip' => 'Arsip',
                        ]),
                ])
                ->action(function (array $data) {
                    return Excel::download(
                        new SuratKeluarExport($data),
                        'surat-keluar-' . now()->format('Y-m-d') . '.xlsx'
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
                    $query = SuratKeluar::with(['kategori', 'penandatangan']);
                    
                    if (isset($data['dari'])) {
                        $query->whereDate('tanggal_surat', '>=', $data['dari']);
                    }
                    
                    if (isset($data['sampai'])) {
                        $query->whereDate('tanggal_surat', '<=', $data['sampai']);
                    }
                    
                    $suratKeluars = $query->orderBy('tanggal_surat', 'desc')->get();
                    
                    $pdf = Pdf::loadView('pdf.surat-keluar', [
                        'suratKeluars' => $suratKeluars,
                        'filters' => $data,
                    ]);
                    
                    return response()->streamDownload(function () use ($pdf) {
                        echo $pdf->output();
                    }, 'surat-keluar-' . now()->format('Y-m-d') . '.pdf');
                }),
        ])


            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('tanggal_surat', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSuratKeluars::route('/'),
            'create' => Pages\CreateSuratKeluar::route('/create'),
            'view' => Pages\ViewSuratKeluar::route('/{record}'),
            'edit' => Pages\EditSuratKeluar::route('/{record}/edit'),
        ];
    }
}