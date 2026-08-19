@extends('layouts.admin')

@section('title', 'Usuarios')
@section('page-title', 'Usuarios')

@section('content')
<style>
    .breadcrumb { font-size: 0.78rem; color: #9ca3af; margin-bottom: 20px; }
    .breadcrumb a { color: #9ca3af; text-decoration: none; }
    .breadcrumb a:hover { color: #f97316; }
    .breadcrumb span { color: #f97316; font-weight: 600; }

    /* Métricas */
    .metrics-row { display: grid; grid-template-columns: repeat(4,1fr); gap: 16px; margin-bottom: 28px; }
    .metric-box {
        background: #fff; border-radius: 14px; border: 1px solid #f0e8df;
        padding: 18px 20px; display: flex; align-items: center; gap: 14px;
    }
    .metric-icon { width: 44px; height: 44px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.3rem; flex-shrink: 0; }
    .bg-gray   { background: #f3f4f6; }
    .bg-blue   { background: #eff6ff; }
    .bg-purple { background: #f5f3ff; }
    .bg-green  { background: #f0fdf4; }
    .metric-label { font-size: 0.68rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em; color: #9ca3af; }
    .metric-value { font-size: 1.7rem; font-weight: 800; color: #2d1f14; line-height: 1.1; }

    /* Card principal */
    .main-card { background: #fff; border-radius: 16px; border: 1px solid #f0e8df; overflow: hidden; }
    .main-card-header {
        display: flex; align-items: center; justify-content: space-between;
        padding: 20px 24px; border-bottom: 1px solid #f9f5f0; gap: 12px; flex-wrap: wrap;
    }
    .main-card-title { font-size: 1.1rem; font-weight: 700; color: #2d1f14; }
    .main-card-title span { color: #f97316; }

    .btn-agregar {
        display: inline-flex; align-items: center; gap: 8px;
        background: #f97316; color: #fff; padding: 10px 20px;
        border-radius: 10px; font-size: 0.82rem; font-weight: 700;
        border: none; cursor: pointer; text-decoration: none;
        transition: background 0.15s;
    }
    .btn-agregar:hover { background: #ea580c; }

    /* Buscador */
    .search-bar {
        display: flex; align-items: center; gap: 8px;
        background: #f9f5f0; border-radius: 10px; padding: 9px 14px;
        margin: 16px 24px; border: 1.5px solid #f0e8df;
    }
    .search-bar input { border: none; outline: none; background: transparent; font-size: 0.85rem; color: #374151; flex: 1; }
    .search-bar input::placeholder { color: #b5a99a; }

    /* Tabla */
    table { width: 100%; border-collapse: collapse; }
    thead th {
        font-size: 0.67rem; font-weight: 700; letter-spacing: 0.08em;
        text-transform: uppercase; color: #9ca3af;
        padding: 10px 20px; text-align: left;
        border-bottom: 1px solid #f0e8df; background: #fafafa;
    }
    tbody tr { border-bottom: 1px solid #f9f5f0; transition: background 0.1s; }
    tbody tr:last-child { border-bottom: none; }
    tbody tr:hover { background: #fffaf7; }
    tbody td { padding: 13px 20px; font-size: 0.83rem; color: #374151; vertical-align: middle; }

    .td-num { color: #b5a99a; font-weight: 600; }

    /* Avatar + nombre */
    .user-cell { display: flex; align-items: center; gap: 10px; }
    .user-avatar {
        width: 34px; height: 34px; border-radius: 9px;
        display: flex; align-items: center; justify-content: center;
        font-size: 0.75rem; font-weight: 800; color: #fff; flex-shrink: 0;
    }
    .avatar-admin  { background: linear-gradient(135deg, #6366f1, #8b5cf6); }
    .avatar-cajero { background: linear-gradient(135deg, #fb923c, #f97316); }
    .avatar-other  { background: linear-gradient(135deg, #94a3b8, #64748b); }
    .user-name { font-weight: 600; color: #2d1f14; }

    /* Badge rol */
    .badge-rol { display: inline-flex; align-items: center; gap: 5px; font-size: 0.72rem; font-weight: 700; padding: 4px 10px; border-radius: 20px; }
    .badge-admin  { background: #ede9fe; color: #7c3aed; }
    .badge-cajero { background: #fff0e6; color: #f97316; }
    .badge-other  { background: #f3f4f6; color: #6b7280; }

    /* Badge estado */
    .badge-activo    { display: inline-flex; align-items: center; gap: 4px; background: #f0fdf4; color: #16a34a; font-size: 0.72rem; font-weight: 700; padding: 4px 10px; border-radius: 20px; }
    .badge-inactivo  { display: inline-flex; align-items: center; gap: 4px; background: #fef2f2; color: #dc2626; font-size: 0.72rem; font-weight: 700; padding: 4px 10px; border-radius: 20px; }

    /* Botones acción */
    .btn-icon {
        width: 32px; height: 32px; border-radius: 8px;
        display: inline-flex; align-items: center; justify-content: center;
        font-size: 0.85rem; border: none; cursor: pointer;
        transition: all 0.15s; text-decoration: none;
    }
    .btn-edit   { background: #f0f9ff; color: #0284c7; }
    .btn-edit:hover { background: #e0f2fe; }
    .btn-toggle { background: #fef3c7; color: #d97706; }
    .btn-toggle:hover { background: #fde68a; }
    .btn-delete { background: #fef2f2; color: #dc2626; }
    .btn-delete:hover { background: #fee2e2; }

    /* Alertas */
    .alert { padding: 12px 16px; border-radius: 10px; font-size: 0.82rem; margin-bottom: 16px; }
    .alert-success { background: #f0fdf4; border: 1px solid #bbf7d0; color: #16a34a; }
    .alert-error   { background: #fef2f2; border: 1px solid #fecaca; color: #dc2626; }

    /* Modal */
    .modal-overlay {
        display: none; position: fixed; inset: 0;
        background: rgba(0,0,0,0.4); z-index: 1000;
        align-items: center; justify-content: center;
    }
    .modal-overlay.open { display: flex; }
    .modal-box {
        background: #fff; border-radius: 18px;
        width: 100%; max-width: 480px; padding: 28px 32px;
        box-shadow: 0 20px 60px rgba(0,0,0,0.15);
        position: relative; max-height: 90vh; overflow-y: auto;
    }
    .modal-title { font-size: 1.1rem; font-weight: 800; color: #2d1f14; margin-bottom: 20px; }
    .modal-close {
        position: absolute; top: 16px; right: 18px;
        background: none; border: none; font-size: 1.3rem;
        color: #9ca3af; cursor: pointer;
    }
    .modal-close:hover { color: #374151; }

    .field-label { display: block; font-size: 0.7rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em; color: #6b7280; margin-bottom: 7px; }
    .field-wrap  { margin-bottom: 18px; }
    .field-input {
        width: 100%; background: #f9f5f0; border: 1.5px solid #f0e8df;
        border-radius: 10px; padding: 10px 14px;
        font-size: 0.875rem; color: #374151; outline: none;
        transition: border-color 0.15s;
    }
    .field-input:focus { border-color: #f97316; background: #fff; }

    .modal-footer { display: flex; gap: 10px; margin-top: 4px; }
    .btn-modal-submit { background: #f97316; color: #fff; border: none; padding: 11px 24px; border-radius: 10px; font-size: 0.85rem; font-weight: 700; cursor: pointer; transition: background 0.15s; }
    .btn-modal-submit:hover { background: #ea580c; }
    .btn-modal-cancel { background: #fff; color: #6b5c4e; border: 1.5px solid #f0e8df; padding: 11px 20px; border-radius: 10px; font-size: 0.85rem; font-weight: 600; cursor: pointer; transition: border-color 0.15s; }
    .btn-modal-cancel:hover { border-color: #f97316; color: #f97316; }

    @media (max-width: 900px) { .metrics-row { grid-template-columns: repeat(2,1fr); } }
    @media (max-width: 520px) { .metrics-row { grid-template-columns: 1fr; } }
</style>

{{-- Breadcrumb --}}
<div class="breadcrumb">
    <a href="{{ route('admin.inicio') }}">🏠 Dashboard</a>
    &nbsp;/&nbsp;
    <span>Usuarios</span>
</div>

{{-- Alertas --}}
@if (session('success'))
    <div class="alert alert-success">✔ {{ session('success') }}</div>
@endif
@if (session('error'))
    <div class="alert alert-error">✕ {{ session('error') }}</div>
@endif

{{-- Métricas --}}
<div class="metrics-row">
    <div class="metric-box">
        <div class="metric-icon bg-gray">👥</div>
        <div>
            <div class="metric-label">Total</div>
            <div class="metric-value">{{ $total }}</div>
        </div>
    </div>
    <div class="metric-box">
        <div class="metric-icon bg-blue">🛡</div>
        <div>
            <div class="metric-label">Admins</div>
            <div class="metric-value">{{ $admins }}</div>
        </div>
    </div>
    <div class="metric-box">
        <div class="metric-icon bg-purple">🧑‍💼</div>
        <div>
            <div class="metric-label">Cajeros</div>
            <div class="metric-value">{{ $cajeros }}</div>
        </div>
    </div>
    <div class="metric-box">
        <div class="metric-icon bg-green">✅</div>
        <div>
            <div class="metric-label">Activos</div>
            <div class="metric-value">{{ $activos }}</div>
        </div>
    </div>
</div>

{{-- Tabla principal --}}
<div class="main-card">
    <div class="main-card-header">
        <div class="main-card-title">Gestión de <span>Usuarios</span></div>
        <button class="btn-agregar" onclick="abrirModalAgregar()">👤+ Agregar Usuario</button>
    </div>

    {{-- Buscador --}}
    <form method="GET" action="{{ route('admin.usuarios') }}">
        <div class="search-bar">
            <span>🔍</span>
            <input type="text" name="buscar" value="{{ $buscar }}" placeholder="Buscar por nombre o correo...">
        </div>
    </form>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Nombre Completo</th>
                <th>Correo</th>
                <th>Rol</th>
                <th>Estado</th>
                <th>Registrado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($usuarios as $i => $usuario)
                @php
                    $rol       = strtolower($usuario->role->nombre ?? 'sin-rol');
                    $iniciales = strtoupper(implode('', array_map(fn($p) => substr($p,0,1), explode(' ', $usuario->name))));
                    $iniciales = substr($iniciales, 0, 2);
                    $avatarClass = match($rol) { 'admin' => 'avatar-admin', 'cajero' => 'avatar-cajero', default => 'avatar-other' };
                    $rolBadge    = match($rol) { 'admin' => 'badge-admin', 'cajero' => 'badge-cajero',   default => 'badge-other'  };
                @endphp
                <tr>
                    <td class="td-num">{{ $i + 1 }}</td>
                    <td>
                        <div class="user-cell">
                            <div class="user-avatar {{ $avatarClass }}">{{ $iniciales }}</div>
                            <span class="user-name">{{ $usuario->name }}</span>
                        </div>
                    </td>
                    <td>{{ $usuario->email }}</td>
                    <td>
                        <span class="badge-rol {{ $rolBadge }}">
                            {{ $rol === 'admin' ? '🛡' : '🧑‍💼' }} {{ ucfirst($rol) }}
                        </span>
                    </td>
                    <td>
                        @if ($usuario->activo)
                            <span class="badge-activo">● Activo</span>
                        @else
                            <span class="badge-inactivo">● Inactivo</span>
                        @endif
                    </td>
                    <td>{{ $usuario->created_at ? $usuario->created_at->format('d/m/Y') : '—' }}</td>
                    <td>
                        <div style="display:flex;gap:6px;align-items:center;">
                            {{-- Editar --}}
                            <button type="button" class="btn-icon btn-edit" title="Editar"
                                onclick="abrirModalEditar({{ $usuario->id }}, '{{ addslashes($usuario->name) }}', '{{ $usuario->email }}', {{ $usuario->role_id ?? 'null' }})">✏</button>

                            {{-- Activar/Desactivar --}}
                            <form method="POST" action="{{ route('admin.usuarios.estado', $usuario->id) }}">
                                @csrf @method('PATCH')
                                <button type="submit" class="btn-icon btn-toggle"
                                    title="{{ $usuario->activo ? 'Desactivar' : 'Activar' }}"
                                    onclick="return confirm('¿{{ $usuario->activo ? 'Desactivar' : 'Activar' }} este usuario?')">
                                    🚫
                                </button>
                            </form>

                            {{-- Eliminar --}}
                            @if ($usuario->id !== auth()->id())
                                <form method="POST" action="{{ route('admin.usuarios.destroy', $usuario->id) }}"
                                      onsubmit="return confirm('¿Eliminar permanentemente a {{ addslashes($usuario->name) }}?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-icon btn-delete" title="Eliminar">🗑</button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="padding:40px;text-align:center;color:#b5a99a;">
                        No se encontraron usuarios.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- ── MODAL AGREGAR ── --}}
<div class="modal-overlay" id="modalAgregar">
    <div class="modal-box">
        <button class="modal-close" onclick="cerrarModal('modalAgregar')">✕</button>
        <div class="modal-title">👤 Agregar Usuario</div>

        @if ($errors->store->any())
            <div class="alert alert-error" style="margin-bottom:16px;">
                @foreach ($errors->store->all() as $e)
                    <p>• {{ $e }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('admin.usuarios.store') }}"
              id="formAgregar" enctype="multipart/form-data">
            @csrf
            <div class="field-wrap">
                <label class="field-label">Nombre completo</label>
                <input class="field-input" type="text" name="name"
                       value="{{ old('name') }}" placeholder="Ej: Carlos Pérez" required>
            </div>
            <div class="field-wrap">
                <label class="field-label">Correo electrónico</label>
                <input class="field-input" type="email" name="email"
                       value="{{ old('email') }}" placeholder="correo@ejemplo.com" required>
            </div>
            <div class="field-wrap">
                <label class="field-label">Contraseña</label>
                <input class="field-input" type="password" name="password" placeholder="Mínimo 8 caracteres" required>
            </div>
            <div class="field-wrap">
                <label class="field-label">Confirmar contraseña</label>
                <input class="field-input" type="password" name="password_confirmation" required>
            </div>
            <div class="field-wrap">
                <label class="field-label">Rol</label>
                <select class="field-input" name="role_id" required>
                    <option value="">— Selecciona un rol —</option>
                    @foreach ($roles as $role)
                        <option value="{{ $role->id }}" {{ old('role_id') == $role->id ? 'selected' : '' }}>
                            {{ ucfirst($role->nombre) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn-modal-submit">Guardar Usuario</button>
                <button type="button" class="btn-modal-cancel" onclick="cerrarModal('modalAgregar')">Cancelar</button>
            </div>
        </form>
    </div>
</div>

{{-- ── MODAL EDITAR ── --}}
<div class="modal-overlay" id="modalEditar">
    <div class="modal-box">
        <button class="modal-close" onclick="cerrarModal('modalEditar')">✕</button>
        <div class="modal-title">✏ Editar Usuario</div>

        @if ($errors->update->any())
            <div class="alert alert-error" style="margin-bottom:16px;">
                @foreach ($errors->update->all() as $e)
                    <p>• {{ $e }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" id="formEditar" action="">
            @csrf @method('PUT')
            <div class="field-wrap">
                <label class="field-label">Nombre completo</label>
                <input class="field-input" type="text" name="name" id="edit-name" required>
            </div>
            <div class="field-wrap">
                <label class="field-label">Correo electrónico</label>
                <input class="field-input" type="email" name="email" id="edit-email" required>
            </div>
            <div class="field-wrap">
                <label class="field-label">Rol</label>
                <select class="field-input" name="role_id" id="edit-role" required>
                    @foreach ($roles as $role)
                        <option value="{{ $role->id }}">{{ ucfirst($role->nombre) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn-modal-submit">Guardar Cambios</button>
                <button type="button" class="btn-modal-cancel" onclick="cerrarModal('modalEditar')">Cancelar</button>
            </div>
        </form>
    </div>
</div>

<script>
    function abrirModalAgregar() {
        document.getElementById('modalAgregar').classList.add('open');
    }

    function abrirModalEditar(id, name, email, roleId) {
        document.getElementById('edit-name').value  = name;
        document.getElementById('edit-email').value = email;
        document.getElementById('edit-role').value  = roleId;
        document.getElementById('formEditar').action = '/admin/usuarios/' + id;
        document.getElementById('modalEditar').classList.add('open');
    }

    function cerrarModal(id) {
        document.getElementById(id).classList.remove('open');
    }

    // Cerrar al hacer click fuera
    document.querySelectorAll('.modal-overlay').forEach(overlay => {
        overlay.addEventListener('click', function(e) {
            if (e.target === this) cerrarModal(this.id);
        });
    });

    // Abrir modal de agregar si hay errores de validación
    @if ($errors->store->any())
        document.addEventListener('DOMContentLoaded', () => abrirModalAgregar());
    @endif
    @if ($errors->update->any())
        document.addEventListener('DOMContentLoaded', () => {
            // Reabrir modal editar — requiere los datos del usuario con error
            // Se pasa desde el servidor si hay errores
        });
    @endif
</script>
@endsection
