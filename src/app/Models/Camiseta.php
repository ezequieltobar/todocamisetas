<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Camiseta extends Model
{
    protected $fillable = [
        'titulo',
        'club',
        'pais',
        'tipo',
        'color',
        'precio',
        'precio_oferta',
        'detalles',
        'codigo_producto',
    ];

    protected $casts = [
        'precio'        => 'float',
        'precio_oferta' => 'float',
    ];

    public function tallas()
    {
        return $this->hasMany(CamisetaTalla::class);
    }
}
