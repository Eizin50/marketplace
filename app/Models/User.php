<?php

namespace App\Models;

use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable implements FilamentUser
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function canAccessPanel(Panel $panel): bool
    {
        return $this->isAdmin() && $this->is_active;
    }

    /**
     * --- RELACIONES EXISTENTES ---
     */

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function vendorProfile(): HasOne
    {
        return $this->hasOne(VendorProfile::class);
    }

    public function store(): HasOne
    {
        return $this->hasOne(Store::class, 'user_id');
    }

    public function cartItems(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    /**
     * --- RELACIONES NUEVAS (SOPORTE Y DISPUTAS) ---
     */

    // Tickets de soporte abiertos por este usuario
    public function supportTickets(): HasMany
    {
        return $this->hasMany(SupportTicket::class);
    }

    // Disputas iniciadas por este usuario
    public function disputes(): HasMany
    {
        return $this->hasMany(Dispute::class, 'complainant_id');
    }

    // Tickets o disputas asignadas a este usuario (si es admin/empleado)
    public function assignedTickets(): HasMany
    {
        return $this->hasMany(SupportTicket::class, 'assigned_to');
    }

    public function assignedDisputes(): HasMany
    {
        return $this->hasMany(Dispute::class, 'moderator_id');
    }

    /**
     * --- FUNCIONES DE ROL ---
     */

    public function isSuperAdmin(): bool
    {
        return $this->role === 'superadmin';
    }

    public function isAdmin(): bool
    {
        return in_array($this->role, ['admin', 'superadmin', 'employee']); // Añadido employee por si escalas
    }
}