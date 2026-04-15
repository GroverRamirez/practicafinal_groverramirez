<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Categoria;

class WelcomeController extends Controller
{
    public function index()
    {
        return view('welcome', [
            'totalProductos' => Producto::count(),
            'totalCategorias' => Categoria::count(),
        ]);
    }
}
