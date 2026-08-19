<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class UsuariosController extends Controller
{
    public function index(Request $request)
    {
        $buscar = $request->get('buscar', '');

        $query = User::with('role')->orderBy('created_at', 'desc');

        if ($buscar) {
            $query->where(function ($q) use ($buscar) {
                $q->where('name', 'like', "%{$buscar}%")
                  ->orWhere('email', 'like', "%{$buscar}%");
            });
        }

        $usuarios = $query->get();

        // ── Métricas ──
        $total   = User::count();
        $admins  = User::whereHas('role', fn($q) => $q->where('nombre', 'admin'))->count();
        $cajeros = User::whereHas('role', fn($q) => $q->where('nombre', 'cajero'))->count();
        $activos = User::where('activo', true)->count();

        $roles = Role::all();

        return view('admin.usuarios.index', compact(
            'usuarios', 'buscar',
            'total', 'admins', 'cajeros', 'activos',
            'roles',
        ));
    }

    public function store(Request $request)
    {
        $request->validateWithBag('store', [
            'name'     => ['required', 'string', 'max:100'],
            'email'    => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role_id'  => ['required', 'exists:roles,id'],
        ], [
            'name.required'     => 'El nombre es obligatorio.',
            'email.required'    => 'El correo es obligatorio.',
            'email.unique'      => 'Este correo ya está registrado.',
            'password.required' => 'La contraseña es obligatoria.',
            'password.confirmed'=> 'Las contraseñas no coinciden.',
            'role_id.required'  => 'Selecciona un rol.',
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role_id'  => $request->role_id,
            'activo'   => true,
        ]);

        return back()->with('success', 'Usuario creado exitosamente.');
    }

    public function update(Request $request, User $usuario)
    {
        $request->validateWithBag('update', [
            'name'    => ['required', 'string', 'max:100'],
            'email'   => ['required', 'email', 'max:150', "unique:users,email,{$usuario->id}"],
            'role_id' => ['required', 'exists:roles,id'],
        ], [
            'name.required'    => 'El nombre es obligatorio.',
            'email.required'   => 'El correo es obligatorio.',
            'email.unique'     => 'Este correo ya está en uso.',
            'role_id.required' => 'Selecciona un rol.',
        ]);

        $usuario->update([
            'name'    => $request->name,
            'email'   => $request->email,
            'role_id' => $request->role_id,
        ]);

        return back()->with('success', 'Usuario actualizado correctamente.');
    }

    public function toggleEstado(User $usuario)
    {
        if ($usuario->id === auth()->id()) {
            return back()->with('error', 'No puedes desactivar tu propia cuenta.');
        }

        $usuario->update(['activo' => !$usuario->activo]);

        $msg = $usuario->activo ? 'Usuario activado.' : 'Usuario desactivado.';
        return back()->with('success', $msg);
    }

    public function destroy(User $usuario)
    {
        if ($usuario->id === auth()->id()) {
            return back()->with('error', 'No puedes eliminar tu propia cuenta.');
        }

        $usuario->delete();

        return back()->with('success', 'Usuario eliminado correctamente.');
    }
}
