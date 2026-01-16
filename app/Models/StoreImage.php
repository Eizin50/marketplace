<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StoreImage extends Model
{
    use HasFactory;

    /**
     * Atributos asignables.
     * path: la ruta de la imagen en el servidor.
     * type: para diferenciar si es foto del local, de bodega, etc.
     */
    protected $fillable = [
        'store_id',
        'path',
        'type'
    ];

    /**
     * Relación: Cada imagen pertenece a una tienda específica.
     */
    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }
}