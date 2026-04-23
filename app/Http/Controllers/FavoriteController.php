<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto;

class FavoriteController extends Controller
{
    public function index()
    {
        $favorites = auth()->user()->favorites()->where('activo', 1)->get();
        return view('favoritos', compact('favorites'));
    }

    public function toggle(Producto $producto)
    {
        auth()->user()->favorites()->toggle($producto->id);

        return back()->with('success', 'Tu lista de favoritos ha sido actualizada.');
    }
}
