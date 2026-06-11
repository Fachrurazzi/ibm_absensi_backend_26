<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LeaveResource\Pages;
use App\Models\Leave;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Grid;
use Illuminate\Database\Eloquent\Builder; // 🌟 TAMBAHKAN INI JUGA UNTUK FILTER TABLE

class LeaveResource extends Resource
{   
    protected static ?string $model = Leave::class;

    // Mengganti icon dengan dokumen/surat izin yang sesuai
    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $navigationLabel = 'Pengajuan Izin / Cuti';

    protected static ?string $modelLabel = 'Izin & Cuti';
    protected static ?string $pluralModelLabel = 'Izin & Cuti';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // Kolom Kiri: Detail Karyawan & Alasan (Span 2)
                Grid::make(1)->schema([
                    Section::make('Detail Pengajuan Izin')
                        ->schema([
                            Forms\Components\Select::make('user_id')
                                ->label('Nama Karyawan')
                                ->relationship('user', 'name')
                                ->searchable()
                                ->preload()
                                ->required(),

                            Forms\Components\DatePicker::make('date_leave')
                                ->label('Tanggal Izin / Cuti')
                                ->required(),

                            Forms\Components\Textarea::make('reason')
                                ->label('Alasan / Keterangan')
                                ->placeholder('Tuliskan alasan detail ketidakhadiran...')
                                ->required()
                                ->rows(4)
                                ->maxLength(255),
                        ]),
                ])->columnSpan(2),

                // Kolom Kanan: Bukti Dokumen & Persetujuan (Span 1)
                Grid::make(1)->schema([
                    Section::make('Verifikasi & Bukti')
                        ->schema([
                            Forms\Components\FileUpload::make('image')
                                ->label('Foto Surat Dokter / Bukti')
                                ->image()
                                ->disk('public')
                                ->directory('leave-attachments')
                                ->imageEditor(),

                            // Dipasang Toggle dengan label interaktif untuk persetujuan
                            Forms\Components\Toggle::make('is_approved')
                                ->label('Setujui Pengajuan Izin')
                                ->helperText('Aktifkan jika mengizinkan karyawan ini tidak hadir')
                                ->onIcon('heroicon-m-check')
                                ->offIcon('heroicon-m-x-mark')
                                ->required(),
                        ]),
                ])->columnSpan(1),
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

                Tables\Columns\TextColumn::make('date_leave')
                    ->label('Tanggal Izin')
                    ->date('d M Y')
                    ->sortable(),

                Tables\Columns\TextColumn::make('reason')
                    ->label('Alasan')
                    ->limit(40) // Memotong teks panjang di tabel agar tetap rapi
                    ->searchable(),

                Tables\Columns\ImageColumn::make('image')
                    ->label('Lampiran Bukti')
                    ->square()
                    ->alignCenter(),

                // Mengubah bentuk centang kaku menjadi Badge Status berwarna cerah
                Tables\Columns\TextColumn::make('is_approved')
                    ->label('Status Persetujuan')
                    ->badge()
                    ->formatStateUsing(fn(bool $state): string => $state ? 'Disetujui' : 'Menunggu / Ditolak')
                    ->color(fn(bool $state): string => $state ? 'success' : 'danger')
                    ->alignCenter()
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Tanggal Diajukan')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('date_leave', 'desc') // Mengutamakan tanggal cuti terdekat/terbaru di atas
            ->filters([
                // Filter cepat untuk melihat siapa saja yang statusnya belum disetujui
                Tables\Filters\TernaryFilter::make('is_approved')
                    ->label('Status Persetujuan')
                    ->boolean()
                    ->trueLabel('Hanya yang Disetujui')
                    ->falseLabel('Hanya yang Belum Disetujui/Ditolak'),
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

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListLeaves::route('/'),
            'create' => Pages\CreateLeave::route('/create'),
            'edit' => Pages\EditLeave::route('/{record}/edit'),
        ];
    }
}
