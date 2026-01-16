<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Badge extends Model
{
    protected $fillable = ['name', 'image_path', 'min_sales', 'priority'];

    // Estos son los únicos 4 nombres que el sistema reconocerá
    public const TYPES = [
        'bronce' => 'Bronce',
        'plata' => 'Plata',
        'oro' => 'Oro',
        'diamante' => 'Diamante',
    ];
}