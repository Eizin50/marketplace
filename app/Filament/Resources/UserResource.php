<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class UserResource extends Resource
{
    protected static ?string $model = User::class;
    protected static ?string $navigationIcon = 'heroicon-o-users';
    protected static ?string $navigationGroup = 'Administración';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Seguridad y Perfil')
                    ->description('Gestiona las credenciales y el acceso del usuario.')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('Nombre Completo')
                            ->required(),

                        Forms\Components\TextInput::make('email')
                            ->label('Correo Electrónico')
                            ->email()
                            ->required()
                            ->unique(ignoreRecord: true),

                        Forms\Components\TextInput::make('password')
                            ->label('Nueva Contraseña')
                            ->password()
                            ->dehydrated(fn ($state) => filled($state))
                            ->dehydrateStateUsing(fn ($state) => Hash::make($state))
                            ->placeholder('Dejar vacío para no cambiar'),

                        Forms\Components\Select::make('role')
                            ->label('Rol del Usuario')
                            ->options([
                                'superadmin' => 'Super Admin',
                                'admin' => 'Administrador',
                                'seller' => 'Vendedor',
                                'customer' => 'Cliente',
                            ])
                            ->required()
                            ->native(false),

                        Forms\Components\Toggle::make('is_active')
                            ->label('Estado Activo')
                            ->helperText('Si se desactiva, el usuario no podrá entrar al sistema.')
                            ->default(true)
                            ->onColor('success')
                            ->offColor('danger')
                            // Seguridad: No permitir que el admin logueado se desactive a sí mismo
                            ->disabled(fn ($record) => $record && $record->id === Auth::id()),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')->sortable(),
                
                Tables\Columns\TextColumn::make('name')
                    ->label('Nombre')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('email')
                    ->label('Email')
                    ->searchable(),

                Tables\Columns\TextColumn::make('role')
                    ->label('Rol')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'superadmin' => 'danger',
                        'admin' => 'warning',
                        'seller' => 'success',
                        default => 'info',
                    }),

                Tables\Columns\IconColumn::make('is_active')
                    ->label('Estado')
                    ->boolean()
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Miembro desde')
                    ->dateTime('d/m/Y')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('role')
                    ->options([
                        'superadmin' => 'Super Admins',
                        'admin' => 'Administradores',
                        'seller' => 'Vendedores',
                        'customer' => 'Clientes',
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                // ACCIÓN RÁPIDA DE BANEO
                Tables\Actions\Action::make('cambiarEstado')
                    ->label(fn (User $record) => $record->is_active ? 'Banear' : 'Activar')
                    ->icon(fn (User $record) => $record->is_active ? 'heroicon-m-user-minus' : 'heroicon-m-user-plus')
                    ->color(fn (User $record) => $record->is_active ? 'danger' : 'success')
                    ->requiresConfirmation()
                    ->hidden(fn (User $record) => $record->id === Auth::id())
                    ->action(fn (User $record) => $record->update(['is_active' => !$record->is_active])),
            ]);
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