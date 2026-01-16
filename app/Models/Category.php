<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;

    /**
     * Atributos asignables masivamente.
     * Sincronizados con las columnas reales de tu tabla 'categories'.
     */
    protected $fillable = [
        'name',
        'slug',
        'description', // Añadido: existe en tu SQL
        'image',       // Corregido: en tu SQL es 'image', no 'icon'
        'is_active',   // Añadido: existe en tu SQL
    ];

    /**
     * Conversión de tipos.
     */
    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Relación: Una categoría tiene muchos productos.
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}