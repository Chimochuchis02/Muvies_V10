<?php

namespace App\Http\Controllers;
use App\Models\Producto;
use Illuminate\Http\Request;
use \App\Models\Genero;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Producto::query();

        if ($request->has('search')) {
            $query->where('titulo', 'LIKE', '%' . $request->search . '%');
        }

        $generos = Genero::all();

        $products = $query->get();
        return view('dashboard', compact('products', 'generos'));
    }
}
