<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InventarioInsumo;
use App\Models\Venta;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class InicioController extends Controller
{
    public function index()
    {
        $hoy = Carbon::today();

        // ── Métricas del día ──
        $ventasHoy = Venta::whereDate('fecha', $hoy)->count();

        $ingresosHoy = Venta::whereDate('fecha', $hoy)
            ->whereNotNull('total')
            ->sum('total');

        // ── Total ventas completadas (históricas) ──
        $ventasCompletadas = Venta::where('estado', 'completada')->count();

        // ── Insumos con stock bajo (cantidad_actual <= 5) ──
        $insumosStockBajo = InventarioInsumo::where('cantidad_actual', '<=', 5)->count();

        // ── Últimas 5 ventas con método de pago ──
        $ultimasVentas = Venta::with('metodoPago')
            ->orderByDesc('fecha')
            ->limit(5)
            ->get();

        // ── Top productos este mes (por cantidad vendida) ──
        $mesInicio = Carbon::now()->startOfMonth();
        $topProductos = DB::table('detalle_venta')
            ->join('ventas', 'detalle_venta.id_venta', '=', 'ventas.id_venta')
            ->join('productos', 'detalle_venta.id_producto', '=', 'productos.id_producto')
            ->where('ventas.fecha', '>=', $mesInicio)
            ->select('productos.nombre', DB::raw('SUM(detalle_venta.cantidad) as total_vendido'))
            ->groupBy('productos.id_producto', 'productos.nombre')
            ->orderByDesc('total_vendido')
            ->limit(5)
            ->get();

        return view('admin.inicio', compact(
            'ventasHoy',
            'ingresosHoy',
            'ventasCompletadas',
            'insumosStockBajo',
            'ultimasVentas',
            'topProductos',
        ));
    }
}
