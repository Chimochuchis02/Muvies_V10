<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Song;
use App\Models\Producto;
use App\Models\Genero;
use Illuminate\Support\Facades\DB;

class SongController extends Controller
{

    public function create()
    {
        $generos = Genero::whereIn('tipo', ['cancion', 'ambos'])->get();
        return view('canciones', compact('generos'));
    }

    public function index()
    {
        $songs = Song::whereHas('producto', function ($query) {
            $query->where('activo', 1);
        })->with('producto')->paginate(10);

        return view('canciones_vista', compact('songs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required|string|min:4|max:80',
            'precio' => 'required|numeric|min:0',
            'stock' => 'required|numeric|min:0',
            'descripcion' => 'required|string|min:5|max:500',
            'id_generos' => 'required',
            'duracion' => 'required|string|min:2',
            'fecha_lanzamiento' => 'required|date|after_or_equal:1900-01-01',
            'artista' => 'required|string|min:3|max:60',
            'imagen' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'audio_demo' => 'required|mimes:mp3,wav|max:10240',
            'condicion' => 'required|string|in:nuevo,usado',
        ], [
            'titulo.required' => 'El título es obligatorio.',
            'precio.required' => 'El precio es obligatorio.',
            'precio.numeric' => 'El precio debe ser un número.',
            'stock.required' => 'El stock es obligatorio.',
            'descripcion.required' => 'La descripción es obligatoria.',
            'id_generos.required' => 'Debes seleccionar un género.',
            'duracion.required' => 'La duración es obligatoria.',
            'fecha_lanzamiento.required' => 'La fecha de lanzamiento es obligatoria.',
            'artista.required' => 'El artista es obligatorio.',
            'imagen.required' => 'La imagen de portada es obligatoria.',
            'imagen.image' => 'El archivo debe ser una imagen.',
            'audio_demo.required' => 'El audio demo es obligatorio.',
            'condicion.required' => 'La condición es obligatoria.',
        ]);

        $pathImagen = null;

        if ($request->hasFile('imagen')) {
            // Se guarda en el disco 'images' (public/images)
            $pathImagen = $request->file('imagen')->store('/', 'images');
        }

        $pathAudio = null;
        if ($request->hasFile('audio_demo')) {
            // Se guarda en el disco 'demos' (public/audios)
            $pathAudio = $request->file('audio_demo')->store('/', 'demos');
        }

        DB::transaction(function () use ($request, $pathImagen, $pathAudio) {
            $producto = Producto::create([
                'titulo' => $request->titulo,
                'tipo' => 'cancion',
                'precio' => $request->precio,
                'stock' => $request->stock,
                'descripcion' => $request->descripcion,
                'imagen' => $pathImagen,
                'condicion' => $request->condicion
            ]);
            $producto->song()->create([
                'id_generos' => $request->id_generos,
                'duracion' => $request->duracion,
                'fecha_lanzamiento' => $request->fecha_lanzamiento,
                'artista' => $request->artista,
                'audio_demo' => $pathAudio
            ]);
        });

        return back()->with('success', '¡Canción creada correctamente!');
    }

    public function edit($id)
    {
        $song = Song::with('producto', 'genero')->findOrFail($id);
        $generos = Genero::whereIn('tipo', ['cancion'])->get();
        return view('canciones_editar', compact('song', 'generos'));
    }

    public function update(Request $request, $id)
    {
        $song = Song::findOrFail($id);
        $producto = $song->producto;

        $request->validate([
            'titulo' => 'required|string|min:4|max:80',
            'precio' => 'required|numeric|min:0',
            'stock' => 'required|numeric|min:0',
            'id_generos' => 'required',
            'artista' => 'required|string|min:3|max:60',
            'condicion' => 'required|string|in:nuevo,usado',
            'imagen' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'audio_demo' => 'nullable|mimes:mp3,wav|max:10240',
        ], [
            'titulo.required' => 'El título es obligatorio.',
            'precio.required' => 'El precio es obligatorio.',
            'stock.required' => 'El stock es obligatorio.',
            'id_generos.required' => 'El género es obligatorio.',
            'artista.required' => 'El artista es obligatorio.',
            'condicion.required' => 'La condición es obligatoria.',
            'imagen.image' => 'El archivo debe ser una imagen.',
            'audio_demo.mimes' => 'El audio debe ser formato mp3 o wav.',
        ]);

        // Actualizar datos básicos del Producto
        $producto->update([
            'titulo' => $request->titulo,
            'precio' => $request->precio,
            'stock' => $request->stock,
            'condicion' => $request->condicion,
        ]);

        // Si subió imagen nueva, se cambia
        if ($request->hasFile('imagen')) {
            $pathImagen = $request->file('imagen')->store('/', 'images');
            $producto->update(['imagen' => $pathImagen]);
        }

        // Actualizar datos de la Canción
        $song->update([
            'artista' => $request->artista,
            'id_generos' => $request->id_generos,
        ]);

        // Si subió audio nuevo
        if ($request->hasFile('audio_demo')) {
            $pathAudio = $request->file('audio_demo')->store('/', 'demos');
            $song->update(['audio_demo' => $pathAudio]);
        }

        return redirect()->route('songs.index')->with('success', '¡Canción actualizada con éxito!');
    }

    public function destroy($id)
    {
        $cancion = Song::findOrFail($id);
        // Si está activa (1), la desactiva (0). Si está desactivada (0), la activa (1).
        $cancion->activo = $cancion->activo == 1 ? 0 : 1;
        $cancion->save();

        $mensaje = $cancion->activo ? '¡Canción habilitada correctamente!' : '¡Canción deshabilitada correctamente!';
        return back()->with('success', $mensaje);
    }
}
