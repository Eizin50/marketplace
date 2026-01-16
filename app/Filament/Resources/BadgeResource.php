<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BadgeResource\Pages;
use App\Models\Badge;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;

class BadgeResource extends Resource
{
    //protected static ?string $model = Badge::class;
    protected static ?string $pluralModelLabel = 'Insignias';
    
    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';
    protected static ?string $navigationGroup = 'Administración';
    protected static ?string $navigationLabel = 'Insignias de Mérito';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Configuración de Nivel Clicker')
                    ->description('Selecciona el rango y sube la imagen correspondiente.')
                    ->schema([
                        // Reemplazado TextInput por Select para evitar errores de escritura
                        Select::make('name')
                            ->label('Categoría de Insignia')
                            ->options([
                                'bronce' => 'Bronce',
                                'plata' => 'Plata',
                                'oro' => 'Oro',
                                'diamante' => 'Diamante',
                            ])
                            ->required()
                            ->unique(ignoreRecord: true) // No permite repetir "Oro" si ya existe
                            ->native(false),
                        
                        Select::make('priority')
                            ->label('Prioridad (Jerarquía)')
                            ->options([
                                1 => '1 - Bronce (Bajo)',
                                2 => '2 - Plata',
                                3 => '3 - Oro',
                                4 => '4 - Diamante (Máximo)',
                            ])
                            ->required()
                            ->native(false),

                        TextInput::make('min_sales')
                            ->label('Ventas Requeridas')
                            ->numeric()
                            ->required()
                            ->prefix('Ventas:')
                            ->helperText('Mínimo de ventas completadas para mostrar esta medalla'),

                        FileUpload::make('image_path')
                            ->label('Imagen PNG')
                            ->image()
                            ->directory('badges')
                            ->visibility('public')
                            ->preserveFilenames() // Mantiene el nombre original de tu archivo
                            ->required()
                            ->columnSpanFull(),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image_path')
                    ->label('Miniatura')
                    ->circular(),
                TextColumn::make('name')
                    ->label('Nivel')
                    ->formatStateUsing(fn (string $state): string => ucfirst($state)) // Pone la primera letra en mayúscula
                    ->sortable(),
                TextColumn::make('min_sales')
                    ->label('Ventas Requeridas')
                    ->badge()
                    ->color('success'),
                TextColumn::make('priority')
                    ->label('Orden de Rango')
                    ->sortable(),
            ])
            ->filters([])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBadges::route('/'),
            'create' => Pages\CreateBadge::route('/create'),
            'edit' => Pages\EditBadge::route('/{record}/edit'),
        ];
    }

    // LÓGICA DE BLOQUEO: Deshabilita el botón de crear si ya existen las 4 insignias
    public static function canCreate(): bool
    {
        return Badge::count() < 4;
    }
}