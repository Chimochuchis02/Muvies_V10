<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Movie;
use App\Models\Producto;
use App\Models\Genero;
use Illuminate\Support\Facades\DB;

class MovieController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $movies = Movie::whereHas('producto', function ($query) {
            $query->where('activo', 1);
        })->with('producto')->paginate(10);

        return view('peliculas_vista', compact('movies'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $generos = Genero::whereIn('tipo', ['pelicula'])->get();
        return view('peliculas', compact('generos'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required|string|min:1|max:90',
            'precio' => 'required|numeric|min:0',
            'stock' => 'required|numeric|min:0',
            'descripcion' => 'required|string|min:5|max:500',
            'id_generos' => 'required',
            'duracion' => 'required|string|min:2',
            'fecha_lanzamiento' => 'required|date|after_or_equal:1900-01-01',
            'director' => 'required|string|min:3|max:60',
            'imagen' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'video_demo' => 'required|mimes:mp4,mov|max:50240',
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
            'director.required' => 'El director es obligatorio.',
            'imagen.required' => 'La imagen de portada es obligatoria.',
            'imagen.image' => 'El archivo debe ser una imagen.',
            'video_demo.required' => 'El video del trailer es obligatorio.',
            'condicion.required' => 'La condición es obligatoria.',
        ]);

        $pathImagen = null;

        if ($request->hasFile('imagen')) {
            // Se guarda en storage/app/public/portadas
            $pathImagen = $request->file('imagen')->store('/', 'images');
        }

        $pathVideo = null;
        if ($request->hasFile('video_demo')) {
            // Se guarda el tráiler en el disco especializado
            $pathVideo = $request->file('video_demo')->store('/', 'trailers');
        }

        DB::transaction(function () use ($request, $pathImagen, $pathVideo) {
            $producto = Producto::create([
                'titulo' => $request->titulo,
                'tipo' => 'pelicula',
                'precio' => $request->precio,
                'stock' => $request->stock,
                'descripcion' => $request->descripcion,
                'imagen' => $pathImagen,
                'condicion' => $request->condicion,
            ]);

            $producto->movie()->create([
                'id_generos' => $request->id_generos,
                'director' => $request->director,
                'fecha_lanzamiento' => $request->fecha_lanzamiento,
                'video_demo' => $pathVideo,
                'duracion' => $request->duracion,
            ]);
        });

        return back()->with('success', '¡Película y Tráiler guardados!');
    }

    public function edit($id)
    {
        $movie = Movie::with('producto', 'genero')->findOrFail($id);
        $generos = Genero::whereIn('tipo', ['pelicula'])->get();
        return view('peliculas_editar', compact('movie', 'generos'));
    }

    public function update(Request $request, $id)
    {
        $movie = Movie::findOrFail($id);
        $producto = $movie->producto;

        $request->validate([
            'titulo' => 'required|string|min:1|max:65',
            'precio' => 'required|numeric|min:0',
            'stock' => 'required|numeric|min:0',
            'id_generos' => 'required',
            'director' => 'required|string|min:3|max:60',
            'condicion' => 'required|string|in:nuevo,usado',
            'imagen' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'video_demo' => 'nullable|mimes:mp4,mov|max:50240',
        ], [
            'titulo.required' => 'El título es obligatorio.',
            'precio.required' => 'El precio es obligatorio.',
            'stock.required' => 'El stock es obligatorio.',
            'id_generos.required' => 'El género es obligatorio.',
            'director.required' => 'El director es obligatorio.',
            'condicion.required' => 'La condición es obligatoria.',
            'imagen.image' => 'El archivo debe ser una imagen.',
            'video_demo.mimes' => 'El video debe ser formato mp4 o mov.',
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

        // Actualizar datos de la Pelicula
        $movie->update([
            'director' => $request->director,
            'id_generos' => $request->id_generos,
        ]);

        // Si subió video nuevo
        if ($request->hasFile('video_demo')) {
            $pathvideo = $request->file('video_demo')->store('/', 'trailers');
            $movie->update(['video_demo' => $pathvideo]);
        }

        return redirect()->route('movies.index')->with('success', '¡Película actualizada!');
    }

    public function destroy($id)
    {
        $pelicula = Movie::findOrFail($id);

        // Si está activa (1), la desactiva (0). Si está desactivada (0), la activa (1).
        $pelicula->activo = $pelicula->activo == 1 ? 0 : 1;
        $pelicula->save();

        $mensaje = $pelicula->activo ? '¡Película habilitada correctamente!' : '¡Película deshabilitada correctamente!';
        return back()->with('success', $mensaje);
    }
}
