<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['nombre', 'precio', 'stock'];
    
    protected $casts = [
        'precio' => 'decimal:2',
        'stock' => 'integer',
    ];
}
