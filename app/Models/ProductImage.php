<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductImage extends Model
{
    // Tu tabla no tiene columnas created_at/updated_at
    public $timestamps = false;

    protected $fillable = [
        'product_id', 
        'path'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}