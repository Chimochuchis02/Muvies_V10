<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Comentario;
use App\Models\Producto;

class ComentarioController extends Controller
{
    public function index()
    {
        $comentarios = Comentario::with(['user', 'producto'])->latest()->paginate(10);
        return view('Comentaries_admin', compact('comentarios'));
    }

    public function destroy($id)
    {
        $comentario = Comentario::findOrFail($id);
        $comentario->delete();

        return back()->with('success', 'Comentario eliminado correctamente.');
    }

    public function store(Request $request)
    {
        $request->validate([
            'contenido' => 'required|min:5',
            'producto_id' => 'required|exists:productos,id',
            'calificacion' => 'required|integer|min:1|max:5',
        ]);

        Comentario::create([
            'contenido' => $request->contenido,
            'producto_id' => $request->producto_id,
            'user_id' => auth()->id(), // El ID del usuario que tiene la sesión iniciada
            'calificacion' => $request->calificacion,
        ]);

        return back()->with('success', '¡Gracias por tu comentario!');
    }
}
