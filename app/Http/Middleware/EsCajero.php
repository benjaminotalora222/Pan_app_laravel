<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EsCajero
{
    public function handle(Request $request, Closure $next)
    {
        if (auth()->check() && auth()->user()->role_id == 2) {
            return $next($request);
        }

        // Si es admin, redirigir a su panel
        if (auth()->check() && auth()->user()->role_id == 1) {
            return redirect()->route('admin.inicio');
        }

        abort(403, 'Acceso no autorizado.');
    }
}
