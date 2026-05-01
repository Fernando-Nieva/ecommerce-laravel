<?php


namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\PersonaRol;
use App\Models\Rol;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    // Verificar que sea administrador
  private function esAdmin()
{
    $user = Auth::user();
    $rol = $user->roles->first()->NombreRol ?? '';
    return $rol === 'Administrador';
}
    
    // Panel principal
    public function index()
    {
        if (!$this->esAdmin()) {
            abort(403, 'No autorizado');
        }
        
        $usuarios = User::with('roles')->get();
        $roles = Rol::all();
        
        return view('admin.index', compact('usuarios', 'roles'));
        
    }
    
    // Cambiar rol de un usuario
    public function cambiarRol(Request $request, $id)
    {
        if (!$this->esAdmin()) {
            abort(403, 'No autorizado');
        }
        
        $request->validate([
            'rol_id' => 'required|exists:rol,idRol'
        ]);
        
        $personaRol = PersonaRol::where('persona_idPersona', $id)->first();
        
        if ($personaRol) {
            $personaRol->rol_idRol = $request->rol_id;
            $personaRol->save();
        }
        
        return redirect('/admin')->with('success', 'Rol actualizado correctamente');
    }
    public function usuarios()
{
    if (!$this->esAdmin()) {
        abort(403, 'No autorizado');
    }
    
    $usuarios = User::with('roles')->get();
    
    return view('admin.usuarios', compact('usuarios'));
}
    // Ver todas las ventas
    public function ventas()
    {
        if (!$this->esAdmin()) {
            abort(403, 'No autorizado');
        }
        
        $ventas = \App\Models\Venta::with('pedido.persona')->get();
        
        return view('admin.ventas', compact('ventas'));
    }
}