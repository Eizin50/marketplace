<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Carbon\Carbon;

class Order extends Model
{
    use HasFactory;

    const STATUS_PENDING     = 'pending';    
    const STATUS_VERIFYING   = 'verifying';  
    const STATUS_PROCESSING  = 'processing'; 
    const STATUS_COMPLETED   = 'completed';  
    const STATUS_CANCELLED   = 'cancelled';
    const STATUS_DISPUTED    = 'disputed'; 

    protected $fillable = [
        'user_id',
        'store_id',
        'total_amount',
        'status',
        'shipping_address',
        'contact_phone',
        'payment_proof',
        'proof_submitted_at',
        'shipping_method',
        'seller_confirmed_at',
        'customer_confirmed_at',
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
        'proof_submitted_at' => 'datetime',
        'seller_confirmed_at' => 'datetime',
        'customer_confirmed_at' => 'datetime',
        'created_at' => 'datetime',
    ];

    public function user() { return $this->belongsTo(User::class); }

    public function store() { return $this->belongsTo(Store::class); }

    public function items() { return $this->hasMany(OrderItem::class); }

    public function messages() { return $this->hasMany(OrderMessage::class); }

    /**
     * RELACIÓN CON DISPUTA
     */
    public function dispute(): HasOne
    {
        return $this->hasOne(Dispute::class);
    }

    /**
     * Determina si la orden puede entrar en disputa basándose en el estado,
     * el límite de 5 días y si ya existe una disputa creada.
     */
    public function canBeDisputed(): bool
    {
        // 1. Si ya tiene una disputa creada en la base de datos, NO puede crear otra
        if ($this->dispute()->exists() || $this->status === self::STATUS_DISPUTED) {
            return false;
        }

        // 2. Si la orden está cancelada, no se puede disputar
        if ($this->status === self::STATUS_CANCELLED) {
            return false;
        }

        // 3. Si está completada, verificar que no hayan pasado más de 5 días
        if ($this->status === self::STATUS_COMPLETED) {
            if (!$this->customer_confirmed_at) return false;
            return Carbon::parse($this->customer_confirmed_at)->addDays(5)->isFuture();
        }

        // 4. En estados pendientes/en proceso, se permite disputar
        return true;
    }

    // Chat activo si no está finalizada, cancelada ni en disputa
    public function isChatActive()
    {
        return !in_array($this->status, [self::STATUS_COMPLETED, self::STATUS_CANCELLED, self::STATUS_DISPUTED]);
    }

    public function isVerifying() { return $this->status === self::STATUS_VERIFYING; }
    
    public function isDisputed() { return $this->status === self::STATUS_DISPUTED; }
}