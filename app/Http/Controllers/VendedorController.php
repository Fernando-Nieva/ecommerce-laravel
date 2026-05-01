<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Categoria;
use App\Models\PersonaRol;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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
            'persona_rol_idPersonaRol' => 7,
        ]);

        return redirect('/productos')->with('success', 'Producto creado exitosamente');
    }

    // Mostrar productos del vendedor logueado
    public function misProductos()
    {
        $user = Auth::user();
        $personaRol = PersonaRol::where('persona_idPersona', $user->idPersona)->first();
        
        $productos = Producto::where('persona_rol_idPersonaRol', $personaRol->idPersonaRol)->get();
        $categorias = Categoria::all();
        
        return view('vendedor.mis-productos', compact('productos', 'categorias'));
    }

    // Mostrar formulario de edición
    public function editarProducto($id)
    {
        $user = Auth::user();
        $personaRol = PersonaRol::where('persona_idPersona', $user->idPersona)->first();
        
        $producto = Producto::where('idProducto', $id)
                            ->where('persona_rol_idPersonaRol', $personaRol->idPersonaRol)
                            ->firstOrFail();
        
        $categorias = Categoria::all();
        
        return view('vendedor.editar-producto', compact('producto', 'categorias'));
    }

    // Actualizar producto
    public function actualizarProducto(Request $request, $id)
    {
        $user = Auth::user();
        $personaRol = PersonaRol::where('persona_idPersona', $user->idPersona)->first();
        
        $producto = Producto::where('idProducto', $id)
                            ->where('persona_rol_idPersonaRol', $personaRol->idPersonaRol)
                            ->firstOrFail();
        
        $request->validate([
            'idCategoria' => 'required|exists:categoria,idCategoria',
            'NombreProducto' => 'required|string|max:100',
            'Precio' => 'required|numeric|min:0',
            'Stock' => 'required|integer|min:0',
        ]);
        
        $producto->update([
            'idCategoria' => $request->idCategoria,
            'NombreProducto' => $request->NombreProducto,
            'Descripcion' => $request->Descripcion,
            'Precio' => $request->Precio,
            'Stock' => $request->Stock,
        ]);
        
        return redirect('/vendedor/mis-productos')->with('success', 'Producto actualizado correctamente');
    }

    // Eliminar producto
    public function eliminarProducto($id)
    {
        $user = Auth::user();
        $personaRol = PersonaRol::where('persona_idPersona', $user->idPersona)->first();
        
        $producto = Producto::where('idProducto', $id)
                            ->where('persona_rol_idPersonaRol', $personaRol->idPersonaRol)
                            ->firstOrFail();
        
        $producto->delete();
        
        return redirect('/vendedor/mis-productos')->with('success', 'Producto eliminado correctamente');
    }
}