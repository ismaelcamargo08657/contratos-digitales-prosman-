<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class RastreadorUrl
{
    public function handle(Request $request, Closure $next)
    {
        // 1. REGLA DE ORO: Si es el ping invisible de las alertas, ignorarlo por completo.
        if ($request->is('espejo/check-alerta')) {
            return $next($request);
        }

        // 2. Si es una navegación real, guardamos su GPS
        if (Auth::check() && $request->isMethod('get') && !session('modo_espejo')) {
            $id = Auth::user()->idColaborador;
            
            Cache::put('ultima_url_' . $id, $request->fullUrl(), now()->addHours(12));
            Cache::put('ultima_actividad_' . $id, now(), now()->addHours(12));
        }

        return $next($request);
    }
}