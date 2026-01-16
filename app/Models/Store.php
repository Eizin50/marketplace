<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Store extends Model
{
    use HasFactory;

    /**
     * Atributos que se pueden asignar masivamente.
     * Mantenemos tus originales y añadimos los campos de identidad y verificación.
     */
    protected $fillable = [
        'user_id', 
        'name', 
        'slug', 
        'description', 
        'address',                  // Añadido para ubicación física
        'tax_id',                   
        'balance',                  
        'phone', 
        'payment_instructions', 
        'allows_pickup', 
        'allows_local_delivery', 
        'allows_national_shipping', 
        'logo', 
        'banner',                   
        'is_active',
        'is_verified',              // Añadido para el sello de confianza
        'verification_notes'        // Añadido para feedback administrativo
    ];

    /**
     * Los atributos que deben convertirse a tipos nativos.
     */
    protected $casts = [
        'is_active' => 'boolean',
        'is_verified' => 'boolean', // Añadido
        'allows_pickup' => 'boolean',
        'allows_local_delivery' => 'boolean',
        'allows_national_shipping' => 'boolean',
        'balance' => 'decimal:2',
    ];

    /**
     * LÓGICA DE INSIGNIA AUTOMÁTICA (AliExpress Style)
     * Determina la medalla basada en las ventas (órdenes completadas).
     * Uso: $store->badge
     */
    public function getBadgeAttribute()
    {
        // Contamos solo las órdenes que ya fueron completadas o pagadas
        $salesCount = $this->orders()->whereIn('status', ['completed', 'paid'])->count();

        // Buscamos en la base de datos la insignia que corresponde a este rango
        // Se selecciona la de mayor prioridad que cumpla con el requisito mínimo de ventas
        return \App\Models\Badge::where('min_sales', '<=', $salesCount)
            ->orderBy('priority', 'desc')
            ->first();
    }

    /**
     * CÁLCULO DE REPUTACIÓN REALISTA (Bayesiana)
     * Este atributo virtual evita que vendedores con 1 sola venta tengan 5 estrellas irreales.
     * Uso: $store->rating_realista
     */
    public function getRatingRealistaAttribute()
    {
        $v = $this->reviews()->count(); // Cantidad de votos
        $R = $this->reviews()->avg('rating') ?: 0; // Promedio actual
        
        if ($v === 0) return 0;

        // C = Promedio del sitio (3.5), m = Confianza mínima (5 reseñas)
        $C = 3.5;
        $m = 5;

        $valorBayesiano = ($v / ($v + $m)) * $R + ($m / ($v + $m)) * $C;

        return round($valorBayesiano, 1);
    }

    /**
     * Relación: La tienda pertenece a un usuario (dueño).
     */
    public function user(): BelongsTo
    { 
        return $this->belongsTo(User::class); 
    }

    /**
     * Relación: Una tienda tiene muchos productos.
     */
    public function products(): HasMany
    { 
        return $this->hasMany(Product::class); 
    }

    /**
     * Relación: Una tienda recibe muchas órdenes de compra.
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Relación: Obtiene todas las reseñas de los productos de esta tienda.
     * Útil para calcular la reputación (estrellas) de la tienda.
     */
    public function reviews(): HasManyThrough
    {
        return $this->hasManyThrough(Review::class, Product::class);
    }

    /**
     * Relación: Una tienda puede tener múltiples imágenes de su local o empresa.
     * Esto permite la galería tipo AliExpress que discutimos.
     */
    public function images(): HasMany
    {
        return $this->hasMany(StoreImage::class);
    }
}