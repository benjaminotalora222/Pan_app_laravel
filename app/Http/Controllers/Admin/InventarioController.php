<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Insumo;
use App\Models\InventarioInsumo;
use App\Models\MovimientoInventario;
use Illuminate\Http\Request;

class InventarioController extends Controller
{
    /**
     * Lista todos los insumos con su stock actual.
     * Calcula métricas: total, stock suficiente (>5), stock bajo (<=5).
     */
    public function index()
    {
        $insumos = Insumo::with(['inventario', 'proveedor'])
            ->orderBy('nombre')
            ->get();

        $totalInsumos    = $insumos->count();
        $stockSuficiente = $insumos->filter(fn($i) => ($i->inventario->cantidad_actual ?? 0) > 5)->count();
        $stockBajo       = $insumos->filter(fn($i) => ($i->inventario->cantidad_actual ?? 0) <= 5)->count();

        // Para el selector del modal "Ajustar Stock"
        $insumosConInventario = $insumos->filter(fn($i) => $i->inventario !== null);

        return view('admin.inventario.index', compact(
            'insumos',
            'totalInsumos',
            'stockSuficiente',
            'stockBajo',
            'insumosConInventario',
        ));
    }

    /**
     * Ajusta el stock de un insumo (entrada o salida).
     * Actualiza cantidad_actual en inventario_insumos y
     * registra el movimiento en movimientos_inventario.
     */
    public function ajustar(Request $request, InventarioInsumo $inventario)
    {
        $request->validate([
            'tipo'     => ['required', 'in:entrada,salida'],
            'cantidad' => ['required', 'integer', 'min:1'],
            'motivo'   => ['nullable', 'string', 'max:50'],
        ], [
            'tipo.required'     => 'Selecciona el tipo de movimiento.',
            'tipo.in'           => 'El tipo debe ser entrada o salida.',
            'cantidad.required' => 'La cantidad es obligatoria.',
            'cantidad.min'      => 'La cantidad debe ser al menos 1.',
        ]);

        $cantidad = (int) $request->cantidad;

        // Calcular nueva cantidad según tipo
        if ($request->tipo === 'entrada') {
            $nuevaCantidad = $inventario->cantidad_actual + $cantidad;
        } else {
            // Salida: no permitir stock negativo
            if ($cantidad > $inventario->cantidad_actual) {
                return back()->with('error', 'No hay suficiente stock para registrar esta salida.');
            }
            $nuevaCantidad = $inventario->cantidad_actual - $cantidad;
        }

        // Actualizar stock actual
        $inventario->update([
            'cantidad_actual'     => $nuevaCantidad,
            'fecha_actualizacion' => now(),
        ]);

        // Registrar movimiento en el historial
        MovimientoInventario::create([
            'id_insumo' => $inventario->id_insumo,
            'tipo'      => $request->tipo,
            'cantidad'  => $cantidad,
            'motivo'    => $request->motivo ?? ($request->tipo === 'entrada' ? 'Ingreso de stock' : 'Salida de stock'),
            'fecha'     => now(),
        ]);

        return back()->with('success', 'Stock ajustado correctamente.');
    }

    /**
     * Muestra el historial de movimientos de un insumo específico.
     */
    public function historial(Insumo $insumo)
    {
        $insumo->load(['inventario', 'proveedor']);

        $movimientos = MovimientoInventario::where('id_insumo', $insumo->id_insumo)
            ->orderByDesc('fecha')
            ->get();

        return view('admin.inventario.historial', compact('insumo', 'movimientos'));
    }
}
