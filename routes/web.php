<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use \App\Models\Producto;
use \App\Models\Genero;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\CarritoController;
use App\Http\Controllers\GeneroController;
use App\Http\Controllers\SongController;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ComentarioController;

Route::get('/', function () {
    $previewProducts = Producto::where('activo', 1)->inRandomOrder()->take(4)->get();
    return view('welcome', compact('previewProducts'));
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/admin/panel', function () {
    return view('dashboard_admin');
})->middleware(['auth', 'admin'])->name('admin.panel');

Route::get('/dashboard', function () {
    $products = Producto::with(['movie', 'song'])->get();
    $generos = Genero::where('activo', 1)->get();
    return view('dashboard', compact('products', 'generos'));
})->middleware(['auth'])->name('dashboard');

Route::get('/productos', [ProductController::class, 'index'])->name('producto.index');

Route::post('/comentarios', [ComentarioController::class, 'store'])->name('comentarios.store')->middleware('auth');

Route::get('/admin/comentarios', [ComentarioController::class, 'index'])
    ->name('Comentaries_admin')
    ->middleware(['auth', 'admin']);

Route::delete('/admin/comentarios/{id}', [ComentarioController::class, 'destroy'])
    ->name('comentarios.destroy')
    ->middleware(['auth', 'admin']);

Route::get('/product/{type}/{id}', function ($type, $id) {
    $product = Producto::with(['movie', 'song'])->findOrFail($id);
    return view('product-details', ['tipo' => $type, 'id' => $id], compact('product'));
})->middleware(['auth'])->name('product.details');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth'])->group(function () {
    Route::post('/favoritos/toggle/{producto}', [FavoriteController::class, 'toggle'])->name('favoritos.toggle');
    Route::get('/mis-favoritos', [FavoriteController::class, 'index'])->name('favorites.index');
});

Route::middleware(['auth'])->group(function () {
    Route::post('/carrito/agregar', [CarritoController::class, 'add'])->name('carrito.add');
    Route::get('/mi-carrito', [CarritoController::class, 'show'])->name('carrito.show');
    Route::post('/carrito/confirmar', [CarritoController::class, 'confirmarCompra'])->name('carrito.confirmar');
    Route::delete('/carrito/eliminar/{producto}', [CarritoController::class, 'remove'])->name('carrito.remove');
    Route::post('/carrito/update', [CarritoController::class, 'updateQuantity'])->name('carrito.update');
});

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/generos', [GeneroController::class, 'index'])->name('generos.index');
    Route::get('/generos/crear', [GeneroController::class, 'create'])->name('generos.create');
    Route::post('/generos', [GeneroController::class, 'store'])->name('generos.store');
    Route::get('/generos/{id}/editar', [GeneroController::class, 'edit'])->name('generos.edit');
    Route::put('/generos/{id}', [GeneroController::class, 'update'])->name('generos.update');
    Route::patch('/generos/Desactivar/Activar/{id}', [GeneroController::class, 'destroy'])->name('generos.destroy');
});

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/canciones', [SongController::class, 'index'])->name('songs.index');
    Route::get('/canciones/crear', [SongController::class, 'create'])->name('songs.create');
    Route::post('/canciones', [SongController::class, 'store'])->name('songs.store');
    Route::get('/canciones/{id}/editar', [SongController::class, 'edit'])->name('songs.edit');
    Route::put('/canciones/{id}', [SongController::class, 'update'])->name('songs.update');
    Route::patch('/canciones/desactivar/{id}', [SongController::class, 'destroy'])->name('songs.destroy');
});

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/peliculas', [MovieController::class, 'index'])->name('movies.index');
    Route::get('/peliculas/crear', [MovieController::class, 'create'])->name('movies.create');
    Route::post('/peliculas', [MovieController::class, 'store'])->name('movies.store');
    Route::get('/peliculas/{id}/editar', [MovieController::class, 'edit'])->name('movies.edit');
    Route::put('/peliculas/{id}', [MovieController::class, 'update'])->name('movies.update');
    Route::patch('/peliculas/desactivar/{id}', [MovieController::class, 'destroy'])->name('movies.destroy');
});

require __DIR__ . '/auth.php';
