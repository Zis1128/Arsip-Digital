<?php

namespace App\Filament\Resources;

use App\Filament\Resources\KategoriArsipResource\Pages;
use App\Models\KategoriArsip;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class KategoriArsipResource extends Resource
{
    protected static ?string $model = KategoriArsip::class;

    protected static ?string $navigationIcon = 'heroicon-o-folder';

    protected static ?string $navigationLabel = 'Kategori Arsip';

    protected static ?string $navigationGroup = 'Master Data';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Kategori')
                    ->schema([
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('kode')
                                    ->label('Kode Kategori')
                                    ->required()
                                    ->unique(ignoreRecord: true)
                                    ->maxLength(10)
                                    ->placeholder('Contoh: ADM, KEU, AKD')
                                    ->columnSpan(1),

                                Forms\Components\TextInput::make('nama')
                                    ->label('Nama Kategori')
                                    ->required()
                                    ->maxLength(255)
                                    ->placeholder('Contoh: Administrasi Umum')
                                    ->columnSpan(1),
                            ]),

                        Forms\Components\Textarea::make('deskripsi')
                            ->label('Deskripsi')
                            ->rows(3)
                            ->columnSpanFull(),

                        Forms\Components\Grid::make(3)
                            ->schema([
                                Forms\Components\TextInput::make('icon')
                                    ->label('Icon (Heroicon)')
                                    ->placeholder('heroicon-o-document-text')
                                    ->helperText('Gunakan heroicon dari heroicons.com'),

                                Forms\Components\ColorPicker::make('color')
                                    ->label('Warna')
                                    ->default('#3b82f6'),

                                Forms\Components\Toggle::make('is_active')
                                    ->label('Aktif')
                                    ->default(true)
                                    ->inline(false),
                            ]),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('kode')
                    ->label('Kode')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color(fn (KategoriArsip $record) => $record->color),

                Tables\Columns\TextColumn::make('nama')
                    ->label('Nama Kategori')
                    ->searchable()
                    ->sortable()
                    ->description(fn (KategoriArsip $record) => $record->deskripsi),

                Tables\Columns\IconColumn::make('is_active')
                    ->label('Status')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger'),

                Tables\Columns\TextColumn::make('surat_masuks_count')
                    ->label('Surat Masuk')
                    ->counts('suratMasuks')
                    ->badge()
                    ->color('info'),

                Tables\Columns\TextColumn::make('surat_keluars_count')
                    ->label('Surat Keluar')
                    ->counts('suratKeluars')
                    ->badge()
                    ->color('success'),

                Tables\Columns\TextColumn::make('arsip_dokumens_count')
                    ->label('Arsip Dokumen')
                    ->counts('arsipDokumens')
                    ->badge()
                    ->color('warning'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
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
            'index' => Pages\ListKategoriArsips::route('/'),
            'create' => Pages\CreateKategoriArsip::route('/create'),
            'edit' => Pages\EditKategoriArsip::route('/{record}/edit'),
        ];
    }
}