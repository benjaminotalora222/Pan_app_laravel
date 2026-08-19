<?php

namespace App\Http\Controllers\Cajero;

use App\Http\Controllers\Controller;
use App\Models\Producto;
use App\Models\Venta;
use Carbon\Carbon;

class InicioController extends Controller
{
    public function index()
    {
        $userId = auth()->id();
        $hoy    = Carbon::today();

        // Métricas del cajero
        $ventasHoy     = Venta::whereDate('fecha', $hoy)->where('id_usuario', $userId)->count();
        $ingresosHoy   = Venta::whereDate('fecha', $hoy)->where('id_usuario', $userId)->where('estado','completada')->sum('total');
        $ventasSemana  = Venta::whereBetween('fecha', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])->where('id_usuario', $userId)->count();
        $totalProductos= Producto::count();

        // Mi Semana: ventas, ingresos y total histórico del cajero
        $semanaVentas   = Venta::whereBetween('fecha', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])->where('id_usuario', $userId)->where('estado','completada')->count();
        $semanaIngresos = Venta::whereBetween('fecha', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])->where('id_usuario', $userId)->where('estado','completada')->sum('total');
        $totalHistorico = Venta::where('id_usuario', $userId)->where('estado','completada')->count();

        return view('cajero.inicio', compact(
            'ventasHoy','ingresosHoy','ventasSemana','totalProductos',
            'semanaVentas','semanaIngresos','totalHistorico'
        ));
    }
}
