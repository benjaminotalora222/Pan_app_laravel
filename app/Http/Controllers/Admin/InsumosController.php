<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Insumo;
use App\Models\InventarioInsumo;
use App\Models\Proveedor;
use Illuminate\Http\Request;

class InsumosController extends Controller
{
    public function index()
    {
        $insumos     = Insumo::with('proveedor')->orderBy('nombre')->get();
        $proveedores = Proveedor::where('estado', 'Activo')->orderBy('nombre')->get();
        return view('admin.insumos.index', compact('insumos', 'proveedores'));
    }

    public function store(Request $request)
    {
        $request->validateWithBag('store', [
            'nombre'        => ['required', 'string', 'max:100'],
            'descripcion'   => ['nullable', 'string', 'max:150'],
            'unidad_medida' => ['required', 'string', 'max:50'],
            'id_proveedor'  => ['nullable', 'exists:proveedores,id_proveedor'],
        ], [
            'nombre.required'        => 'El nombre es obligatorio.',
            'unidad_medida.required' => 'Selecciona una unidad de medida.',
        ]);

        $insumo = Insumo::create([
            'nombre'        => $request->nombre,
            'descripcion'   => $request->descripcion,
            'unidad_medida' => $request->unidad_medida,
            'id_proveedor'  => $request->id_proveedor ?: null,
        ]);

        // Crear registro en inventario con cantidad 0
        InventarioInsumo::create([
            'id_insumo'       => $insumo->id_insumo,
            'cantidad_actual' => 0,
        ]);

        return back()->with('success', 'Insumo creado exitosamente.');
    }

    public function update(Request $request, Insumo $insumo)
    {
        $request->validateWithBag('update', [
            'nombre'        => ['required', 'string', 'max:100'],
            'descripcion'   => ['nullable', 'string', 'max:150'],
            'unidad_medida' => ['required', 'string', 'max:50'],
            'id_proveedor'  => ['nullable', 'exists:proveedores,id_proveedor'],
        ], [
            'nombre.required'        => 'El nombre es obligatorio.',
            'unidad_medida.required' => 'La unidad es obligatoria.',
        ]);

        $insumo->update([
            'nombre'        => $request->nombre,
            'descripcion'   => $request->descripcion,
            'unidad_medida' => $request->unidad_medida,
            'id_proveedor'  => $request->id_proveedor ?: null,
        ]);

        return back()->with('success', 'Insumo actualizado correctamente.');
    }

    public function destroy(Insumo $insumo)
    {
        $insumo->delete();
        return back()->with('success', 'Insumo eliminado correctamente.');
    }
}
