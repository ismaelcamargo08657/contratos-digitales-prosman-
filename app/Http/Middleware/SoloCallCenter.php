<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SoloCallCenter
{
    public function handle(Request $request, Closure $next)
    {
        // Si el usuario está logueado...
        if (Auth::check()) {
            // Verificamos si NO es el ID 500 y tampoco está usando el espejo.
            if (Auth::user()->idColaborador != 262 && !session('modo_espejo')) {
                // Lo pateamos al home
                return redirect('/home')->with('error', 'Acceso denegado. Zona exclusiva de Call Center.');
            }
        }

        // Si es el 500, lo dejamos pasar
        return $next($request);
    }
}