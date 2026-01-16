<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 
        'product_id', 
        'order_id', 
        'rating', 
        'comment'
    ];

    /**
     * Relación: Una reseña pertenece a un usuario (autor).
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relación: Una reseña pertenece a un producto.
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}