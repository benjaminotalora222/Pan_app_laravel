@extends('layouts.admin')
@section('title','Insumos')
@section('page-title','Insumos')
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
tbody td{padding:13px 20px;font-size:.83rem;color:#374151;vertical-align:middle}
.td-num{color:#b5a99a;font-weight:600}
.td-nombre{font-weight:700;color:#2d1f14}
.badge-unidad{display:inline-block;background:#fff0e6;color:#f97316;font-size:.7rem;font-weight:700;padding:3px 10px;border-radius:20px}
.badge-proveedor{display:inline-flex;align-items:center;gap:5px;background:#f0fdf4;color:#16a34a;font-size:.72rem;font-weight:600;padding:4px 10px;border-radius:20px}
.btn-icon{width:34px;height:34px;border-radius:8px;display:inline-flex;align-items:center;justify-content:center;font-size:.85rem;border:none;cursor:pointer;transition:all .15s}
.btn-edit{background:#fff7ed;color:#f97316}.btn-edit:hover{background:#ffe0cc}
.btn-del{background:#fef2f2;color:#dc2626}.btn-del:hover{background:#fee2e2}
.empty-state{padding:48px;text-align:center;color:#b5a99a;font-size:.88rem}
/* Modal */
.modal-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,.45);z-index:1000;align-items:center;justify-content:center;padding:16px}
.modal-overlay.open{display:flex}
.modal-box{background:#fff;border-radius:20px;width:100%;max-width:500px;padding:30px 32px;position:relative;max-height:90vh;overflow-y:auto;box-shadow:0 24px 64px rgba(0,0,0,.18)}
.modal-close{position:absolute;top:16px;right:18px;width:32px;height:32px;background:#f9f5f0;border:none;border-radius:50%;font-size:1rem;color:#9ca3af;cursor:pointer;display:flex;align-items:center;justify-content:center}
.modal-close:hover{background:#f0e8df;color:#374151}
.modal-title{font-size:1.1rem;font-weight:800;color:#2d1f14;margin-bottom:4px}
.modal-title span{color:#f97316}
.modal-subtitle{font-size:.78rem;color:#9ca3af;margin-bottom:22px}
.field-label{display:block;font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:#6b7280;margin-bottom:7px}
.field-label .opt{font-size:.68rem;font-weight:400;color:#9ca3af;text-transform:none;letter-spacing:0}
.field-label .req{color:#f97316}
.field-wrap{margin-bottom:16px}
.field-input{width:100%;background:#fdf8f3;border:1.5px solid #f0e8df;border-radius:12px;padding:11px 14px;font-size:.875rem;color:#374151;outline:none;transition:border-color .15s}
.field-input:focus{border-color:#f97316;background:#fff}
.field-input-icon{display:flex;align-items:center;gap:8px;background:#fdf8f3;border:1.5px solid #f0e8df;border-radius:12px;padding:11px 14px;transition:border-color .15s}
.field-input-icon:focus-within{border-color:#f97316;background:#fff}
.field-input-icon input,.field-input-icon select,.field-input-icon textarea{border:none;background:transparent;outline:none;font-size:.875rem;color:#374151;flex:1}
.field-input-icon .icon{font-size:.85rem;flex-shrink:0}
textarea.field-input{resize:none;height:80px}
.field-row{display:grid;grid-template-columns:1fr 1fr;gap:12px}
.modal-footer{display:flex;gap:10px;margin-top:8px}
.btn-submit{flex:1;background:#f97316;color:#fff;border:none;padding:13px;border-radius:50px;font-size:.92rem;font-weight:800;cursor:pointer;transition:background .15s}
.btn-submit:hover{background:#ea580c}
.btn-cancel{background:#fff;color:#6b5c4e;border:1.5px solid #f0e8df;padding:13px 20px;border-radius:50px;font-size:.85rem;font-weight:600;cursor:pointer;transition:border-color .15s}
.btn-cancel:hover{border-color:#f97316;color:#f97316}
</style>

<div class="breadcrumb">
    <a href="{{ route('admin.inicio') }}">🏠 Dashboard</a> &nbsp;/&nbsp; <span>Insumos</span>
</div>

<div class="page-header">
    <div class="page-header-title">Gestión de <span>Insumos</span></div>
    <button class="btn-agregar" onclick="abrirModal('modalAgregar')">+ Agregar Insumo</button>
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
                <th>Descripción</th>
                <th>Unidad de Medida</th>
                <th>Proveedor</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($insumos as $i => $insumo)
                <tr>
                    <td class="td-num">{{ $i + 1 }}</td>
                    <td class="td-nombre">{{ $insumo->nombre }}</td>
                    <td style="color:#6b7280;">{{ $insumo->descripcion ?? '—' }}</td>
                    <td><span class="badge-unidad">{{ $insumo->unidad_medida ?? '—' }}</span></td>
                    <td>
                        @if($insumo->proveedor)
                            <span class="badge-proveedor">🚚 {{ $insumo->proveedor->nombre }}</span>
                        @else
                            <span style="color:#b5a99a;font-size:.78rem;">Sin proveedor</span>
                        @endif
                    </td>
                    <td>
                        <div style="display:flex;gap:6px;">
                            <button class="btn-icon btn-edit" title="Editar"
                                onclick="abrirModalEditar(
                                    {{ $insumo->id_insumo }},
                                    '{{ addslashes($insumo->nombre) }}',
                                    '{{ addslashes($insumo->descripcion ?? '') }}',
                                    '{{ addslashes($insumo->unidad_medida ?? '') }}',
                                    {{ $insumo->id_proveedor ?? 'null' }}
                                )">✏</button>
                            <form method="POST" action="{{ route('admin.insumos.destroy', $insumo->id_insumo) }}"
                                  onsubmit="return confirm('¿Eliminar {{ addslashes($insumo->nombre) }}?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-icon btn-del" title="Eliminar">🗑</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="empty-state">No hay insumos registrados aún.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- MODAL AGREGAR --}}
<div class="modal-overlay" id="modalAgregar">
    <div class="modal-box">
        <button class="modal-close" onclick="cerrarModal('modalAgregar')">✕</button>
        <div class="modal-title">Nuevo <span>Insumo</span></div>
        <div class="modal-subtitle">Registra un nuevo insumo</div>

        @if($errors->store->any())
            <div class="alert alert-error" style="margin-bottom:16px;">
                @foreach($errors->store->all() as $e)<p>• {{ $e }}</p>@endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('admin.insumos.store') }}">
            @csrf
            <div class="field-wrap">
                <label class="field-label">Nombre <span class="req">*</span></label>
                <div class="field-input-icon">
                    <span class="icon">🌾</span>
                    <input type="text" name="nombre" value="{{ old('nombre') }}" placeholder="Ej. Harina de trigo" required>
                </div>
            </div>
            <div class="field-wrap">
                <label class="field-label">Descripción <span class="opt">(opcional)</span></label>
                <textarea name="descripcion" class="field-input" placeholder="Descripción breve...">{{ old('descripcion') }}</textarea>
            </div>
            <div class="field-row">
                <div class="field-wrap">
                    <label class="field-label">Unidad <span class="req">*</span></label>
                    <div class="field-input-icon">
                        <span class="icon">✏</span>
                        <select name="unidad_medida" required>
                            <option value="">-- Selecciona --</option>
                            @foreach(['Kilo','Gramo','Litro','Mililitro','Unidad','Docena','Libra','Arroba','Bulto'] as $u)
                                <option value="{{ $u }}" {{ old('unidad_medida')===$u?'selected':'' }}>{{ $u }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="field-wrap">
                    <label class="field-label">Proveedor <span class="opt">(opcional)</span></label>
                    <div class="field-input-icon">
                        <span class="icon">🚚</span>
                        <select name="id_proveedor">
                            <option value="">-- Sin proveedor --</option>
                            @foreach($proveedores as $prov)
                                <option value="{{ $prov->id_proveedor }}" {{ old('id_proveedor')==$prov->id_proveedor?'selected':'' }}>
                                    {{ $prov->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn-submit">+ Crear Insumo</button>
                <button type="button" class="btn-cancel" onclick="cerrarModal('modalAgregar')">Cancelar</button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL EDITAR --}}
<div class="modal-overlay" id="modalEditar">
    <div class="modal-box">
        <button class="modal-close" onclick="cerrarModal('modalEditar')">✕</button>
        <div class="modal-title">Editar <span>Insumo</span></div>
        <div class="modal-subtitle">Modifica los datos del insumo</div>

        @if($errors->update->any())
            <div class="alert alert-error" style="margin-bottom:16px;">
                @foreach($errors->update->all() as $e)<p>• {{ $e }}</p>@endforeach
            </div>
        @endif

        <form method="POST" id="formEditar" action="">
            @csrf @method('PUT')
            <div class="field-wrap">
                <label class="field-label">Nombre <span class="req">*</span></label>
                <div class="field-input-icon">
                    <span class="icon">🌾</span>
                    <input type="text" name="nombre" id="edit-nombre" required>
                </div>
            </div>
            <div class="field-wrap">
                <label class="field-label">Descripción <span class="opt">(opcional)</span></label>
                <textarea name="descripcion" id="edit-descripcion" class="field-input" placeholder="Descripción breve..."></textarea>
            </div>
            <div class="field-row">
                <div class="field-wrap">
                    <label class="field-label">Unidad <span class="req">*</span></label>
                    <div class="field-input-icon">
                        <span class="icon">✏</span>
                        <select name="unidad_medida" id="edit-unidad" required>
                            <option value="">-- Selecciona --</option>
                            @foreach(['Kilo','Gramo','Litro','Mililitro','Unidad','Docena','Libra','Arroba','Bulto'] as $u)
                                <option value="{{ $u }}">{{ $u }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="field-wrap">
                    <label class="field-label">Proveedor <span class="opt">(opcional)</span></label>
                    <div class="field-input-icon">
                        <span class="icon">🚚</span>
                        <select name="id_proveedor" id="edit-proveedor">
                            <option value="">-- Sin proveedor --</option>
                            @foreach($proveedores as $prov)
                                <option value="{{ $prov->id_proveedor }}">{{ $prov->nombre }}</option>
                            @endforeach
                        </select>
                    </div>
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

function abrirModalEditar(id, nombre, descripcion, unidad, proveedorId) {
    document.getElementById('edit-nombre').value      = nombre;
    document.getElementById('edit-descripcion').value = descripcion;
    document.getElementById('edit-unidad').value      = unidad;
    document.getElementById('edit-proveedor').value   = proveedorId || '';
    document.getElementById('formEditar').action      = '/admin/insumos/' + id;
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
