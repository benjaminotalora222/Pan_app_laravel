@extends(auth()->user()->role_id == 1 ? 'layouts.admin' : 'layouts.cajero')
@section('title','Productos')
@section('page-title','Productos')
@section('content')
@php $rp = auth()->user()->role_id == 1 ? 'admin' : 'cajero'; @endphp
<style>
.breadcrumb{font-size:.78rem;color:#9ca3af;margin-bottom:20px}
.breadcrumb a{color:#9ca3af;text-decoration:none}
.breadcrumb a:hover,.breadcrumb span{color:#f97316;font-weight:600}
.page-header{display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:24px;gap:16px;flex-wrap:wrap}
.page-header-text h1{font-size:1.5rem;font-weight:800;color:#2d1f14}
.page-header-text h1 span{color:#f97316}
.page-header-text p{font-size:.82rem;color:#9ca3af;margin-top:4px}
.btn-agregar{display:inline-flex;align-items:center;gap:8px;background:#f97316;color:#fff;border:none;padding:11px 22px;border-radius:50px;font-size:.85rem;font-weight:700;cursor:pointer;transition:background .15s;white-space:nowrap}
.btn-agregar:hover{background:#ea580c}
.alert{padding:12px 16px;border-radius:10px;font-size:.82rem;margin-bottom:20px}
.alert-success{background:#f0fdf4;border:1px solid #bbf7d0;color:#16a34a}
.alert-error{background:#fef2f2;border:1px solid #fecaca;color:#dc2626}
/* Grid de tarjetas */
.productos-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:20px}
.producto-card{background:#fff;border-radius:16px;border:1px solid #f0e8df;overflow:hidden;transition:box-shadow .15s}
.producto-card:hover{box-shadow:0 8px 24px rgba(0,0,0,.08)}
.card-img-wrap{position:relative;height:160px;overflow:hidden;background:#f9f5f0}
.card-img-wrap img{width:100%;height:100%;object-fit:cover}
.card-img-placeholder{width:100%;height:100%;display:flex;align-items:center;justify-content:center;font-size:2.5rem}
.badge-categoria{position:absolute;top:10px;left:10px;background:rgba(255,255,255,.9);color:#6b5c4e;font-size:.65rem;font-weight:700;padding:3px 10px;border-radius:20px;backdrop-filter:blur(4px)}
.card-body{padding:14px 16px}
.card-nombre{font-size:.95rem;font-weight:800;color:#2d1f14;margin-bottom:2px}
.card-desc{font-size:.72rem;color:#9ca3af;margin-bottom:10px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.card-footer{display:flex;align-items:center;justify-content:space-between;margin-bottom:12px}
.card-precio{font-size:1rem;font-weight:800;color:#f97316}
.card-unidad{font-size:.7rem;background:#f9f5f0;color:#9ca3af;padding:3px 8px;border-radius:6px;font-weight:600}
.card-actions{display:flex;gap:8px}
.btn-editar{display:flex;align-items:center;gap:5px;flex:1;justify-content:center;background:#f9f5f0;color:#374151;border:none;padding:8px;border-radius:8px;font-size:.78rem;font-weight:600;cursor:pointer;transition:background .15s}
.btn-editar:hover{background:#f0e8df}
.btn-eliminar{width:34px;height:34px;background:#fef2f2;color:#dc2626;border:none;border-radius:8px;cursor:pointer;font-size:.85rem;display:flex;align-items:center;justify-content:center;transition:background .15s;flex-shrink:0}
.btn-eliminar:hover{background:#fee2e2}
.empty-state{text-align:center;padding:60px 20px;color:#b5a99a;font-size:.88rem}
.empty-icon{font-size:3rem;margin-bottom:12px}
/* Modal */
.modal-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,.45);z-index:1000;align-items:center;justify-content:center;padding:16px}
.modal-overlay.open{display:flex}
.modal-box{background:#fff;border-radius:18px;width:100%;max-width:520px;padding:28px 30px;position:relative;max-height:90vh;overflow-y:auto;box-shadow:0 20px 60px rgba(0,0,0,.18)}
.modal-close{position:absolute;top:14px;right:18px;background:none;border:none;font-size:1.2rem;color:#9ca3af;cursor:pointer}
.modal-close:hover{color:#374151}
.modal-title{font-size:1.05rem;font-weight:800;color:#2d1f14;margin-bottom:20px}
.modal-title span{color:#f97316}
.field-label{display:block;font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:#6b7280;margin-bottom:7px}
.field-wrap{margin-bottom:16px}
.field-input{width:100%;background:#f9f5f0;border:1.5px solid #f0e8df;border-radius:10px;padding:10px 14px;font-size:.875rem;color:#374151;outline:none;transition:border-color .15s}
.field-input:focus{border-color:#f97316;background:#fff}
.field-row{display:grid;grid-template-columns:1fr 1fr;gap:12px}
.img-preview-wrap{width:100%;height:120px;background:#f9f5f0;border:1.5px dashed #f0e8df;border-radius:10px;display:flex;align-items:center;justify-content:center;overflow:hidden;margin-bottom:8px;cursor:pointer}
.img-preview-wrap img{width:100%;height:100%;object-fit:cover}
.img-preview-placeholder{font-size:2rem;color:#d1c4bb}
.modal-footer{display:flex;gap:10px;margin-top:4px}
.btn-submit{flex:1;background:#f97316;color:#fff;border:none;padding:12px;border-radius:50px;font-size:.9rem;font-weight:800;cursor:pointer;transition:background .15s}
.btn-submit:hover{background:#ea580c}
.btn-cancel{background:#fff;color:#6b5c4e;border:1.5px solid #f0e8df;padding:12px 18px;border-radius:50px;font-size:.85rem;font-weight:600;cursor:pointer;transition:border-color .15s}
.btn-cancel:hover{border-color:#f97316;color:#f97316}
@media(max-width:600px){.productos-grid{grid-template-columns:repeat(2,1fr)}}
</style>

<div class="breadcrumb">
    <a href="{{ route($rp.'.inicio') }}">🏠 Dashboard</a> &nbsp;/&nbsp; <span>Productos</span>
</div>

<div class="page-header">
    <div class="page-header-text">
        <h1>Gestión de <span>Productos</span></h1>
        <p>{{ $productos->count() }} {{ $productos->count() === 1 ? 'producto registrado' : 'productos registrados' }}</p>
    </div>
    @if(auth()->user()->role_id == 1)
        <button class="btn-agregar" onclick="abrirModalAgregar()">+ Agregar Producto</button>
    @endif
</div>

@if(session('success'))
    <div class="alert alert-success">✔ {{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="alert alert-error">✕ {{ session('error') }}</div>
@endif

@if($productos->isEmpty())
    <div class="empty-state">
        <div class="empty-icon">🍞</div>
        <p>No hay productos registrados aún.</p>
        <button class="btn-agregar" onclick="abrirModalAgregar()" style="margin-top:16px;">+ Agregar primer producto</button>
    </div>
@else
    <div class="productos-grid">
        @foreach($productos as $producto)
            <div class="producto-card">
                <div class="card-img-wrap">
                    @if($producto->imagen)
                        <img src="{{ asset('storage/'.$producto->imagen) }}" alt="{{ $producto->nombre }}">
                    @else
                        <div class="card-img-placeholder">🍞</div>
                    @endif
                    @if($producto->categoria)
                        <span class="badge-categoria">{{ $producto->categoria }}</span>
                    @endif
                </div>
                <div class="card-body">
                    <div class="card-nombre">{{ $producto->nombre }}</div>
                    <div class="card-desc">{{ $producto->descripcion ?: 'Sin descripción' }}</div>
                    <div class="card-footer">
                        <span class="card-precio">${{ number_format($producto->precio, 0, ',', '.') }}</span>
                        @if($producto->unidad_medida)
                            <span class="card-unidad">{{ $producto->unidad_medida }}</span>
                        @endif
                    </div>
                    <div class="card-actions">
                        @if(auth()->user()->role_id == 1)
                            <button class="btn-editar" onclick="abrirModalEditar(
                                {{ $producto->id_producto }},
                                '{{ addslashes($producto->nombre) }}',
                                '{{ addslashes($producto->descripcion ?? '') }}',
                                '{{ addslashes($producto->categoria ?? '') }}',
                                {{ $producto->precio }},
                                '{{ addslashes($producto->unidad_medida ?? '') }}',
                                '{{ $producto->imagen ? asset('storage/'.$producto->imagen) : '' }}'
                            )">✏ Editar</button>
                            <form method="POST" action="{{ route('admin.productos.destroy', $producto->id_producto) }}"
                                  onsubmit="return confirm('¿Eliminar {{ addslashes($producto->nombre) }}?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-eliminar" title="Eliminar">🗑</button>
                            </form>
                        @else
                            <span style="font-size:.75rem;color:#9ca3af;padding:8px;">Solo lectura</span>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif

{{-- MODAL AGREGAR --}}
<div class="modal-overlay" id="modalAgregar">
    <div class="modal-box">
        <button class="modal-close" onclick="cerrarModal('modalAgregar')">✕</button>
        <div class="modal-title">🍞 Agregar <span>Producto</span></div>

        @if($errors->store->any())
            <div class="alert alert-error" style="margin-bottom:16px;">
                @foreach($errors->store->all() as $e)<p>• {{ $e }}</p>@endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('admin.productos.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="field-wrap">
                <label class="field-label">Imagen del producto</label>
                <div class="img-preview-wrap" onclick="document.getElementById('img-nueva').click()">
                    <div class="img-preview-placeholder" id="preview-nueva">📷</div>
                </div>
                <input type="file" name="imagen" id="img-nueva" accept="image/*" style="display:none;"
                       onchange="previewImagen(this,'preview-nueva')">
                <div style="font-size:.7rem;color:#9ca3af;">Click para seleccionar (máx. 2MB)</div>
            </div>

            <div class="field-wrap">
                <label class="field-label">Nombre *</label>
                <input type="text" name="nombre" class="field-input" value="{{ old('nombre') }}" placeholder="Ej. Pan de bono" required>
            </div>

            <div class="field-wrap">
                <label class="field-label">Descripción</label>
                <input type="text" name="descripcion" class="field-input" value="{{ old('descripcion') }}" placeholder="Descripción breve">
            </div>

            <div class="field-row">
                <div class="field-wrap">
                    <label class="field-label">Categoría</label>
                    <input type="text" name="categoria" class="field-input" value="{{ old('categoria') }}" placeholder="Ej. Pan, Torta">
                </div>
                <div class="field-wrap">
                    <label class="field-label">Unidad de Medida</label>
                    <input type="text" name="unidad_medida" class="field-input" value="{{ old('unidad_medida') }}" placeholder="Ej. Unidad, Docena">
                </div>
            </div>

            <div class="field-wrap">
                <label class="field-label">Precio *</label>
                <input type="number" name="precio" class="field-input" value="{{ old('precio') }}" placeholder="0" min="0" step="1" required>
            </div>

            <div class="modal-footer">
                <button type="submit" class="btn-submit">✔ Guardar Producto</button>
                <button type="button" class="btn-cancel" onclick="cerrarModal('modalAgregar')">Cancelar</button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL EDITAR --}}
<div class="modal-overlay" id="modalEditar">
    <div class="modal-box">
        <button class="modal-close" onclick="cerrarModal('modalEditar')">✕</button>
        <div class="modal-title">✏ Editar <span>Producto</span></div>

        @if($errors->update->any())
            <div class="alert alert-error" style="margin-bottom:16px;">
                @foreach($errors->update->all() as $e)<p>• {{ $e }}</p>@endforeach
            </div>
        @endif

        <form method="POST" id="formEditar" action="" enctype="multipart/form-data">
            @csrf @method('PUT')

            <div class="field-wrap">
                <label class="field-label">Imagen del producto</label>
                <div class="img-preview-wrap" onclick="document.getElementById('img-editar').click()">
                    <img id="preview-editar-img" src="" alt="" style="display:none;width:100%;height:100%;object-fit:cover;">
                    <div class="img-preview-placeholder" id="preview-editar-placeholder">📷</div>
                </div>
                <input type="file" name="imagen" id="img-editar" accept="image/*" style="display:none;"
                       onchange="previewImagenEditar(this)">
                <div style="font-size:.7rem;color:#9ca3af;">Click para cambiar imagen (máx. 2MB)</div>
            </div>

            <div class="field-wrap">
                <label class="field-label">Nombre *</label>
                <input type="text" name="nombre" id="edit-nombre" class="field-input" required>
            </div>

            <div class="field-wrap">
                <label class="field-label">Descripción</label>
                <input type="text" name="descripcion" id="edit-descripcion" class="field-input">
            </div>

            <div class="field-row">
                <div class="field-wrap">
                    <label class="field-label">Categoría</label>
                    <input type="text" name="categoria" id="edit-categoria" class="field-input">
                </div>
                <div class="field-wrap">
                    <label class="field-label">Unidad de Medida</label>
                    <input type="text" name="unidad_medida" id="edit-unidad" class="field-input">
                </div>
            </div>

            <div class="field-wrap">
                <label class="field-label">Precio *</label>
                <input type="number" name="precio" id="edit-precio" class="field-input" min="0" step="1" required>
            </div>

            <div class="modal-footer">
                <button type="submit" class="btn-submit">✔ Guardar Cambios</button>
                <button type="button" class="btn-cancel" onclick="cerrarModal('modalEditar')">Cancelar</button>
            </div>
        </form>
    </div>
</div>

<script>
function abrirModalAgregar() {
    document.getElementById('modalAgregar').classList.add('open');
}
function cerrarModal(id) {
    document.getElementById(id).classList.remove('open');
}
function abrirModalEditar(id, nombre, descripcion, categoria, precio, unidad, imagenUrl) {
    document.getElementById('edit-nombre').value     = nombre;
    document.getElementById('edit-descripcion').value= descripcion;
    document.getElementById('edit-categoria').value  = categoria;
    document.getElementById('edit-precio').value     = precio;
    document.getElementById('edit-unidad').value     = unidad;
    document.getElementById('formEditar').action     = '/admin/productos/' + id;
    // Imagen preview
    var img  = document.getElementById('preview-editar-img');
    var ph   = document.getElementById('preview-editar-placeholder');
    if (imagenUrl) {
        img.src = imagenUrl;
        img.style.display = 'block';
        ph.style.display  = 'none';
    } else {
        img.style.display = 'none';
        ph.style.display  = 'flex';
    }
    document.getElementById('modalEditar').classList.add('open');
}
function previewImagen(input, previewId) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            var wrap = input.closest('.field-wrap').querySelector('.img-preview-wrap');
            wrap.innerHTML = '<img src="'+e.target.result+'" style="width:100%;height:100%;object-fit:cover;">';
        };
        reader.readAsDataURL(input.files[0]);
    }
}
function previewImagenEditar(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            var img = document.getElementById('preview-editar-img');
            var ph  = document.getElementById('preview-editar-placeholder');
            img.src = e.target.result;
            img.style.display = 'block';
            ph.style.display  = 'none';
        };
        reader.readAsDataURL(input.files[0]);
    }
}
document.querySelectorAll('.modal-overlay').forEach(function(o) {
    o.addEventListener('click', function(e) {
        if (e.target === this) cerrarModal(this.id);
    });
});
@if($errors->store->any())
    document.addEventListener('DOMContentLoaded', function(){ abrirModalAgregar(); });
@endif
@if($errors->update->any())
    document.addEventListener('DOMContentLoaded', function(){ document.getElementById('modalEditar').classList.add('open'); });
@endif
</script>
@endsection
