<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Genero;

class GeneroController extends Controller
{
    public function create()
    {
        return view('genero');
    }

    public function index()
    {
        $generos = Genero::paginate(10);
        return view('generos_vistas', compact('generos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre_genero' => 'required|unique:generos|max:255|min:3',
            'tipo' => 'required|in:pelicula,cancion'
        ], [
            'nombre_genero.required' => 'El nombre del género es obligatorio.',
            'nombre_genero.unique' => 'Este género ya existe.',
            'nombre_genero.min' => 'El nombre debe tener al menos 3 caracteres.',
            'tipo.required' => 'El tipo de género es obligatorio.',
            'tipo.in' => 'El tipo seleccionado no es válido.'
        ]);

        Genero::create($request->all());

        return back()->with('success', '¡Género creado correctamente!');
    }

    public function edit($id)
    {
        $genero = Genero::findOrFail($id);
        return view('generos_editar', compact('genero'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'nombre_genero' => 'required|string|max:50|unique:generos,nombre_genero,' . $id,
            'tipo' => 'required|in:pelicula,cancion',
        ], [
            'nombre_genero.required' => 'El nombre del género es obligatorio.',
            'nombre_genero.unique' => 'Ya existe un género con este nombre.',
            'nombre_genero.max' => 'El nombre no debe exceder los 50 caracteres.',
            'tipo.required' => 'El tipo de género es obligatorio.',
            'tipo.in' => 'El tipo seleccionado no es válido.'
        ]);

        $genero = Genero::findOrFail($id);
        $genero->update($request->all());

        return redirect()->route('generos.index')->with('success', '¡Género actualizado con éxito!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $genero = Genero::findOrFail($id);

        $conteoPeliculas = $genero->movies()->count();
        $conteoCanciones = $genero->songs()->count();

        if ($conteoPeliculas > 0 || $conteoCanciones > 0) {
            return back()->with('error', "No se puede eliminar el género '{$genero->nombre_genero}' porque tiene registros asociados.");
        }

        $genero->activo = $genero->activo == 1 ? 0 : 1;
        $genero->save();

        $mensaje = $genero->activo ? "El género '{$genero->nombre_genero}' ha sido habilitado." : "El género '{$genero->nombre_genero}' ha sido deshabilitado.";
        return back()->with('success', $mensaje);
    }


}
