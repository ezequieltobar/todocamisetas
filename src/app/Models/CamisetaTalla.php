<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CamisetaTalla extends Model
{
    protected $fillable = [
        'camiseta_id',
        'talla',
    ];

    // Una talla pertenece a una camiseta
    public function camiseta()
    {
        return $this->belongsTo(Camiseta::class);
    }
}
