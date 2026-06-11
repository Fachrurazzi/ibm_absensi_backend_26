<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CompanyResource\Pages;
use App\Models\Company;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Grid;

class CompanyResource extends Resource
{
    protected static ?string $model = Company::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-office-2';

    protected static ?string $navigationLabel = 'Manajemen Perusahaan';

    protected static ?string $modelLabel = 'Perusahaan';
    protected static ?string $pluralModelLabel = 'Perusahaan';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // Kolom Kiri: Profil Kantor Perusahaan/Cabang
                Section::make('Profil Perusahaan')
                    ->description('Informasi dasar mengenai identitas kantor cabang.')
                    ->schema([
                        Grid::make(2)->schema([
                            Forms\Components\TextInput::make('name')
                                ->label('Nama Perusahaan/Cabang')
                                ->placeholder('Contoh: PT Intiboga Mandiri (Banjarmasin)')
                                ->required()
                                ->maxLength(255),

                            Forms\Components\TextInput::make('email')
                                ->label('Email Kantor')
                                ->placeholder('Contoh: bjm@company.com')
                                ->email()
                                ->required()
                                ->maxLength(255),
                        ]),

                        Forms\Components\Textarea::make('address')
                            ->label('Alamat Lengkap')
                            ->placeholder('Masukkan alamat operasional kantor...')
                            ->required()
                            ->rows(3),
                    ])->columnSpan(2),

                // Kolom Kanan: Parameter Absensi GPS & Jam Kerja
                Section::make('Konfigurasi Absensi & GPS')
                    ->description('Atur titik koordinat lokasi dan jam kerja pegawai.')
                    ->schema([
                        Grid::make(2)->schema([
                            Forms\Components\TextInput::make('latitude')
                                ->label('Latitude')
                                ->placeholder('Contoh: -3.3166')
                                ->required(),

                            Forms\Components\TextInput::make('longitude')
                                ->label('Longitude')
                                ->placeholder('Contoh: 114.5901')
                                ->required(),
                        ]),

                        Forms\Components\TextInput::make('radius_km')
                            ->label('Radius Toleransi Absen')
                            ->placeholder('Contoh: 1')
                            ->suffix('KM')
                            ->required(),

                        Grid::make(2)->schema([
                            Forms\Components\TextInput::make('time_in')
                                ->label('Jam Masuk')
                                ->placeholder('Contoh: 08:00')
                                ->required(),

                            Forms\Components\TextInput::make('time_out')
                                ->label('Jam Pulang')
                                ->placeholder('Contoh: 17:00')
                                ->required(),
                        ]),
                    ])->columnSpan(1),
            ])->columns(3);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama Perusahaan')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('email')
                    ->label('Email')
                    ->searchable(),

                Tables\Columns\TextColumn::make('time_in')
                    ->label('Jam Operasional')
                    ->formatStateUsing(fn($record) => "{$record->time_in} - {$record->time_out}")
                    ->badge()
                    ->color('success'),

                Tables\Columns\TextColumn::make('radius_km')
                    ->label('Radius')
                    ->suffix(' KM')
                    ->alignCenter(),

                Tables\Columns\TextColumn::make('users_count')
                    ->label('Total Karyawan')
                    ->counts('users')
                    ->badge()
                    ->color('info')
                    ->alignCenter(),
            ])
            ->filters([])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCompanies::route('/'),
            'create' => Pages\CreateCompany::route('/create'),
            'edit' => Pages\EditCompany::route('/{record}/edit'),
        ];
    }
}
