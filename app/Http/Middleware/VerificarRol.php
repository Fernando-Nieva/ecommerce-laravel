<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VerificarRol
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  mixed  ...$roles
     * @return mixed
     */
    public function handle(Request $request, Closure $next, ...$roles)
    {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        
        if (!$user) {
            return redirect('/login');
        }
        
        $userRol = $user->roles->first()->NombreRol ?? '';
        
        if (!in_array($userRol, $roles)) {
            abort(403, 'No tienes permiso para acceder a esta página.');
        }
        
        return $next($request);
    }
}