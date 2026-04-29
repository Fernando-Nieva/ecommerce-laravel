<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Categoria;
use Illuminate\Http\Request;

class VendedorController extends Controller
{
    // Mostrar formulario para cargar producto
    public function crearProducto()
    {
        $categorias = Categoria::all();
        return view('vendedor.producto', compact('categorias'));
    }

    // Guardar el producto en la BD
    public function guardarProducto(Request $request)
    {
        // Validar datos
        $request->validate([
            'idCategoria' => 'required|exists:categoria,idCategoria',
            'NombreProducto' => 'required|string|max:100',
            'Precio' => 'required|numeric|min:0',
            'Stock' => 'required|integer|min:0',
        ]);

        // Crear producto con persona_rol_idPersonaRol = 7 (Carlos vendedor)
        Producto::create([
            'idCategoria' => $request->idCategoria,
            'NombreProducto' => $request->NombreProducto,
            'Descripcion' => $request->Descripcion,
            'Precio' => $request->Precio,
            'Stock' => $request->Stock,
            'persona_rol_idPersonaRol' => 7, // ID de Carlos como vendedor
        ]);

        return redirect('/productos')->with('success', 'Producto creado exitosamente');
    }
}