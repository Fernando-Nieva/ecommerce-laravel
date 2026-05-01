<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Categoria;
use App\Models\PersonaRol;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProveedorController extends Controller
{
    // Mostrar todos los productos (proveedor ve todo el inventario)
    public function misProductos()
    {
        $productos = Producto::with('categoria')->get();
        $categorias = Categoria::all();
        
        return view('proveedor.mis-productos', compact('productos', 'categorias'));
    }
    
    // Mostrar formulario para cargar producto
    public function crearProducto()
    {
        $categorias = Categoria::all();
        return view('proveedor.producto', compact('categorias'));
    }
    
    // Guardar producto
    public function guardarProducto(Request $request)
    {
        $user = Auth::user();
        $personaRol = PersonaRol::where('persona_idPersona', $user->idPersona)->first();
        
        $request->validate([
            'idCategoria' => 'required|exists:categoria,idCategoria',
            'NombreProducto' => 'required|string|max:100',
            'Precio' => 'required|numeric|min:0',
            'Stock' => 'required|integer|min:0',
        ]);
        
        Producto::create([
            'idCategoria' => $request->idCategoria,
            'NombreProducto' => $request->NombreProducto,
            'Descripcion' => $request->Descripcion,
            'Precio' => $request->Precio,
            'Stock' => $request->Stock,
            'persona_rol_idPersonaRol' => $personaRol->idPersonaRol,
        ]);
        
        return redirect('/proveedor/mis-productos')->with('success', 'Producto creado exitosamente');
    }
    
    // Mostrar formulario de edición (cualquier producto)
    public function editarProducto($id)
    {
        $producto = Producto::findOrFail($id);
        $categorias = Categoria::all();
        
        return view('proveedor.editar-producto', compact('producto', 'categorias'));
    }
    
    // Actualizar producto (cualquier producto)
    public function actualizarProducto(Request $request, $id)
    {
        $producto = Producto::findOrFail($id);
        
        $request->validate([
            'idCategoria' => 'required|exists:categoria,idCategoria',
            'NombreProducto' => 'required|string|max:100',
            'Precio' => 'required|numeric|min:0',
            'Stock' => 'required|integer|min:0',
        ]);
        
        $producto->update($request->only(['idCategoria', 'NombreProducto', 'Descripcion', 'Precio', 'Stock']));
        
        return redirect('/proveedor/mis-productos')->with('success', 'Producto actualizado correctamente');
    }
}