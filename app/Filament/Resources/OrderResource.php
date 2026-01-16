<?php

namespace App\Filament\Resources;

use App\Filament\Resources\OrderResource\Pages;
use App\Models\Order;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-cart';

    // Formulario de edición (Cuando haces clic en Edit)
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Detalles del Pedido')
                    ->schema([
                        Forms\Components\TextInput::make('id')
                            ->label('ID de Orden')
                            ->disabled(),
                        
                        Forms\Components\Select::make('status')
                            ->label('Estado del Pedido')
                            ->options([
                                'pending' => 'Pendiente',
                                'verifying' => 'Verificando Pago',
                                'processing' => 'Procesando/Enviado',
                                'completed' => 'Completado',
                                'cancelled' => 'Cancelado',
                            ])
                            ->required(),
                    ])->columns(2),

                Forms\Components\Section::make('Verificación de Pago')
                    ->schema([
                        Forms\Components\FileUpload::make('payment_proof')
                            ->label('Comprobante de Pago')
                            ->image()
                            ->directory('proofs') // Carpeta en storage/app/public
                            ->visibility('public')
                            ->openable()
                            ->downloadable()
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    // Tabla principal (La lista de órdenes)
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('ID')
                    ->sortable(),

                Tables\Columns\TextColumn::make('user.name')
                    ->label('Cliente')
                    ->searchable(),

                Tables\Columns\TextColumn::make('store.name')
                    ->label('Tienda'),

                Tables\Columns\TextColumn::make('total_amount')
                    ->label('Total')
                    ->money('usd')
                    ->sortable(),

                Tables\Columns\TextColumn::make('status')
                    ->label('Estado')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'gray',
                        'verifying' => 'warning',
                        'processing' => 'info',
                        'completed' => 'success',
                        'cancelled' => 'danger',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Fecha')
                    ->dateTime('d/m/Y H:i A')
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListOrders::route('/'),
            'create' => Pages\CreateOrder::route('/create'),
            'edit' => Pages\EditOrder::route('/{record}/edit'),
        ];
    }
}