<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Proveedor;
use Illuminate\Http\Request;

class ProveedoresController extends Controller
{
    public function index()
    {
        $proveedores = Proveedor::orderBy('nombre')->get();
        return view('admin.proveedores.index', compact('proveedores'));
    }

    public function store(Request $request)
    {
        $request->validateWithBag('store', [
            'nombre'    => ['required', 'string', 'max:100'],
            'telefono'  => ['nullable', 'string', 'max:20'],
            'correo'    => ['nullable', 'email', 'max:100'],
            'direccion' => ['nullable', 'string', 'max:150'],
            'estado'    => ['nullable', 'in:Activo,Inactivo'],
        ], [
            'nombre.required' => 'El nombre es obligatorio.',
            'correo.email'    => 'El correo no tiene un formato válido.',
        ]);

        Proveedor::create([
            'nombre'    => $request->nombre,
            'telefono'  => $request->telefono,
            'correo'    => $request->correo,
            'direccion' => $request->direccion,
            'estado'    => $request->estado ?? 'Activo',
        ]);

        return back()->with('success', 'Proveedor agregado exitosamente.');
    }

    public function update(Request $request, Proveedor $proveedor)
    {
        $request->validateWithBag('update', [
            'nombre'    => ['required', 'string', 'max:100'],
            'telefono'  => ['nullable', 'string', 'max:20'],
            'correo'    => ['nullable', 'email', 'max:100'],
            'direccion' => ['nullable', 'string', 'max:150'],
            'estado'    => ['nullable', 'in:Activo,Inactivo'],
        ], [
            'nombre.required' => 'El nombre es obligatorio.',
        ]);

        $proveedor->update([
            'nombre'    => $request->nombre,
            'telefono'  => $request->telefono,
            'correo'    => $request->correo,
            'direccion' => $request->direccion,
            'estado'    => $request->estado ?? $proveedor->estado,
        ]);

        return back()->with('success', 'Proveedor actualizado correctamente.');
    }

    public function destroy(Proveedor $proveedor)
    {
        $proveedor->delete();
        return back()->with('success', 'Proveedor eliminado correctamente.');
    }
}
