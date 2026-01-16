<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'store_id',
        'category_id',
        'name',
        'slug',
        'description',
        'image', // Nombre unificado
        'price',
        'stock',
        'is_featured',
    ];

    // Relación: Un producto tiene muchas imágenes en la galería.
    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }

    // NUEVA RELACIÓN: Carritos.
    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }

    // NUEVA RELACIÓN: Reseñas.
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    // Relación para el Banner Inteligente: Conecta con los artículos de las órdenes
    public function order_items()
    {
        return $this->hasMany(OrderItem::class);
    }

    // Relación: El producto pertenece a una tienda
    public function store()
    {
        return $this->belongsTo(Store::class);
    }

    // Relación: El producto pertenece a una categoría
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}