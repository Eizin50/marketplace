<?php

namespace App\Filament\Resources;

use App\Filament\Resources\StoreResource\Pages;
use App\Models\Store;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class StoreResource extends Resource
{
    protected static ?string $model = Store::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-storefront';
    protected static ?string $navigationGroup = 'Administración';
    protected static ?string $modelLabel = 'Tienda';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Grid::make(3)
                    ->schema([
                        // Columna izquierda: Información y Verificación
                        Forms\Components\Section::make('Información de Registro')
                            ->description('Datos legales y de contacto')
                            ->schema([
                                Forms\Components\TextInput::make('name')
                                    ->label('Nombre de la Tienda')
                                    ->required()
                                    ->live(onBlur: true),

                                Forms\Components\Select::make('user_id')
                                    ->label('Propietario / Usuario responsable')
                                    ->relationship('user', 'name')
                                    ->searchable()
                                    ->preload()
                                    ->required(),

                                Forms\Components\TextInput::make('tax_id')
                                    ->label('Identificación Fiscal (RIF / NIT / DNI)')
                                    ->helperText('Documento para validación legal.'),

                                Forms\Components\Toggle::make('is_active')
                                    ->label('Tienda Verificada y Activa')
                                    ->helperText('Desactiva esta opción si la tienda infringe las reglas o no ha sido validada.')
                                    ->default(true)
                                    ->onColor('success')
                                    ->offColor('danger'),
                            ])->columnSpan(2),

                        // Columna derecha: Logotipo
                        Forms\Components\Section::make('Imagen de Marca')
                            ->schema([
                                Forms\Components\FileUpload::make('logo')
                                    ->label('Logo (Cuadrado)')
                                    ->image()
                                    ->directory('stores/logos')
                                    ->imageEditor(),
                            ])->columnSpan(1),

                        // Banner (Ancho completo abajo)
                        Forms\Components\Section::make('Apariencia del Perfil')
                            ->schema([
                                Forms\Components\FileUpload::make('banner')
                                    ->label('Banner Publicitario (Horizontal)')
                                    ->image()
                                    ->directory('stores/banners')
                                    ->imageEditor()
                                    ->imageEditorAspectRatios(['16:9']),
                                
                                Forms\Components\RichEditor::make('description')
                                    ->label('Descripción de la Tienda')
                                    ->columnSpanFull(),
                            ])->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('logo')
                    ->label('Logo')
                    ->circular(),

                Tables\Columns\TextColumn::make('name')
                    ->label('Tienda')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('user.name')
                    ->label('Dueño')
                    ->description(fn (Store $record): string => $record->user->email)
                    ->sortable(),

                Tables\Columns\TextColumn::make('tax_id')
                    ->label('ID Fiscal')
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\IconColumn::make('is_active')
                    ->label('Estado')
                    ->boolean()
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Desde')
                    ->dateTime('d/m/Y')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Estado de Verificación')
                    ->placeholder('Todas las tiendas')
                    ->trueLabel('Solo Activas/Verificadas')
                    ->falseLabel('Pendientes/Suspendidas'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListStores::route('/'),
            'create' => Pages\CreateStore::route('/create'),
            'edit' => Pages\EditStore::route('/{record}/edit'),
        ];
    }
}