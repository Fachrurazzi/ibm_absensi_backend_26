<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Hash;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Grid;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    protected static ?string $navigationLabel = 'Manajemen User';

    protected static ?string $modelLabel = 'User';
    protected static ?string $pluralModelLabel = 'User';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // Kiri: Autentikasi & Akun
                Section::make('Informasi Autentikasi')
                    ->description('Kelola email, password, dan hak akses utama user.')
                    ->schema([
                        Grid::make(2)->schema([
                            Forms\Components\TextInput::make('name')
                                ->label('Nama Lengkap')
                                ->required()
                                ->maxLength(255),

                            Forms\Components\TextInput::make('email')
                                ->label('Alamat Email')
                                ->email()
                                ->required()
                                ->unique(ignoreRecord: true)
                                ->maxLength(255),
                        ]),

                        // Single Role Dropdown
                        Forms\Components\Select::make('roles')
                            ->label('Hak Akses (Role)')
                            ->relationship('roles', 'name')
                            ->preload()
                            ->searchable()
                            ->required(),

                        Forms\Components\TextInput::make('password')
                            ->label('Password')
                            ->password()
                            ->required(fn(string $operation): bool => $operation === 'create')
                            ->dehydrated(fn($state) => filled($state))
                            ->dehydrateStateUsing(fn($state) => Hash::make($state))
                            ->maxLength(255),
                    ])->columnSpan(2),

                // Kanan: Penempatan Organisasi & Biometrik Wajah
                Section::make('Penempatan & Data Wajah')
                    ->description('Atur lokasi kerja, departemen, dan data verifikasi wajah.')
                    ->schema([
                        Forms\Components\Select::make('company_id')
                            ->label('Perusahaan/Cabang')
                            ->relationship('company', 'name')
                            ->live() // Otomatis trigger reload data opsi di bawahnya
                            ->preload()
                            ->searchable()
                            ->required(),

                        Forms\Components\Select::make('department_id')
                            ->label('Departemen')
                            ->options(function (Get $get) {
                                $companyId = $get('company_id');
                                if (! $companyId) {
                                    return \App\Models\Department::pluck('name', 'id');
                                }
                                return \App\Models\Department::where('company_id', $companyId)->pluck('name', 'id');
                            })
                            ->searchable()
                            ->preload()
                            ->required(),

                        Forms\Components\Select::make('position_id')
                            ->label('Jabatan')
                            ->relationship('position', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),

                        Forms\Components\TextInput::make('phone')
                            ->label('Nomor Telepon')
                            ->tel()
                            ->maxLength(20),

                        Forms\Components\Textarea::make('address')
                            ->label('Alamat Lengkap')
                            ->rows(2),

                        Forms\Components\FileUpload::make('image_url')
                            ->label('Foto Pendaftaran Wajah')
                            ->image()
                            ->disk('public')
                            ->directory('face-targets')
                            ->imageEditor()
                            ->required(fn(string $operation): bool => $operation === 'create'),

                        Forms\Components\Textarea::make('face_embedding')
                            ->label('Vektor Wajah (Embedding)')
                            ->disabled()
                            ->placeholder('Akan terisi otomatis melalui sistem API Face Recognition.')
                            ->rows(2),
                    ])->columnSpan(1),
            ])->columns(3);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image_url')
                    ->label('Foto Wajah')
                    ->circular(),

                Tables\Columns\TextColumn::make('name')
                    ->label('Nama')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('email')
                    ->label('Email')
                    ->searchable(),

                Tables\Columns\TextColumn::make('company.name')
                    ->label('Perusahaan/Cabang')
                    ->badge()
                    ->color('warning')
                    ->sortable(),

                Tables\Columns\TextColumn::make('department.name')
                    ->label('Departemen')
                    ->sortable(),

                Tables\Columns\TextColumn::make('position.name')
                    ->label('Jabatan')
                    ->sortable(),

                Tables\Columns\TextColumn::make('roles.name')
                    ->label('Role')
                    ->badge()
                    ->color('success')
                    ->searchable(),

                Tables\Columns\TextColumn::make('phone')
                    ->label('Telepon')
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Terdaftar')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('company_id')
                    ->label('Filter Perusahaan')
                    ->relationship('company', 'name'),
                Tables\Filters\SelectFilter::make('department_id')
                    ->label('Filter Departemen')
                    ->relationship('department', 'name'),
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
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
