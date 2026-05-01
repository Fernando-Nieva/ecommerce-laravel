<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\PersonaRol;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class RegistroController extends Controller
{
    // Mostrar formulario de registro
    public function showRegistro()
    {
        return view('auth.registro');
    }
    
    // Procesar registro
    public function registro(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:100',
            'apellido' => 'required|string|max:100',
            'email' => 'required|email|unique:persona,Email',
            'username' => 'required|string|max:100|unique:persona,username',
            'password' => 'required|string|min:6|confirmed',
            'telefono' => 'required|string|max:20',
        ]);
        
        // Crear usuario en tabla persona
        $user = User::create([
            'Nombre' => $request->nombre,
            'Apellido' => $request->apellido,
            'Email' => $request->email,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'Telefono' => $request->telefono,
            'idTipoPersona' => 1, // Cliente
            'condicion_fiscal_id_condicion_fiscal' => 1, // Consumidor Final
            'Estado' => 'activo'
        ]);
        
        // Asignar rol Cliente (idRol = 1)
        PersonaRol::create([
            'Estado' => 'activo',
            'persona_idPersona' => $user->idPersona,
            'rol_idRol' => 1
        ]);
        
        // Iniciar sesión automáticamente
        Auth::login($user);
        
        return redirect('/productos')->with('success', '¡Registro exitoso! Bienvenido.');
    }
}