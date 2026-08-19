<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MetodoPago;
use App\Models\Producto;
use App\Models\Venta;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VentasController extends Controller
{
    public function index(Request $request)
    {
        $filtro = $request->get('filtro', 'todas');
        $buscar = $request->get('buscar', '');

        // ── Rango de fechas según filtro ──
        $query = Venta::with(['metodoPago', 'usuario']);

        switch ($filtro) {
            case 'hoy':
                $query->whereDate('fecha', Carbon::today());
                break;
            case 'semana':
                $query->whereBetween('fecha', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()]);
                break;
            case 'mes':
                $query->whereMonth('fecha', Carbon::now()->month)
                      ->whereYear('fecha', Carbon::now()->year);
                break;
        }

        // ── Búsqueda por #id o nombre de cajero ──
        if ($buscar) {
            $buscarLimpio = ltrim($buscar, '#');
            $query->where(function ($q) use ($buscarLimpio) {
                $q->where('ventas.id_venta', $buscarLimpio)
                  ->orWhereHas('usuario', function ($u) use ($buscarLimpio) {
                      $u->where('name', 'like', "%{$buscarLimpio}%");
                  });
            });
        }

        $ventas = $query->orderByDesc('fecha')->get();

        // ── Agrupar por día ──
        $ventasPorDia = $ventas->groupBy(fn($v) => $v->fecha ? $v->fecha->format('Y-m-d') : 'sin-fecha');

        // ── Métricas ──
        $totalVentas   = $ventas->count();
        $ingresos      = $ventas->where('estado', 'completada')->sum('total');
        $ventasHoy     = Venta::whereDate('fecha', Carbon::today())->count();
        $anuladas      = $ventas->where('estado', 'anulada')->count();

        // ── Datos para modal nueva venta ──
        $productos   = Producto::orderBy('nombre')->get();
        $metodosPago = MetodoPago::orderBy('nombre')->get();

        return view('admin.ventas.index', compact(
            'ventasPorDia',
            'filtro',
            'buscar',
            'totalVentas',
            'ingresos',
            'ventasHoy',
            'anuladas',
            'productos',
            'metodosPago',
        ));
    }

    public function create()
    {
        $productos   = Producto::orderBy('nombre')->get();
        $metodosPago = MetodoPago::orderBy('nombre')->get();
        return view('admin.ventas.create', compact('productos', 'metodosPago'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_metodo_pago'          => ['required', 'exists:metodos_pago,id_metodo_pago'],
            'productos'               => ['required', 'array', 'min:1'],
            'productos.*.id_producto' => ['required', 'exists:productos,id_producto'],
            'productos.*.cantidad'    => ['required', 'integer', 'min:1'],
        ], [
            'id_metodo_pago.required' => 'Selecciona un método de pago.',
            'productos.required'      => 'Debes agregar al menos un producto.',
            'productos.min'           => 'Debes agregar al menos un producto.',
        ]);

        DB::transaction(function () use ($request) {
            $total = 0;
            $detalles = [];

            foreach ($request->productos as $item) {
                $producto = Producto::findOrFail($item['id_producto']);
                $subtotal = $producto->precio * $item['cantidad'];
                $total   += $subtotal;

                $detalles[] = [
                    'id_producto'    => $producto->id_producto,
                    'cantidad'       => $item['cantidad'],
                    'precio_unitario'=> $producto->precio,
                    'subtotal'       => $subtotal,
                ];
            }

            $venta = Venta::create([
                'fecha'          => now(),
                'total'          => $total,
                'id_usuario'     => auth()->id(),
                'id_metodo_pago' => $request->id_metodo_pago,
                'estado'         => 'completada',
            ]);

            foreach ($detalles as $detalle) {
                $venta->detalles()->create($detalle);
            }
        });

        return redirect()->route('admin.ventas')->with('success', 'Venta registrada exitosamente.');
    }

    public function show(Venta $venta)
    {
        $venta->load(['metodoPago', 'usuario', 'detalles.producto']);
        return view('admin.ventas.show', compact('venta'));
    }

    public function destroy(Venta $venta)
    {
        if ($venta->estado === 'anulada') {
            return back()->with('error', 'Esta venta ya está anulada.');
        }

        $venta->update(['estado' => 'anulada']);

        return back()->with('success', 'Venta anulada correctamente.');
    }
}
