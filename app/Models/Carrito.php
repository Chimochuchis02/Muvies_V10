<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Carrito extends Model
{
    //
    protected $table = 'carritos';

    protected $fillable = [
        'id_user'
    ];

    public function productos(): BelongsToMany
    {
        return $this->belongsToMany(Producto::class, 'carrito_producto', 'id_carritos', 'producto_id')
            ->withPivot('cantidad', 'precio')
            ->withTimestamps();
    }
}
