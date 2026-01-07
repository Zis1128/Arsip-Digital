<?php

namespace App\Filament\Resources;

use App\Filament\Resources\EmailSettingResource\Pages;
use App\Models\EmailSetting;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class EmailSettingResource extends Resource
{
    protected static ?string $model = EmailSetting::class;

    protected static ?string $navigationIcon = 'heroicon-o-envelope';

    protected static ?string $navigationLabel = 'Pengaturan Email';

    protected static ?string $navigationGroup = 'Pengaturan';

    protected static ?int $navigationSort = 3;

    protected static ?string $pluralLabel = 'Pengaturan Email';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Pengaturan')
                    ->schema([
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('nama_pengaturan')
                                    ->label('Nama Pengaturan')
                                    ->required()
                                    ->unique(ignoreRecord: true)
                                    ->maxLength(255)
                                    ->placeholder('Email Kepala TU'),

                                Forms\Components\TextInput::make('kode')
                                    ->label('Kode')
                                    ->required()
                                    ->unique(ignoreRecord: true)
                                    ->maxLength(255)
                                    ->placeholder('kepala_tu')
                                    ->helperText('Gunakan underscore, lowercase')
                                    ->regex('/^[a-z0-9_]+$/'),
                            ]),

                        Forms\Components\Textarea::make('deskripsi')
                            ->label('Deskripsi')
                            ->rows(2)
                            ->placeholder('Email untuk notifikasi Kepala Tata Usaha')
                            ->columnSpanFull(),

                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\Select::make('jenis_notifikasi')
                                    ->label('Jenis Notifikasi')
                                    ->options([
                                        'semua' => 'Semua Notifikasi',
                                        'surat_masuk' => 'Surat Masuk Saja',
                                        'surat_keluar' => 'Surat Keluar Saja',
                                        'disposisi' => 'Disposisi Saja',
                                    ])
                                    ->default('semua')
                                    ->required()
                                    ->helperText('Pilih jenis notifikasi yang akan dikirim'),

                                Forms\Components\Toggle::make('is_active')
                                    ->label('Aktif')
                                    ->default(true)
                                    ->inline(false)
                                    ->helperText('Aktifkan untuk menerima email'),
                            ]),
                    ]),

                Forms\Components\Section::make('Alamat Email Tujuan')
                    ->description('Tambahkan satu atau lebih email yang akan menerima notifikasi. Ketik email dan tekan Enter.')
                    ->schema([
                        Forms\Components\TagsInput::make('email_tujuan')
                            ->label('Email Tujuan')
                            ->placeholder('Ketik email dan tekan Enter')
                            ->required()
                            ->helperText('Contoh: kepalatu@smkypi2.sch.id (tekan Enter setelah mengetik)')
                            ->columnSpanFull()
                            ->splitKeys(['Tab', ','])
                            ->rules([
                                'required',
                                'array',
                                'min:1',
                            ])
                            ->live()
                            ->afterStateUpdated(function ($state, callable $set) {
                                // Validate each email
                                if (is_array($state)) {
                                    $validEmails = [];
                                    foreach ($state as $email) {
                                        $email = trim($email);
                                        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                                            $validEmails[] = $email;
                                        }
                                    }
                                    $set('email_tujuan', array_values(array_unique($validEmails)));
                                }
                            }),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nama_pengaturan')
                    ->label('Nama Pengaturan')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('kode')
                    ->label('Kode')
                    ->searchable()
                    ->badge()
                    ->color('info'),

                Tables\Columns\TextColumn::make('email_tujuan')
                    ->label('Email Tujuan')
                    ->formatStateUsing(function ($state) {
                        if (is_array($state)) {
                            $count = count($state);
                            $first = $state[0] ?? '';
                            return $count > 1 ? "{$first} +".($count-1)." lainnya" : $first;
                        }
                        return $state;
                    })
                    ->tooltip(function ($record) {
                        if (is_array($record->email_tujuan)) {
                            return implode("\n", $record->email_tujuan);
                        }
                        return '';
                    }),

                Tables\Columns\TextColumn::make('jenis_notifikasi')
                    ->label('Jenis Notifikasi')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'semua' => 'success',
                        'surat_masuk' => 'info',
                        'surat_keluar' => 'warning',
                        'disposisi' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state) => str_replace('_', ' ', ucwords($state, '_'))),

                Tables\Columns\IconColumn::make('is_active')
                    ->label('Status')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('jenis_notifikasi')
                    ->label('Jenis Notifikasi')
                    ->options([
                        'semua' => 'Semua',
                        'surat_masuk' => 'Surat Masuk',
                        'surat_keluar' => 'Surat Keluar',
                        'disposisi' => 'Disposisi',
                    ]),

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
                
                Tables\Actions\Action::make('test_email')
                    ->label('Test Email')
                    ->icon('heroicon-o-paper-airplane')
                    ->color('info')
                    ->action(function (EmailSetting $record) {
                        // Send test email
                        \Illuminate\Support\Facades\Mail::raw(
                            "Ini adalah test email dari sistem Arsip Digital TU SMKS Islam YPI 2.\n\n" .
                            "Pengaturan: {$record->nama_pengaturan}\n" .
                            "Jenis Notifikasi: {$record->jenis_notifikasi}\n\n" .
                            "Jika Anda menerima email ini, berarti konfigurasi email sudah benar.",
                            function ($message) use ($record) {
                                foreach ($record->email_tujuan as $email) {
                                    $message->to($email);
                                }
                                $message->subject('Test Email - Arsip Digital TU');
                            }
                        );
                    })
                    ->requiresConfirmation()
                    ->modalHeading('Kirim Test Email')
                    ->modalDescription(fn (EmailSetting $record) => 
                        'Email test akan dikirim ke: ' . implode(', ', $record->email_tujuan)
                    )
                    ->successNotificationTitle('Test email berhasil dikirim!'),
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
            'index' => Pages\ListEmailSettings::route('/'),
            'create' => Pages\CreateEmailSetting::route('/create'),
            'edit' => Pages\EditEmailSetting::route('/{record}/edit'),
        ];
    }
}