<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'productos';
    public $timestamps = false;

    protected $fillable = [
        'nombre',
        'sku',
        'categoria',
        'precio',
        'stock',
        'activo',
        'fecha_registro',
    ];

    protected $casts = [
        'precio' => 'decimal:2',
        'activo' => 'boolean',
        'fecha_registro' => 'datetime',
    ];
}
