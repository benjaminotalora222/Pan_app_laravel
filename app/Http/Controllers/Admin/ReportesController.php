<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Venta;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportesController extends Controller
{
    /**
     * Vista principal de reportes.
     * Acepta: ?periodo=hoy|semana|mes|todas  &tab=ventas|productos
     */
    public function index(Request $request)
    {
        $periodo = $request->get('periodo', 'hoy');
        $tab     = $request->get('tab', 'ventas');

        [$fechaInicio, $fechaFin, $labelPeriodo] = $this->rangoPeriodo($periodo);

        // ── Ventas del período ──
        $query = Venta::with(['metodoPago', 'usuario'])
            ->where('estado', 'completada');

        if ($fechaInicio) {
            $query->whereBetween('fecha', [$fechaInicio, $fechaFin]);
        }

        $ventas = $query->orderByDesc('fecha')->get();

        $ventasCompletadas = $ventas->count();
        $totalIngresos     = $ventas->sum('total');
        $promedioPorVenta  = $ventasCompletadas > 0
            ? round($totalIngresos / $ventasCompletadas, 0)
            : 0;

        // ── Top productos del período ──
        $topProductosQuery = DB::table('detalle_venta')
            ->join('ventas', 'detalle_venta.id_venta', '=', 'ventas.id_venta')
            ->join('productos', 'detalle_venta.id_producto', '=', 'productos.id_producto')
            ->where('ventas.estado', 'completada');

        if ($fechaInicio) {
            $topProductosQuery->whereBetween('ventas.fecha', [$fechaInicio, $fechaFin]);
        }

        $topProductos = $topProductosQuery
            ->select(
                'productos.nombre',
                DB::raw('SUM(detalle_venta.cantidad) as total_unidades'),
                DB::raw('SUM(detalle_venta.subtotal) as total_ingresos')
            )
            ->groupBy('productos.id_producto', 'productos.nombre')
            ->orderByDesc('total_unidades')
            ->limit(10)
            ->get();

        return view('admin.reportes.index', compact(
            'periodo',
            'tab',
            'labelPeriodo',
            'fechaInicio',
            'fechaFin',
            'ventas',
            'ventasCompletadas',
            'totalIngresos',
            'promedioPorVenta',
            'topProductos',
        ));
    }

    /**
     * Vista de impresión/PDF para un período.
     */
    public function imprimir(Request $request)
    {
        $periodo = $request->get('periodo', 'hoy');

        [$fechaInicio, $fechaFin, $labelPeriodo] = $this->rangoPeriodo($periodo);

        $query = Venta::with(['metodoPago', 'usuario'])
            ->where('estado', 'completada');

        if ($fechaInicio) {
            $query->whereBetween('fecha', [$fechaInicio, $fechaFin]);
        }

        $ventas = $query->orderByDesc('fecha')->get();

        $ventasCompletadas = $ventas->count();
        $totalIngresos     = $ventas->sum('total');
        $promedioPorVenta  = $ventasCompletadas > 0
            ? round($totalIngresos / $ventasCompletadas, 0)
            : 0;

        $topProductos = DB::table('detalle_venta')
            ->join('ventas', 'detalle_venta.id_venta', '=', 'ventas.id_venta')
            ->join('productos', 'detalle_venta.id_producto', '=', 'productos.id_producto')
            ->where('ventas.estado', 'completada')
            ->when($fechaInicio, fn($q) => $q->whereBetween('ventas.fecha', [$fechaInicio, $fechaFin]))
            ->select('productos.nombre', DB::raw('SUM(detalle_venta.cantidad) as total_unidades'), DB::raw('SUM(detalle_venta.subtotal) as total_ingresos'))
            ->groupBy('productos.id_producto', 'productos.nombre')
            ->orderByDesc('total_unidades')
            ->limit(10)
            ->get();

        return view('admin.reportes.imprimir', compact(
            'periodo', 'labelPeriodo', 'fechaInicio', 'fechaFin',
            'ventas', 'ventasCompletadas', 'totalIngresos', 'promedioPorVenta', 'topProductos'
        ));
    }

    // ── Helper: rango de fechas por período ──
    private function rangoPeriodo(string $periodo): array
    {
        return match ($periodo) {
            'hoy'    => [Carbon::today()->startOfDay(),   Carbon::today()->endOfDay(),    'Hoy — ' . Carbon::today()->format('d/m/Y')],
            'semana' => [Carbon::now()->startOfWeek(),    Carbon::now()->endOfWeek(),     'Esta semana'],
            'mes'    => [Carbon::now()->startOfMonth(),   Carbon::now()->endOfMonth(),    'Este mes — ' . Carbon::now()->locale('es')->isoFormat('MMMM YYYY')],
            default  => [null, null, 'Todas las ventas'],
        };
    }
}
