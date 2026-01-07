<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TemplateSuratResource\Pages;
use App\Models\TemplateSurat;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class TemplateSuratResource extends Resource
{
    protected static ?string $model = TemplateSurat::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-duplicate';

    protected static ?string $navigationLabel = 'Template Surat';

    protected static ?string $navigationGroup = 'Master Data';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Template')
                    ->schema([
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('nama_template')
                                    ->label('Nama Template')
                                    ->required()
                                    ->maxLength(255)
                                    ->placeholder('Contoh: Surat Keputusan'),

                                Forms\Components\TextInput::make('kode_template')
                                    ->label('Kode Template')
                                    ->required()
                                    ->unique(ignoreRecord: true)
                                    ->maxLength(255)
                                    ->placeholder('Contoh: SK'),
                            ]),

                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\Select::make('jenis')
                                    ->label('Jenis Surat')
                                    ->options([
                                        'surat_masuk' => 'Surat Masuk',
                                        'surat_keluar' => 'Surat Keluar',
                                    ])
                                    ->default('surat_keluar')
                                    ->required(),

                                Forms\Components\Select::make('kategori_id')
                                    ->label('Kategori')
                                    ->relationship('kategori', 'nama')
                                    ->required()
                                    ->searchable()
                                    ->preload(),
                            ]),

                        Forms\Components\Textarea::make('deskripsi')
                            ->label('Deskripsi')
                            ->rows(2)
                            ->columnSpanFull(),
                    ]),

                Forms\Components\Section::make('Pengaturan Nomor Surat')
                    ->schema([
                        Forms\Components\TextInput::make('format_nomor')
                            ->label('Format Nomor')
                            ->required()
                            ->default('{nomor}/{kode}/{instansi}/{bulan}/{tahun}')
                            ->helperText('Gunakan: {nomor}, {kode}, {instansi}, {bulan}, {tahun}')
                            ->placeholder('{nomor}/{kode}/{instansi}/{bulan}/{tahun}'),

                        Forms\Components\TextInput::make('nomor_terakhir')
                            ->label('Nomor Terakhir')
                            ->numeric()
                            ->default(0)
                            ->helperText('Nomor akan increment otomatis'),

                        Forms\Components\Placeholder::make('preview')
                            ->label('Preview Nomor')
                            ->content(function ($get) {
                                $format = $get('format_nomor') ?? '{nomor}/{kode}/{instansi}/{bulan}/{tahun}';
                                $nomor = str_pad(($get('nomor_terakhir') ?? 0) + 1, 3, '0', STR_PAD_LEFT);
                                $kode = $get('kode_template') ?? 'XXX';
                                
                                $replacements = [
                                    '{nomor}' => $nomor,
                                    '{kode}' => $kode,
                                    '{instansi}' => 'SMKYPI2',
                                    '{bulan}' => static::getRomanMonth(now()->month),
                                    '{tahun}' => now()->year,
                                ];

                                return str_replace(
                                    array_keys($replacements),
                                    array_values($replacements),
                                    $format
                                );
                            }),
                    ]),

                Forms\Components\Section::make('Isi Template (Opsional)')
                    ->schema([
                        Forms\Components\RichEditor::make('isi_template')
                            ->label('Isi Template Surat')
                            ->toolbarButtons([
                                'bold',
                                'italic',
                                'underline',
                                'bulletList',
                                'orderedList',
                                'redo',
                                'undo',
                            ])
                            ->columnSpanFull(),
                    ])
                    ->collapsible(),

                Forms\Components\Section::make('Status')
                    ->schema([
                        Forms\Components\Toggle::make('is_active')
                            ->label('Template Aktif')
                            ->default(true)
                            ->inline(false),
                    ]),

                Forms\Components\Hidden::make('created_by')
                    ->default(Auth::id()),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nama_template')
                    ->label('Nama Template')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('kode_template')
                    ->label('Kode')
                    ->searchable()
                    ->badge()
                    ->color('info'),

                Tables\Columns\TextColumn::make('jenis')
                    ->label('Jenis')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'surat_masuk' => 'warning',
                        'surat_keluar' => 'success',
                    })
                    ->formatStateUsing(fn (string $state) => str_replace('_', ' ', ucwords($state, '_'))),

                Tables\Columns\TextColumn::make('kategori.nama')
                    ->label('Kategori')
                    ->badge()
                    ->color(fn (TemplateSurat $record) => $record->kategori->color ?? 'gray'),

                Tables\Columns\TextColumn::make('format_nomor')
                    ->label('Format Nomor')
                    ->limit(30),

                Tables\Columns\TextColumn::make('nomor_terakhir')
                    ->label('No. Terakhir')
                    ->badge()
                    ->color('warning'),

                Tables\Columns\IconColumn::make('is_active')
                    ->label('Status')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('jenis')
                    ->options([
                        'surat_masuk' => 'Surat Masuk',
                        'surat_keluar' => 'Surat Keluar',
                    ]),

                Tables\Filters\SelectFilter::make('kategori_id')
                    ->label('Kategori')
                    ->relationship('kategori', 'nama')
                    ->searchable()
                    ->preload(),

                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Status')
                    ->placeholder('Semua')
                    ->trueLabel('Aktif')
                    ->falseLabel('Tidak Aktif'),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
                
                Tables\Actions\Action::make('reset_nomor')
                    ->label('Reset Nomor')
                    ->icon('heroicon-o-arrow-path')
                    ->color('warning')
                    ->requiresConfirmation()
                    ->action(fn (TemplateSurat $record) => $record->update(['nomor_terakhir' => 0]))
                    ->successNotificationTitle('Nomor berhasil direset'),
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
            'index' => Pages\ListTemplateSurats::route('/'),
            'create' => Pages\CreateTemplateSurat::route('/create'),
            'edit' => Pages\EditTemplateSurat::route('/{record}/edit'),
        ];
    }

    private static function getRomanMonth(int $month): string
    {
        $map = [
            1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV', 5 => 'V', 6 => 'VI',
            7 => 'VII', 8 => 'VIII', 9 => 'IX', 10 => 'X', 11 => 'XI', 12 => 'XII'
        ];
        
        return $map[$month] ?? 'I';
    }
}