<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id',
        'product_id',
        'quantity',
        'price'
    ];

    // Relación: Este item pertenece a una orden
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    // Relación: Este item es un producto específico
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}