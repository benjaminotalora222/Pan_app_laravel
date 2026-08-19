<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductosController extends Controller
{
    /**
     * Lista todos los productos en formato tarjeta.
     */
    public function index()
    {
        $productos = Producto::orderBy('nombre')->get();
        return view('admin.productos.index', compact('productos'));
    }

    /**
     * Guarda un nuevo producto.
     * Si se sube imagen, la almacena en storage/app/public/productos.
     */
    public function store(Request $request)
    {
        $request->validateWithBag('store', [
            'nombre'       => ['required', 'string', 'max:100'],
            'descripcion'  => ['nullable', 'string', 'max:150'],
            'categoria'    => ['nullable', 'string', 'max:50'],
            'precio'       => ['required', 'numeric', 'min:0'],
            'unidad_medida'=> ['nullable', 'string', 'max:50'],
            'imagen'       => ['nullable', 'image', 'max:2048'],
        ], [
            'nombre.required' => 'El nombre es obligatorio.',
            'precio.required' => 'El precio es obligatorio.',
            'precio.min'      => 'El precio no puede ser negativo.',
            'imagen.image'    => 'El archivo debe ser una imagen.',
            'imagen.max'      => 'La imagen no puede superar 2MB.',
        ]);

        $imagenPath = null;
        if ($request->hasFile('imagen')) {
            $imagenPath = $request->file('imagen')->store('productos', 'public');
        }

        Producto::create([
            'nombre'       => $request->nombre,
            'descripcion'  => $request->descripcion,
            'categoria'    => $request->categoria,
            'precio'       => $request->precio,
            'unidad_medida'=> $request->unidad_medida,
            'imagen'       => $imagenPath,
        ]);

        return back()->with('success', 'Producto creado exitosamente.');
    }

    /**
     * Actualiza un producto existente.
     * Si se sube imagen nueva, elimina la anterior y guarda la nueva.
     */
    public function update(Request $request, Producto $producto)
    {
        $request->validateWithBag('update', [
            'nombre'       => ['required', 'string', 'max:100'],
            'descripcion'  => ['nullable', 'string', 'max:150'],
            'categoria'    => ['nullable', 'string', 'max:50'],
            'precio'       => ['required', 'numeric', 'min:0'],
            'unidad_medida'=> ['nullable', 'string', 'max:50'],
            'imagen'       => ['nullable', 'image', 'max:2048'],
        ], [
            'nombre.required' => 'El nombre es obligatorio.',
            'precio.required' => 'El precio es obligatorio.',
        ]);

        $imagenPath = $producto->imagen;

        if ($request->hasFile('imagen')) {
            // Eliminar imagen anterior si existe
            if ($imagenPath && Storage::disk('public')->exists($imagenPath)) {
                Storage::disk('public')->delete($imagenPath);
            }
            $imagenPath = $request->file('imagen')->store('productos', 'public');
        }

        $producto->update([
            'nombre'       => $request->nombre,
            'descripcion'  => $request->descripcion,
            'categoria'    => $request->categoria,
            'precio'       => $request->precio,
            'unidad_medida'=> $request->unidad_medida,
            'imagen'       => $imagenPath,
        ]);

        return back()->with('success', 'Producto actualizado correctamente.');
    }

    /**
     * Elimina un producto y su imagen asociada.
     */
    public function destroy(Producto $producto)
    {
        if ($producto->imagen && Storage::disk('public')->exists($producto->imagen)) {
            Storage::disk('public')->delete($producto->imagen);
        }

        $producto->delete();

        return back()->with('success', 'Producto eliminado correctamente.');
    }
}
