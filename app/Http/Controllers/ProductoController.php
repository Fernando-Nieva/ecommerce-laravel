<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    public function index()
    {
        try {
            $productos = Producto::all();
            return view('productos', compact('productos'));
        } catch (\Exception $e) {
            return view('error', ['mensaje' => 'Base de datos no disponible']);
        }
    }


    
}