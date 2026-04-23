<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;


class Genero extends Model
{
    //
    protected $table = 'generos';

    protected $fillable = ['nombre_genero', 'tipo', 'activo'];


    public function songs(): HasMany
    {
        return $this->hasMany(Song::class, 'id_generos');
    }

    public function movies(): HasMany
    {
        return $this->hasMany(Movie::class, 'id_generos');
    }
}
