<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Producto;
use App\Models\Carrito;
use Illuminate\Support\Facades\Auth;

class CarritoController extends Controller
{
    public function add(Request $request)
    {
        $user = Auth::user();

        // 1. Buscar o crear el carrito del usuario
        $carrito = Carrito::firstOrCreate(['id_user' => $user->id]);
        $productoId = $request->producto_id;
        $cantidadNueva = $request->cantidad ?? 1;

        $existe = $carrito->productos()->where('producto_id', $productoId)->first();

        if ($existe) {
            $nuevaCantidadTotal = $existe->pivot->cantidad + $cantidadNueva;
            $carrito->productos()->updateExistingPivot($productoId, [
                'cantidad' => $nuevaCantidadTotal
            ]);
        } else {
            $producto = Producto::find($productoId);
            $carrito->productos()->attach($productoId, [
                'cantidad' => $cantidadNueva,
                'precio' => $producto->precio
            ]);
        }

        return back()->with('success', '¡Producto añadido al carrito!');
    }

    public function show()
    {
        $carrito = Auth::user()->carrito_relacion;
        return view('Carrito_vista', compact('carrito'));
    }

    public function confirmarCompra()
    {
        $userId = auth()->id();
        $carrito = Carrito::where('id_user', $userId)->first();

        if (!$carrito || $carrito->productos->isEmpty()) {
            return back()->with('error', 'El carrito está vacío.');
        }

        DB::transaction(function () use ($carrito) {
            foreach ($carrito->productos as $item) {
                // MATEMÁTICAS: Accedo al stock y resto la cantidad que hay en la pivote
                // Uso $item->pivot->cantidad 
                $producto = Producto::find($item->id);

                if ($producto && $producto->stock >= $item->pivot->cantidad) {
                    $producto->decrement('stock', $item->pivot->cantidad);
                }
            }

            // 2. Limpiar la tabla pivote (vaciar el carrito) sin borrar al usuario
            $carrito->productos()->detach();
        });

        return back()->with('success', '¡Compra realizada!');
    }

    public function remove($productoId)
    {
        $user = Auth::user();
        $carrito = $user->carrito_relacion;

        if ($carrito) {
            $carrito->productos()->detach($productoId);
            return back()->with('success', 'Producto eliminado del carrito.');
        }

        return back()->with('error', 'No se pudo encontrar el carrito.');
    }

    public function updateQuantity(Request $request)
    {
        $user = Auth::user();
        $carrito = $user->carrito_relacion;
        $productoId = $request->producto_id;
        $action = $request->action;

        if ($carrito) {
            $existe = $carrito->productos()->where('producto_id', $productoId)->first();
            
            if ($existe) {
                $cantidadActual = $existe->pivot->cantidad;
                $nuevaCantidad = $action === 'increase' ? $cantidadActual + 1 : $cantidadActual - 1;
                
                // Asegurarse de no exceder el stock disponible
                $producto = Producto::find($productoId);
                if ($action === 'increase' && $producto && $nuevaCantidad > $producto->stock) {
                    return back()->with('error', 'No hay suficiente stock disponible.');
                }
                
                if ($nuevaCantidad > 0) {
                    $carrito->productos()->updateExistingPivot($productoId, [
                        'cantidad' => $nuevaCantidad
                    ]);
                } else {
                    $carrito->productos()->detach($productoId);
                }
                
                return back()->with('success', 'Cantidad actualizada.');
            }
        }

        return back()->with('error', 'No se pudo actualizar la cantidad.');
    }
}
