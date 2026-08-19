<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EsAdmin
{
    public function handle(Request $request, Closure $next)
    {
        if (auth()->check() && auth()->user()->role_id == 1) {
            return $next($request);
        }

        // Si es cajero, redirigir a su panel
        if (auth()->check() && auth()->user()->role_id == 2) {
            return redirect()->route('cajero.inicio');
        }

        abort(403, 'Acceso no autorizado.');
    }
}
