<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Producto;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    
    public function favorites()
    {
        return $this->belongsToMany(Producto::class, 'favorites', 'user_id', 'productos_id');
    }

    public function carrito_relacion()
    {
        // Un usuario tiene UN solo carrito. El segundo parámetro es la llave en la tabla carritos.
        return $this->hasOne(Carrito::class, 'id_user');
    }

    public function comentarios()
    {
        return $this->hasMany(Comentario::class);
    }
}
