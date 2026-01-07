<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ArsipDokumenResource\Pages;
use App\Models\ArsipDokumen;
use App\Exports\ArsipDokumenExport;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

class ArsipDokumenResource extends Resource
{
    protected static ?string $model = ArsipDokumen::class;

    protected static ?string $navigationIcon = 'heroicon-o-archive-box';

    protected static ?string $navigationLabel = 'Arsip Dokumen';

    protected static ?string $navigationGroup = 'Arsip Dokumen';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'kode_arsip';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Dokumen')
                    ->schema([
                        Forms\Components\Grid::make(3)
                            ->schema([
                                Forms\Components\TextInput::make('kode_arsip')
                                    ->label('Kode Arsip')
                                    ->required()
                                    ->unique(ignoreRecord: true)
                                    ->default(fn () => 'ARS-' . date('Y') . '-' . str_pad((ArsipDokumen::whereYear('created_at', date('Y'))->count() + 1), 4, '0', STR_PAD_LEFT))
                                    ->disabled()
                                    ->dehydrated(),

                                Forms\Components\TextInput::make('nomor_dokumen')
                                    ->label('Nomor Dokumen')
                                    ->maxLength(255),

                                Forms\Components\Select::make('kategori_id')
                                    ->label('Kategori')
                                    ->relationship('kategori', 'nama')
                                    ->required()
                                    ->searchable()
                                    ->preload(),
                            ]),

                        Forms\Components\TextInput::make('judul')
                            ->label('Judul Dokumen')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),

                        Forms\Components\Textarea::make('deskripsi')
                            ->label('Deskripsi')
                            ->rows(3)
                            ->columnSpanFull(),

                        Forms\Components\Grid::make(3)
                            ->schema([
                                Forms\Components\Select::make('jenis_dokumen')
                                    ->label('Jenis Dokumen')
                                    ->options([
                                        'sk' => 'Surat Keputusan',
                                        'memo' => 'Memo',
                                        'nota_dinas' => 'Nota Dinas',
                                        'laporan' => 'Laporan',
                                        'surat' => 'Surat',
                                        'lainnya' => 'Lainnya',
                                    ])
                                    ->default('lainnya')
                                    ->required(),

                                Forms\Components\DatePicker::make('tanggal_dokumen')
                                    ->label('Tanggal Dokumen')
                                    ->required()
                                    ->default(now())
                                    ->native(false),

                                Forms\Components\TextInput::make('tahun_arsip')
                                    ->label('Tahun Arsip')
                                    ->required()
                                    ->numeric()
                                    ->default(date('Y'))
                                    ->minValue(2000)
                                    ->maxValue(date('Y') + 1),
                            ]),

                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\Select::make('tingkat_keamanan')
                                    ->label('Tingkat Keamanan')
                                    ->options([
                                        'publik' => 'Publik',
                                        'internal' => 'Internal',
                                        'terbatas' => 'Terbatas',
                                        'rahasia' => 'Rahasia',
                                    ])
                                    ->default('internal')
                                    ->required(),

                                Forms\Components\TextInput::make('lokasi_fisik')
                                    ->label('Lokasi Fisik')
                                    ->maxLength(255)
                                    ->placeholder('Contoh: Lemari A, Rak 3, Box 12'),
                            ]),

                        Forms\Components\TagsInput::make('tags')
                            ->label('Tags')
                            ->placeholder('Tambahkan tag dan tekan Enter')
                            ->columnSpanFull(),
                    ]),

                Forms\Components\Section::make('Upload Dokumen')
                    ->schema([
                        Forms\Components\SpatieMediaLibraryFileUpload::make('dokumen')
                            ->label('File Dokumen')
                            ->collection('dokumen')
                            ->multiple()
                            ->maxFiles(10)
                            ->maxSize(10240)
                            ->downloadable()
                            ->openable()
                            ->reorderable()
                            ->columnSpanFull()
                            ->helperText('Upload dokumen dalam format PDF, DOC, DOCX, XLS, XLSX, atau gambar. Maks 10MB per file.'),
                    ]),

                Forms\Components\Hidden::make('created_by')
                    ->default(Auth::id()),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('kode_arsip')
                    ->label('Kode Arsip')
                    ->searchable()
                    ->sortable()
                    ->copyable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('judul')
                    ->label('Judul')
                    ->searchable()
                    ->limit(50)
                    ->tooltip(fn (ArsipDokumen $record) => $record->judul),

                Tables\Columns\TextColumn::make('nomor_dokumen')
                    ->label('No. Dokumen')
                    ->searchable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('kategori.nama')
                    ->label('Kategori')
                    ->badge()
                    ->color(fn (ArsipDokumen $record) => $record->kategori->color ?? 'gray')
                    ->searchable(),

                Tables\Columns\TextColumn::make('jenis_dokumen')
                    ->label('Jenis')
                    ->badge()
                    ->formatStateUsing(fn (string $state) => match($state) {
                        'sk' => 'SK',
                        'memo' => 'Memo',
                        'nota_dinas' => 'Nota Dinas',
                        'laporan' => 'Laporan',
                        'surat' => 'Surat',
                        'lainnya' => 'Lainnya',
                    }),

                Tables\Columns\TextColumn::make('tanggal_dokumen')
                    ->label('Tanggal')
                    ->date('d M Y')
                    ->sortable(),

                Tables\Columns\TextColumn::make('tahun_arsip')
                    ->label('Tahun')
                    ->sortable()
                    ->badge()
                    ->color('info'),

                Tables\Columns\TextColumn::make('tingkat_keamanan')
                    ->label('Keamanan')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'publik' => 'success',
                        'internal' => 'info',
                        'terbatas' => 'warning',
                        'rahasia' => 'danger',
                    })
                    ->formatStateUsing(fn (string $state) => ucfirst($state)),

                Tables\Columns\TextColumn::make('lokasi_fisik')
                    ->label('Lokasi Fisik')
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('creator.name')
                    ->label('Dibuat Oleh')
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

                Tables\Filters\SelectFilter::make('jenis_dokumen')
                    ->label('Jenis Dokumen')
                    ->options([
                        'sk' => 'Surat Keputusan',
                        'memo' => 'Memo',
                        'nota_dinas' => 'Nota Dinas',
                        'laporan' => 'Laporan',
                        'surat' => 'Surat',
                        'lainnya' => 'Lainnya',
                    ]),

                Tables\Filters\SelectFilter::make('tingkat_keamanan')
                    ->options([
                        'publik' => 'Publik',
                        'internal' => 'Internal',
                        'terbatas' => 'Terbatas',
                        'rahasia' => 'Rahasia',
                    ]),

                Tables\Filters\SelectFilter::make('tahun_arsip')
                    ->label('Tahun')
                    ->options(function () {
                        $currentYear = date('Y');
                        $years = [];
                        for ($i = $currentYear; $i >= $currentYear - 10; $i--) {
                            $years[$i] = $i;
                        }
                        return $years;
                    }),

                Tables\Filters\Filter::make('tanggal_dokumen')
                    ->form([
                        Forms\Components\DatePicker::make('dari'),
                        Forms\Components\DatePicker::make('sampai'),
                    ])
                    ->query(function ($query, array $data) {
                        return $query
                            ->when($data['dari'], fn ($q) => $q->whereDate('tanggal_dokumen', '>=', $data['dari']))
                            ->when($data['sampai'], fn ($q) => $q->whereDate('tanggal_dokumen', '<=', $data['sampai']));
                    }),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            
            ->headerActions([
    Tables\Actions\Action::make('export_excel')
        ->label('Export Excel')
        ->icon('heroicon-o-arrow-down-tray')
        ->color('success')
        ->form([
            Forms\Components\Select::make('tahun_arsip')
                ->label('Tahun')
                ->options(function () {
                    $currentYear = date('Y');
                    $years = [];
                    for ($i = $currentYear; $i >= $currentYear - 10; $i--) {
                        $years[$i] = $i;
                    }
                    return $years;
                }),
            Forms\Components\Select::make('kategori_id')
                ->label('Kategori')
                ->relationship('kategori', 'nama')
                ->searchable(),
            Forms\Components\Select::make('jenis_dokumen')
                ->label('Jenis Dokumen')
                ->options([
                    'sk' => 'Surat Keputusan',
                    'memo' => 'Memo',
                    'nota_dinas' => 'Nota Dinas',
                    'laporan' => 'Laporan',
                    'surat' => 'Surat',
                    'lainnya' => 'Lainnya',
                ]),
        ])
        ->action(function (array $data) {
            return Excel::download(
                new ArsipDokumenExport($data),
                'arsip-dokumen-' . now()->format('Y-m-d') . '.xlsx'
            );
        }),
        
    Tables\Actions\Action::make('export_pdf')
        ->label('Export PDF')
        ->icon('heroicon-o-document-arrow-down')
        ->color('danger')
        ->form([
            Forms\Components\Select::make('tahun_arsip')
                ->label('Tahun')
                ->options(function () {
                    $currentYear = date('Y');
                    $years = [];
                    for ($i = $currentYear; $i >= $currentYear - 10; $i--) {
                        $years[$i] = $i;
                    }
                    return $years;
                }),
        ])
        ->action(function (array $data) {
            $query = ArsipDokumen::with(['kategori', 'creator']);
            
            if (isset($data['tahun_arsip'])) {
                $query->where('tahun_arsip', $data['tahun_arsip']);
            }
            
            $arsipDokumens = $query->orderBy('created_at', 'desc')->get();
            
            $pdf = Pdf::loadView('pdf.arsip-dokumen', [
                'arsipDokumens' => $arsipDokumens,
                'filters' => $data,
            ]);
            
            return response()->streamDownload(function () use ($pdf) {
                echo $pdf->output();
            }, 'arsip-dokumen-' . now()->format('Y-m-d') . '.pdf');
        }),
])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListArsipDokumens::route('/'),
            'create' => Pages\CreateArsipDokumen::route('/create'),
            'view' => Pages\ViewArsipDokumen::route('/{record}'),
            'edit' => Pages\EditArsipDokumen::route('/{record}/edit'),
        ];
    }
}