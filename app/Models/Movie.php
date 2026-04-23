<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Movie extends Model
{
    protected $table = 'movies';

    protected $fillable = ['id_productos', 'activo', 'director', 'id_generos', 'fecha_lanzamiento', 'duracion', 'video_demo'];

    public function genero(): BelongsTo
    {
        return $this->belongsTo(Genero::class, 'id_generos');
    }

    public function producto(): BelongsTo
    {
        return $this->belongsTo(Producto::class, 'id_productos');
    }
}
