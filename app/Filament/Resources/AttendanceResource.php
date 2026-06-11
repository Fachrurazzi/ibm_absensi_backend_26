<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AttendanceResource\Pages;
use App\Models\Attendance;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Tabs;
use Illuminate\Database\Eloquent\Builder;

class AttendanceResource extends Resource
{
    protected static ?string $model = Attendance::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-check';

    protected static ?string $navigationLabel = 'Riwayat Absensi';

    protected static ?string $modelLabel = 'Absensi';
    protected static ?string $pluralModelLabel = 'Absensi';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // Kolom Kiri: Informasi Utama Pegawai & Tanggal
                Grid::make(1)->schema([
                    Section::make('Informasi Karyawan & Penempatan')
                        ->schema([
                            Forms\Components\Select::make('user_id')
                                ->label('Nama Karyawan')
                                ->relationship('user', 'name')
                                ->searchable()
                                ->preload()
                                ->required(),

                            Forms\Components\Select::make('company_id')
                                ->label('Lokasi Kantor Cabang')
                                ->relationship('company', 'name')
                                ->searchable()
                                ->preload()
                                ->required(),

                            Forms\Components\DatePicker::make('date')
                                ->label('Tanggal Absen')
                                ->required(),
                        ]),
                ])->columnSpan(1),

                // Kolom Kanan: Detail Waktu & Lokasi menggunakan Tabs (Masuk vs Pulang)
                Grid::make(1)->schema([
                    Tabs::make('Detail Log Absensi')
                        ->tabs([
                            // Tab 1: Absen Masuk (Clock In)
                            Tabs\Tab::make('Absen Masuk')
                                ->icon('heroicon-m-arrow-left-on-rectangle')
                                ->schema([
                                    Grid::make(2)->schema([
                                        Forms\Components\TimePicker::make('time_in')
                                            ->label('Jam Masuk')
                                            ->seconds(false)
                                            ->required(),

                                        Forms\Components\TextInput::make('latlon_in')
                                            ->label('Koordinat Masuk (Lat, Long)')
                                            ->placeholder('Contoh: -3.3166, 114.5901')
                                            ->required(),
                                    ]),

                                    Forms\Components\FileUpload::make('image_in')
                                        ->label('Foto Selfie Masuk')
                                        ->image()
                                        ->disk('public')
                                        ->directory('attendance-snaps')
                                        ->imageEditor(),
                                ]),

                            // Tab 2: Absen Pulang (Clock Out)
                            Tabs\Tab::make('Absen Pulang')
                                ->icon('heroicon-m-arrow-right-on-rectangle')
                                ->schema([
                                    Grid::make(2)->schema([
                                        Forms\Components\TimePicker::make('time_out')
                                            ->label('Jam Pulang')
                                            ->seconds(false),

                                        Forms\Components\TextInput::make('latlon_out')
                                            ->label('Koordinat Pulang (Lat, Long)')
                                            ->placeholder('Contoh: -3.3166, 114.5901'),
                                    ]),

                                    Forms\Components\FileUpload::make('image_out')
                                        ->label('Foto Selfie Pulang')
                                        ->image()
                                        ->disk('public')
                                        ->directory('attendance-snaps')
                                        ->imageEditor(),
                                ]),
                        ]),
                ])->columnSpan(2),
            ])->columns(3);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Nama Karyawan')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('company.name')
                    ->label('Cabang')
                    ->badge()
                    ->color('warning')
                    ->sortable(),

                Tables\Columns\TextColumn::make('date')
                    ->label('Tanggal')
                    ->date('d M Y')
                    ->sortable(),

                // Kelompok Kolom Masuk (Clock In)
                Tables\Columns\TextColumn::make('time_in')
                    ->label('Jam Masuk')
                    ->time('H:i')
                    ->badge()
                    ->color('success')
                    ->alignCenter(),

                Tables\Columns\ImageColumn::make('image_in')
                    ->label('Foto Masuk')
                    ->circular()
                    ->alignCenter(),

                Tables\Columns\TextColumn::make('latlon_in')
                    ->label('GPS Masuk')
                    ->icon('heroicon-m-map-pin')
                    ->color('info')
                    ->description(fn($state) => $state)
                    ->formatStateUsing(fn() => 'Lihat Peta')
                    ->url(fn($state) => "https://www.google.com/maps/search/?api=1&query={$state}", true)
                    ->toggleable(isToggledHiddenByDefault: true),

                // Kelompok Kolom Pulang (Clock Out)
                Tables\Columns\TextColumn::make('time_out')
                    ->label('Jam Pulang')
                    ->time('H:i')
                    ->badge()
                    ->color(fn($state) => $state ? 'danger' : 'gray')
                    ->placeholder('--:--')
                    ->alignCenter(),

                Tables\Columns\ImageColumn::make('image_out')
                    ->label('Foto Pulang')
                    ->circular()
                    ->alignCenter(),

                Tables\Columns\TextColumn::make('latlon_out')
                    ->label('GPS Pulang')
                    ->icon('heroicon-m-map-pin')
                    ->color('info')
                    ->description(fn($state) => $state)
                    ->formatStateUsing(fn() => 'Lihat Peta')
                    ->url(fn($state) => $state ? "https://www.google.com/maps/search/?api=1&query={$state}" : null, true)
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('date', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('company_id')
                    ->label('Filter Cabang')
                    ->relationship('company', 'name'),

                Tables\Filters\Filter::make('date')
                    ->form([
                        Forms\Components\DatePicker::make('from')->label('Dari Tanggal'),
                        Forms\Components\DatePicker::make('until')->label('Sampai Tanggal'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when($data['from'], fn(Builder $query, $date) => $query->whereDate('date', '>=', $date))
                            ->when($data['until'], fn(Builder $query, $date) => $query->whereDate('date', '<=', $date));
                    })
            ])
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

    // --- RELASI HALAMAN (DIWAJIBKAN OLEH FILAMENT) ---
    public static function getRelations(): array
    {
        return [];
    }

    // --- BAGIAN UTAMA PENYEBAB ERROR ROUTE TIDAK DEFINED JIKA HILANG ---
    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAttendances::route('/'),
            'create' => Pages\CreateAttendance::route('/create'),
            'edit' => Pages\EditAttendance::route('/{record}/edit'),
        ];
    }
}
