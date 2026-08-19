@extends('layouts.admin')
@section('title','Proveedores')
@section('page-title','Proveedores')
@section('content')
<style>
.breadcrumb{font-size:.78rem;color:#9ca3af;margin-bottom:20px}
.breadcrumb a{color:#9ca3af;text-decoration:none}
.breadcrumb a:hover,.breadcrumb span{color:#f97316;font-weight:600}
.page-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;gap:16px;flex-wrap:wrap}
.page-header-title{font-size:1.4rem;font-weight:800;color:#2d1f14}
.page-header-title span{color:#f97316}
.btn-agregar{display:inline-flex;align-items:center;gap:8px;background:#f97316;color:#fff;border:none;padding:11px 22px;border-radius:50px;font-size:.85rem;font-weight:700;cursor:pointer;transition:background .15s;white-space:nowrap}
.btn-agregar:hover{background:#ea580c}
.alert{padding:12px 16px;border-radius:10px;font-size:.82rem;margin-bottom:20px}
.alert-success{background:#f0fdf4;border:1px solid #bbf7d0;color:#16a34a}
.alert-error{background:#fef2f2;border:1px solid #fecaca;color:#dc2626}
.main-card{background:#fff;border-radius:16px;border:1px solid #f0e8df;overflow:hidden}
table{width:100%;border-collapse:collapse}
thead th{font-size:.67rem;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:#9ca3af;padding:12px 20px;text-align:left;border-bottom:1px solid #f0e8df;background:#fafafa}
tbody tr{border-bottom:1px solid #f9f5f0;transition:background .1s}
tbody tr:last-child{border-bottom:none}
tbody tr:hover{background:#fffaf7}
tbody td{padding:14px 20px;font-size:.83rem;color:#374151;vertical-align:middle}
.td-num{color:#b5a99a;font-weight:600}
.td-nombre{font-weight:700;color:#2d1f14}
.badge-activo{display:inline-flex;align-items:center;gap:4px;background:#f0fdf4;color:#16a34a;font-size:.72rem;font-weight:700;padding:4px 10px;border-radius:20px}
.badge-inactivo{display:inline-flex;align-items:center;gap:4px;background:#fef2f2;color:#dc2626;font-size:.72rem;font-weight:700;padding:4px 10px;border-radius:20px}
.btn-icon{width:34px;height:34px;border-radius:8px;display:inline-flex;align-items:center;justify-content:center;font-size:.85rem;border:none;cursor:pointer;transition:all .15s}
.btn-edit{background:#fff7ed;color:#f97316}.btn-edit:hover{background:#ffe0cc}
.btn-del{background:#fef2f2;color:#dc2626}.btn-del:hover{background:#fee2e2}
.empty-state{padding:48px;text-align:center;color:#b5a99a;font-size:.88rem}
/* Modal */
.modal-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,.45);z-index:1000;align-items:center;justify-content:center;padding:16px}
.modal-overlay.open{display:flex}
.modal-box{background:#fff;border-radius:18px;width:100%;max-width:480px;padding:28px 30px;position:relative;max-height:90vh;overflow-y:auto;box-shadow:0 20px 60px rgba(0,0,0,.18)}
.modal-close{position:absolute;top:14px;right:18px;background:none;border:none;font-size:1.2rem;color:#9ca3af;cursor:pointer}
.modal-close:hover{color:#374151}
.modal-title{font-size:1.05rem;font-weight:800;color:#2d1f14;margin-bottom:20px}
.modal-title span{color:#f97316}
.field-label{display:block;font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:#6b7280;margin-bottom:7px}
.field-wrap{margin-bottom:16px}
.field-input{width:100%;background:#f9f5f0;border:1.5px solid #f0e8df;border-radius:10px;padding:10px 14px;font-size:.875rem;color:#374151;outline:none;transition:border-color .15s}
.field-input:focus{border-color:#f97316;background:#fff}
.field-row{display:grid;grid-template-columns:1fr 1fr;gap:12px}
/* Estado toggle */
.estado-grid{display:grid;grid-template-columns:1fr 1fr;gap:10px}
.estado-btn{display:flex;align-items:center;gap:8px;background:#f9f5f0;border:2px solid #f0e8df;border-radius:10px;padding:10px 14px;cursor:pointer;transition:all .15s;width:100%}
.estado-btn:hover{border-color:#f97316}
.estado-btn.selected-activo{border-color:#16a34a;background:#f0fdf4}
.estado-btn.selected-inactivo{border-color:#dc2626;background:#fef2f2}
.modal-footer{display:flex;gap:10px;margin-top:4px}
.btn-submit{flex:1;background:#f97316;color:#fff;border:none;padding:12px;border-radius:50px;font-size:.9rem;font-weight:800;cursor:pointer;transition:background .15s}
.btn-submit:hover{background:#ea580c}
.btn-cancel{background:#fff;color:#6b5c4e;border:1.5px solid #f0e8df;padding:12px 18px;border-radius:50px;font-size:.85rem;font-weight:600;cursor:pointer;transition:border-color .15s}
.btn-cancel:hover{border-color:#f97316;color:#f97316}
</style>

<div class="breadcrumb">
    <a href="{{ route('admin.inicio') }}">🏠 Dashboard</a> &nbsp;/&nbsp; <span>Proveedores</span>
</div>

<div class="page-header">
    <div class="page-header-title">Gestión de <span>Proveedores</span></div>
    <button class="btn-agregar" onclick="abrirModal('modalAgregar')">+ Agregar Proveedor</button>
</div>

@if(session('success'))
    <div class="alert alert-success">✔ {{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="alert alert-error">✕ {{ session('error') }}</div>
@endif

<div class="main-card">
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Nombre</th>
                <th>Teléfono</th>
                <th>Correo</th>
                <th>Dirección</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($proveedores as $i => $prov)
                <tr>
                    <td class="td-num">{{ $i + 1 }}</td>
                    <td class="td-nombre">{{ $prov->nombre }}</td>
                    <td>{{ $prov->telefono ?? '—' }}</td>
                    <td>{{ $prov->correo ?? '—' }}</td>
                    <td>{{ $prov->direccion ?? '—' }}</td>
                    <td>
                        @if(strtolower($prov->estado ?? 'activo') === 'activo')
                            <span class="badge-activo">● Activo</span>
                        @else
                            <span class="badge-inactivo">● Inactivo</span>
                        @endif
                    </td>
                    <td>
                        <div style="display:flex;gap:6px;">
                            <button class="btn-icon btn-edit" title="Editar"
                                onclick="abrirModalEditar(
                                    {{ $prov->id_proveedor }},
                                    '{{ addslashes($prov->nombre) }}',
                                    '{{ addslashes($prov->telefono ?? '') }}',
                                    '{{ addslashes($prov->correo ?? '') }}',
                                    '{{ addslashes($prov->direccion ?? '') }}',
                                    '{{ $prov->estado ?? 'Activo' }}'
                                )">✏</button>
                            <form method="POST" action="{{ route('admin.proveedores.destroy', $prov->id_proveedor) }}"
                                  onsubmit="return confirm('¿Eliminar a {{ addslashes($prov->nombre) }}?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-icon btn-del" title="Eliminar">🗑</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="empty-state">No hay proveedores registrados aún.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- MODAL AGREGAR --}}
<div class="modal-overlay" id="modalAgregar">
    <div class="modal-box">
        <button class="modal-close" onclick="cerrarModal('modalAgregar')">✕</button>
        <div class="modal-title">🚚 Agregar <span>Proveedor</span></div>

        @if($errors->store->any())
            <div class="alert alert-error" style="margin-bottom:16px;">
                @foreach($errors->store->all() as $e)<p>• {{ $e }}</p>@endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('admin.proveedores.store') }}">
            @csrf
            <div class="field-wrap">
                <label class="field-label">Nombre *</label>
                <input type="text" name="nombre" class="field-input" value="{{ old('nombre') }}" placeholder="Ej. Juan Pérez" required>
            </div>
            <div class="field-row">
                <div class="field-wrap">
                    <label class="field-label">Teléfono</label>
                    <input type="text" name="telefono" class="field-input" value="{{ old('telefono') }}" placeholder="3001234567">
                </div>
                <div class="field-wrap">
                    <label class="field-label">Correo</label>
                    <input type="email" name="correo" class="field-input" value="{{ old('correo') }}" placeholder="correo@ejemplo.com">
                </div>
            </div>
            <div class="field-wrap">
                <label class="field-label">Dirección</label>
                <input type="text" name="direccion" class="field-input" value="{{ old('direccion') }}" placeholder="Calle 1 #2-3">
            </div>
            <div class="field-wrap">
                <label class="field-label">Estado</label>
                <input type="hidden" name="estado" id="agregar-estado" value="Activo">
                <div class="estado-grid">
                    <button type="button" class="estado-btn selected-activo" id="agregar-btn-activo"
                            onclick="seleccionarEstado('agregar','Activo')">
                        <span>✔</span><span style="font-size:.85rem;font-weight:700;color:#16a34a;">Activo</span>
                    </button>
                    <button type="button" class="estado-btn" id="agregar-btn-inactivo"
                            onclick="seleccionarEstado('agregar','Inactivo')">
                        <span>✕</span><span style="font-size:.85rem;font-weight:700;color:#dc2626;">Inactivo</span>
                    </button>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn-submit">✔ Guardar Proveedor</button>
                <button type="button" class="btn-cancel" onclick="cerrarModal('modalAgregar')">Cancelar</button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL EDITAR --}}
<div class="modal-overlay" id="modalEditar">
    <div class="modal-box">
        <button class="modal-close" onclick="cerrarModal('modalEditar')">✕</button>
        <div class="modal-title">✏ Editar <span>Proveedor</span></div>

        @if($errors->update->any())
            <div class="alert alert-error" style="margin-bottom:16px;">
                @foreach($errors->update->all() as $e)<p>• {{ $e }}</p>@endforeach
            </div>
        @endif

        <form method="POST" id="formEditar" action="">
            @csrf @method('PUT')
            <div class="field-wrap">
                <label class="field-label">Nombre *</label>
                <input type="text" name="nombre" id="edit-nombre" class="field-input" required>
            </div>
            <div class="field-row">
                <div class="field-wrap">
                    <label class="field-label">Teléfono</label>
                    <input type="text" name="telefono" id="edit-telefono" class="field-input">
                </div>
                <div class="field-wrap">
                    <label class="field-label">Correo</label>
                    <input type="email" name="correo" id="edit-correo" class="field-input">
                </div>
            </div>
            <div class="field-wrap">
                <label class="field-label">Dirección</label>
                <input type="text" name="direccion" id="edit-direccion" class="field-input">
            </div>
            <div class="field-wrap">
                <label class="field-label">Estado</label>
                <input type="hidden" name="estado" id="editar-estado" value="Activo">
                <div class="estado-grid">
                    <button type="button" class="estado-btn" id="editar-btn-activo"
                            onclick="seleccionarEstado('editar','Activo')">
                        <span>✔</span><span style="font-size:.85rem;font-weight:700;color:#16a34a;">Activo</span>
                    </button>
                    <button type="button" class="estado-btn" id="editar-btn-inactivo"
                            onclick="seleccionarEstado('editar','Inactivo')">
                        <span>✕</span><span style="font-size:.85rem;font-weight:700;color:#dc2626;">Inactivo</span>
                    </button>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn-submit">✔ Guardar Cambios</button>
                <button type="button" class="btn-cancel" onclick="cerrarModal('modalEditar')">Cancelar</button>
            </div>
        </form>
    </div>
</div>

<script>
function abrirModal(id){ document.getElementById(id).classList.add('open'); }
function cerrarModal(id){ document.getElementById(id).classList.remove('open'); }

function seleccionarEstado(prefix, valor) {
    document.getElementById(prefix+'-estado').value = valor;
    document.getElementById(prefix+'-btn-activo').className   = 'estado-btn' + (valor==='Activo'?' selected-activo':'');
    document.getElementById(prefix+'-btn-inactivo').className = 'estado-btn' + (valor==='Inactivo'?' selected-inactivo':'');
}

function abrirModalEditar(id, nombre, telefono, correo, direccion, estado) {
    document.getElementById('edit-nombre').value    = nombre;
    document.getElementById('edit-telefono').value  = telefono;
    document.getElementById('edit-correo').value    = correo;
    document.getElementById('edit-direccion').value = direccion;
    document.getElementById('formEditar').action    = '/admin/proveedores/' + id;
    seleccionarEstado('editar', estado);
    abrirModal('modalEditar');
}

document.querySelectorAll('.modal-overlay').forEach(function(o){
    o.addEventListener('click', function(e){ if(e.target===this) cerrarModal(this.id); });
});

@if($errors->store->any())
    document.addEventListener('DOMContentLoaded', function(){ abrirModal('modalAgregar'); });
@endif
@if($errors->update->any())
    document.addEventListener('DOMContentLoaded', function(){ abrirModal('modalEditar'); });
@endif
</script>
@endsection
