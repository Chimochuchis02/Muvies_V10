<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Producto extends Model
{
    //
    protected $table = 'productos';

    protected $fillable = ['titulo', 'tipo', 'precio', 'stock', 'descripcion', 'imagen', 'condicion'];

    public function song(): HasOne
    {
        return $this->hasOne(Song::class, 'id_productos');
    }

    public function movie(): HasOne
    {
        return $this->hasOne(Movie::class, 'id_productos');
    }

    public function comentarios(): HasMany
    {
        return $this->hasMany(Comentario::class);
    }
}
