<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DisputeResource\Pages;
use App\Models\Dispute;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\Tabs;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Grid;
use Filament\Notifications\Notification;

class DisputeResource extends Resource
{
    protected static ?string $model = Dispute::class;

    protected static ?string $navigationIcon = 'heroicon-o-shield-check';
    
    protected static ?string $navigationGroup = 'Gestión Judicial';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Tabs::make('Centro de Mediación e Investigación')
                    ->tabs([
                        Tabs\Tab::make('Mesa de Evidencias')
                            ->icon('heroicon-o-document-text')
                            ->schema([
                                // COMPARATIVA DE PARTES (Denunciante vs Vendedor)
                                Grid::make(2)->schema([
                                    Section::make('Parte A: Denunciante')
                                        ->columnSpan(1)
                                        ->schema([
                                            Placeholder::make('complainant_name')
                                                ->label('Usuario')
                                                ->content(fn($record) => $record->complainant?->name ?? 'N/A'),
                                            Placeholder::make('complainant_email')
                                                ->label('Email de contacto')
                                                ->content(fn($record) => $record->complainant?->email ?? 'N/A'),
                                        ]),
                                    Section::make('Parte B: Vendedor (Tienda)')
                                        ->columnSpan(1)
                                        ->schema([
                                            Placeholder::make('store_name')
                                                ->label('Tienda')
                                                ->content(fn($record) => $record->order?->store?->name ?? 'N/A'),
                                            Placeholder::make('seller_name')
                                                ->label('Propietario')
                                                ->content(fn($record) => $record->order?->store?->user?->name ?? 'N/A'),
                                        ]),
                                ]),

                                Section::make('Información de la Denuncia')
                                    ->schema([
                                        Grid::make(2)->schema([
                                            Placeholder::make('order_id')
                                                ->label('ID de Orden')
                                                ->content(fn($record) => $record ? "#{$record->order_id}" : 'N/A'),
                                            
                                            // CAMBIO: Uso de reason_text para el motivo traducido
                                            Placeholder::make('reason')
                                                ->label('Motivo declarado')
                                                ->content(fn($record) => $record->reason_text ?? '⚠️ No se registró motivo'),
                                        ]),
                                        Placeholder::make('created_at')
                                            ->label('Fecha del Reporte')
                                            ->content(fn($record) => $record && $record->created_at ? $record->created_at->format('d/m/Y H:i') : 'N/A'),
                                        Placeholder::make('description')
                                            ->label('Descripción del problema')
                                            ->content(fn($record) => $record ? $record->description : 'N/A')
                                            ->columnSpanFull(),
                                    ])->columns(2),

                                Section::make('Evidencias Adjuntas')
                                    ->description('Archivos inalterables subidos por las partes para peritaje.')
                                    ->schema([
                                        FileUpload::make('evidence_files')
                                            ->label('Fotos/Videos del caso')
                                            ->multiple()
                                            ->columnSpanFull()
                                            ->disabled() 
                                            ->deletable(false)
                                            ->reorderable(false)
                                            ->downloadable()
                                            ->openable(),
                                    ]),
                            ]),

                        Tabs\Tab::make('Caja Negra (Forense)')
                            ->icon('heroicon-o-magnifying-glass')
                            ->schema([
                                Section::make('Datos del Vendedor (Snapshot)')
                                    ->description('Información técnica capturada al momento del incidente.')
                                    ->schema([
                                        KeyValue::make('snapshot_data')
                                            ->label('Expediente Capturado')
                                            ->keyLabel('Atributo')
                                            ->valueLabel('Valor Registrado')
                                            ->formatStateUsing(fn ($state) => collect($state)->mapWithKeys(function ($item, $key) {
                                                $map = [
                                                    'store_name' => 'Nombre de Tienda',
                                                    'seller_name' => 'Dueño Legal',
                                                    'seller_email' => 'Correo de Tienda',
                                                    'phone' => 'Teléfono de Contacto',
                                                    'address' => 'Dirección Física',
                                                    'ip' => 'IP de la Tienda',
                                                ];
                                                return [$map[$key] ?? $key => $item];
                                            })->toArray()),
                                    ]),
                                
                                Section::make('Rastreo de Conexiones')
                                    ->schema([
                                        Grid::make(2)->schema([
                                            Placeholder::make('reporter_ip')
                                                ->label('IP Denunciante')
                                                ->content(fn($record) => $record->reporter_ip ?? 'N/A'),
                                            Placeholder::make('seller_ip_snapshot')
                                                ->label('IP Vendedor (en snapshot)')
                                                ->content(fn($record) => $record->snapshot_data['ip'] ?? 'N/A'),
                                        ]),
                                        Placeholder::make('reporter_user_agent')
                                            ->label('Agente de Navegación (Denunciante)')
                                            ->content(fn($record) => $record->reporter_user_agent ?? 'N/A')
                                            ->columnSpanFull(),
                                    ]),
                            ]),

                        Tabs\Tab::make('Resolución')
                            ->icon('heroicon-o-check-circle')
                            ->schema([
                                Section::make('Investigación Interna')
                                    ->schema([
                                        Textarea::make('admin_notes')
                                            ->label('Notas de seguimiento judicial')
                                            ->placeholder('Escriba sus hallazgos aquí (Privado)...')
                                            ->rows(5),
                                    ]),
                                
                                Section::make('Acción y Veredicto')
                                    ->schema([
                                        Select::make('status')
                                            ->label('Estado de la Disputa')
                                            ->options([
                                                'pending' => 'Pendiente',
                                                'investigating' => 'En Investigación',
                                                'mediating' => 'En Mediación',
                                                'resolved' => 'Resuelto / Cerrado',
                                            ])
                                            ->required(),
                                        Textarea::make('verdict')
                                            ->label('Veredicto Final (Visible para Cliente y Vendedor)')
                                            ->rows(4),
                                    ]),
                            ]),
                    ])->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')->label('ID')->sortable(),
                Tables\Columns\TextColumn::make('complainant.name')->label('Denunciante')->searchable(),
                
