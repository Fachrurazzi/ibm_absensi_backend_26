<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DepartmentResource\Pages;
use App\Models\Department;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Grid;

class DepartmentResource extends Resource
{
    protected static ?string $model = Department::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-group';

    protected static ?string $navigationLabel = 'Manajemen Departemen';

    protected static ?string $modelLabel = 'Departemen';
    protected static ?string $pluralModelLabel = 'Departemen';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Detail Departemen')
                    ->description('Tentukan nama departemen dan alokasikan ke cabang perusahaan yang sesuai.')
                    ->schema([
                        Grid::make(2)->schema([
                            Forms\Components\Select::make('company_id')
                                ->label('Penempatan Perusahaan/Cabang')
                                ->relationship('company', 'name')
                                ->preload()
                                ->searchable()
                                ->required(),

                            Forms\Components\TextInput::make('name')
                                ->label('Nama Departemen')
                                ->placeholder('Contoh: IT, HRD, Keuangan, Operasional')
                                ->required()
                                ->maxLength(255),
                        ]),
                    ])
            ])->columns(1);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama Departemen')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('company.name')
                    ->label('Lokasi Cabang')
                    ->badge()
                    ->color('warning')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('users_count')
                    ->label('Jumlah Staff')
                    ->counts('users')
                    ->badge()
                    ->color('info')
                    ->alignCenter(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('company_id')
                    ->label('Filter Berdasarkan Perusahaan')
                    ->relationship('company', 'name')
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

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListDepartments::route('/'),
            'create' => Pages\CreateDepartment::route('/create'),
            'edit' => Pages\EditDepartment::route('/{record}/edit'),
        ];
    }
}
