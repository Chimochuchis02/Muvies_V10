<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Song extends Model
{
    protected $table = 'songs';

    protected $fillable = ['id_generos', 'activo', 'duracion', 'fecha_lanzamiento', 'artista', 'audio_demo'];

    public function genero(): BelongsTo
    {
        return $this->belongsTo(Genero::class, 'id_generos');
    }

    public function producto(): BelongsTo
    {
        return $this->belongsTo(Producto::class, 'id_productos');
    }
}
