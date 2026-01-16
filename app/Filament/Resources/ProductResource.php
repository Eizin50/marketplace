<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductResource\Pages;
use App\Models\Product;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static ?string $navigationIcon = 'heroicon-o-tag';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Tabs::make('Tabs')
                    ->tabs([
                        // PESTAÑA 1: DATOS
                        Forms\Components\Tabs\Tab::make('Información General')
                            ->schema([
                                Forms\Components\TextInput::make('name')
                                    ->label('Nombre del Producto')
                                    ->required()
                                    ->maxLength(255),

                                Forms\Components\Select::make('store_id')
                                    ->label('Tienda')
                                    ->relationship('store', 'name')
                                    ->required()
                                    ->searchable()
                                    ->preload(),

                                Forms\Components\Select::make('category_id')
                                    ->label('Categoría')
                                    ->relationship('category', 'name')
                                    ->searchable()
                                    ->preload(),

                                Forms\Components\TextInput::make('price')
                                    ->label('Precio')
                                    ->numeric()
                                    ->prefix('$')
                                    ->required(),

                                Forms\Components\TextInput::make('stock')
                                    ->label('Stock')
                                    ->numeric()
                                    ->default(0),

                                Forms\Components\Textarea::make('description')
                                    ->label('Descripción')
                                    ->columnSpanFull(),
                            ])->columns(2),

                        // PESTAÑA 2: GALERÍA COMPLETA
                        Forms\Components\Tabs\Tab::make('Galería de Imágenes')
                            ->schema([
                                // 1. FOTO PRINCIPAL (Tabla products, columna image)
                                Forms\Components\Section::make('Foto de Portada')
                                    ->description('Esta es la imagen principal que se verá en el listado.')
                                    ->schema([
                                        Forms\Components\FileUpload::make('image')
                                            ->label('Imagen Principal')
                                            ->image()
                                            ->directory('products')
                                            ->visibility('public')
                                            ->imageEditor(),
                                    ]),

                                // 2. GALERÍA ADICIONAL (Tabla product_images, columna path)
                                Forms\Components\Section::make('Fotos Adicionales')
                                    ->description('Sube aquí el resto de fotos del producto.')
                                    ->schema([
                                        Forms\Components\Repeater::make('images')
                                            ->relationship('images') // Relación en el modelo Product
                                            ->schema([
                                                Forms\Components\FileUpload::make('path') // Coincide con tu modelo ProductImage
                                                    ->label('Seleccionar Imagen')
                                                    ->image()
                                                    ->directory('products/gallery')
                                                    ->visibility('public')
                                                    ->required()
                                                    ->downloadable()
                                                    ->openable(),
                                            ])
                                            ->grid(3) // Muestra 3 fotos por fila para que se vea como galería
                                            ->reorderableWithButtons() // Permite cambiar el orden
                                            ->addActionLabel('Añadir otra foto a la galería')
                                            ->collapsible(),
                                    ]),
                            ]),
                    ])->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')->sortable(),
                
                Tables\Columns\ImageColumn::make('image')
                    ->label('Portada')
                    ->circular(),

                Tables\Columns\TextColumn::make('name')
                    ->label('Producto')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('store.name')
                    ->label('Tienda'),

                Tables\Columns\TextColumn::make('price')
                    ->money('usd')
                    ->sortable(),

                Tables\Columns\TextColumn::make('stock')
                    ->label('Stock'),
            ])
            ->filters([])
            ->actions([
                Tables\Actions\EditAction::make(),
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
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'edit' => Pages\EditProduct::route('/{record}/edit'),
        ];
    }
}