                // CAMBIO: Nueva columna para ver el motivo en la lista principal
                Tables\Columns\TextColumn::make('reason_text')
                    ->label('Motivo')
                    ->color('gray'),

                Tables\Columns\TextColumn::make('order.store.name')->label('Tienda')->searchable(),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'escalated' => 'danger',
                        'pending' => 'warning',
                        'investigating' => 'info',
                        'resolved' => 'success',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('created_at')->label('Fecha')->dateTime('d/m/Y H:i'),
            ])
            ->actions([
                Tables\Actions\Action::make('huella_digital')
                    ->label('Huella')
                    ->icon('heroicon-o-finger-print')
                    ->color('gray')
                    ->modalHeading('Datos de Conexión')
                    ->modalDescription(fn ($record) => "IP Denunciante: {$record->reporter_ip} | Agente: {$record->reporter_user_agent}"),

                Tables\Actions\Action::make('dictar_sancion')
                    ->label('Sancionar')
                    ->icon('heroicon-o-shield-exclamation')
                    ->color('danger')
                    ->form(fn (Dispute $record) => [
                        Select::make('user_id')
                            ->label('¿A quién sancionar?')
                            ->options([
                                $record->complainant_id => "Denunciante: {$record->complainant?->name}",
                                $record->order?->store?->user_id => "Vendedor: {$record->order?->store?->user?->name}",
                            ])
                            ->required(),
                        Select::make('type')
                            ->label('Sanción')
                            ->options([
                                'block' => 'Bloqueo Temporal',
                                'ban' => 'Baneo Permanente',
                            ])->required(),
                        Textarea::make('reason')
                            ->label('Justificación legal')
                            ->required(),
                    ])
                    ->action(function (array $data) {
                        Notification::make()
                            ->title('Sanción Procesada')
                            ->danger()
                            ->send();
                    }),

                Tables\Actions\EditAction::make()->label('Investigar'),
            ])
            ->bulkActions([]); 
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListDisputes::route('/'),
            'create' => Pages\CreateDispute::route('/create'),
            'edit' => Pages\EditDispute::route('/{record}/edit'),
        ];
    }
}