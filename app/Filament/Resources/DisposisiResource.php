<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DisposisiResource\Pages;
use App\Models\Disposisi;
use App\Models\SuratMasuk;
use App\Exports\DisposisiExport;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

class DisposisiResource extends Resource
{
    protected static ?string $model = Disposisi::class;

    protected static ?string $navigationIcon = 'heroicon-o-arrow-right-circle';

    protected static ?string $navigationLabel = 'Disposisi';

    protected static ?string $navigationGroup = 'Surat & Disposisi';

    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Disposisi')
                ->schema([
                    Forms\Components\Select::make('surat_masuk_id')
                        ->label('Surat Masuk')
                        ->relationship('suratMasuk', 'nomor_agenda')
                        ->required()
                        ->searchable()
                        ->preload()
                        ->getOptionLabelFromRecordUsing(fn (SuratMasuk $record) => "{$record->nomor_agenda} - {$record->perihal}")
                        ->default(fn () => request()->query('surat_masuk_id'))
                        ->disabled(fn () => request()->has('surat_masuk_id'))
                        ->dehydrated()
                        ->columnSpanFull(),

                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\Select::make('dari_user_id')
                                    ->label('Dari')
                                    ->relationship('dariUser', 'name')
                                    ->default(Auth::id())
                                    ->required()
                                    ->searchable()
                                    ->preload(),

                                Forms\Components\Select::make('kepada_user_id')
                                    ->label('Kepada')
                                    ->relationship('kepada', 'name')
                                    ->required()
                                    ->searchable()
                                    ->preload(),
                            ]),

                        Forms\Components\DatePicker::make('tanggal_disposisi')
                            ->label('Tanggal Disposisi')
                            ->required()
                            ->default(now())
                            ->native(false),

                        Forms\Components\Textarea::make('isi_disposisi')
                            ->label('Isi Disposisi')
                            ->required()
                            ->rows(4)
                            ->placeholder('Tuliskan instruksi disposisi...')
                            ->columnSpanFull(),

                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\Select::make('sifat')
                                    ->label('Sifat')
                                    ->options([
                                        'biasa' => 'Biasa',
                                        'penting' => 'Penting',
                                        'segera' => 'Segera',
                                    ])
                                    ->default('biasa')
                                    ->required(),

                                Forms\Components\Select::make('status')
                                    ->label('Status')
                                    ->options([
                                        'pending' => 'Pending',
                                        'dibaca' => 'Dibaca',
                                        'diproses' => 'Diproses',
                                        'selesai' => 'Selesai',
                                    ])
                                    ->default('pending')
                                    ->required(),
                            ]),

                        Forms\Components\Textarea::make('catatan')
                            ->label('Catatan')
                            ->rows(2)
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('tanggal_disposisi')
                    ->label('Tanggal')
                    ->date('d M Y')
                    ->sortable(),

                Tables\Columns\TextColumn::make('suratMasuk.nomor_agenda')
                    ->label('No. Agenda Surat')
                    ->searchable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('suratMasuk.perihal')
                    ->label('Perihal Surat')
                    ->searchable()
                    ->limit(40)
                    ->tooltip(fn (Disposisi $record) => $record->suratMasuk->perihal),

                Tables\Columns\TextColumn::make('dariUser.name')
                    ->label('Dari')
                    ->searchable(),

                Tables\Columns\TextColumn::make('kepada.name')
                    ->label('Kepada')
                    ->searchable(),

                Tables\Columns\TextColumn::make('isi_disposisi')
                    ->label('Isi Disposisi')
                    ->limit(50)
                    ->tooltip(fn (Disposisi $record) => $record->isi_disposisi),

                Tables\Columns\TextColumn::make('sifat')
                    ->label('Sifat')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'biasa' => 'gray',
                        'penting' => 'warning',
                        'segera' => 'danger',
                    })
                    ->formatStateUsing(fn (string $state) => ucfirst($state)),

                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'gray',
                        'dibaca' => 'info',
                        'diproses' => 'warning',
                        'selesai' => 'success',
                    })
                    ->formatStateUsing(fn (string $state) => ucfirst($state)),

                Tables\Columns\TextColumn::make('dibaca_at')
                    ->label('Dibaca')
                    ->dateTime('d M Y H:i')
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('selesai_at')
                    ->label('Selesai')
                    ->dateTime('d M Y H:i')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('sifat')
                    ->options([
                        'biasa' => 'Biasa',
                        'penting' => 'Penting',
                        'segera' => 'Segera',
                    ]),

                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'dibaca' => 'Dibaca',
                        'diproses' => 'Diproses',
                        'selesai' => 'Selesai',
                    ]),

                Tables\Filters\SelectFilter::make('kepada_user_id')
                    ->label('Kepada')
                    ->relationship('kepada', 'name')
                    ->searchable()
                    ->preload(),

                Tables\Filters\Filter::make('tanggal_disposisi')
                    ->form([
                        Forms\Components\DatePicker::make('dari'),
                        Forms\Components\DatePicker::make('sampai'),
                    ])
                    ->query(function ($query, array $data) {
                        return $query
                            ->when($data['dari'], fn ($q) => $q->whereDate('tanggal_disposisi', '>=', $data['dari']))
                            ->when($data['sampai'], fn ($q) => $q->whereDate('tanggal_disposisi', '<=', $data['sampai']));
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
            Forms\Components\Select::make('status')
                ->options([
                    'pending' => 'Pending',
                    'dibaca' => 'Dibaca',
                    'diproses' => 'Diproses',
                    'selesai' => 'Selesai',
                ]),
        ])
        ->action(function (array $data) {
            return Excel::download(
                new DisposisiExport($data),
                'disposisi-' . now()->format('Y-m-d') . '.xlsx'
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
            $query = Disposisi::with(['suratMasuk', 'dariUser', 'kepada']);
            
            if (isset($data['dari'])) {
                $query->whereDate('tanggal_disposisi', '>=', $data['dari']);
            }
            
            if (isset($data['sampai'])) {
                $query->whereDate('tanggal_disposisi', '<=', $data['sampai']);
            }
            
            $disposisis = $query->orderBy('tanggal_disposisi', 'desc')->get();
            
            $pdf = Pdf::loadView('pdf.disposisi', [
                'disposisis' => $disposisis,
                'filters' => $data,
            ]);
            
            return response()->streamDownload(function () use ($pdf) {
                echo $pdf->output();
            }, 'disposisi-' . now()->format('Y-m-d') . '.pdf');
        }),
])



            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
                
                Tables\Actions\Action::make('tandai_dibaca')
                    ->label('Tandai Dibaca')
                    ->icon('heroicon-o-eye')
                    ->color('info')
                    ->visible(fn (Disposisi $record) => $record->status === 'pending')
                    ->action(fn (Disposisi $record) => $record->update([
                        'status' => 'dibaca',
                        'dibaca_at' => now(),
                    ]))
                    ->requiresConfirmation(),

                Tables\Actions\Action::make('tandai_selesai')
                    ->label('Tandai Selesai')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn (Disposisi $record) => in_array($record->status, ['dibaca', 'diproses']))
                    ->action(fn (Disposisi $record) => $record->update([
                        'status' => 'selesai',
                        'selesai_at' => now(),
                    ]))
                    ->requiresConfirmation(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('tanggal_disposisi', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListDisposisis::route('/'),
            'create' => Pages\CreateDisposisi::route('/create'),
            'view' => Pages\ViewDisposisi::route('/{record}'),
            'edit' => Pages\EditDisposisi::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::where('kepada_user_id', Auth::id())
            ->where('status', 'pending')
            ->count();
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'danger';
    }
}