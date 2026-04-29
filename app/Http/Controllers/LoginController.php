<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }
    
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'login' => 'required|string',
            'password' => 'required|string',
        ]);
        
        $field = filter_var($request->login, FILTER_VALIDATE_EMAIL) ? 'Email' : 'username';
        
        if (Auth::attempt([$field => $request->login, 'password' => $request->password])) {
            $request->session()->regenerate();
            
            $user = Auth::user();
            $rol = $user->roles->first()->NombreRol ?? 'Cliente';
            
            if ($rol === 'Vendedor') {
                return redirect()->intended('/vendedor/productos');
            }
            
            return redirect()->intended('/productos');
        }
        
        return back()->withErrors([
            'login' => 'Las credenciales no coinciden.',
        ]);
    }
    
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}