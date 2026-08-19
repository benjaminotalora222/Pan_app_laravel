@extends('layouts.admin')
@section('title','Inventario')
@section('page-title','Inventario')
@section('content')
<style>
.breadcrumb{font-size:.78rem;color:#9ca3af;margin-bottom:20px}
.breadcrumb a{color:#9ca3af;text-decoration:none}
.breadcrumb a:hover,.breadcrumb span{color:#f97316;font-weight:600}
.metrics-row{display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:28px}
.metric-box{background:#fff;border-radius:14px;border:1px solid #f0e8df;padding:20px 24px;display:flex;align-items:center;gap:16px}
.metric-icon{width:48px;height:48px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1.4rem;flex-shrink:0}
.bg-brown{background:#fef3c7}.bg-green{background:#f0fdf4}.bg-red{background:#fef2f2}
.metric-label{font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:#9ca3af}
.metric-value{font-size:1.8rem;font-weight:800;color:#2d1f14;line-height:1.1}
.main-card{background:#fff;border-radius:16px;border:1px solid #f0e8df;overflow:hidden}
.main-card-header{display:flex;align-items:center;justify-content:space-between;padding:20px 24px;border-bottom:1px solid #f9f5f0;gap:12px;flex-wrap:wrap}
.card-title{font-size:1.05rem;font-weight:700;color:#2d1f14}
.card-title span{color:#f97316}
.alert{padding:12px 16px;border-radius:10px;font-size:.82rem;margin-bottom:16px}
.alert-success{background:#f0fdf4;border:1px solid #bbf7d0;color:#16a34a}
.alert-error{background:#fef2f2;border:1px solid #fecaca;color:#dc2626}
table{width:100%;border-collapse:collapse}
thead th{font-size:.67rem;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:#9ca3af;padding:10px 20px;text-align:left;border-bottom:1px solid #f0e8df;background:#fafafa}
tbody tr{border-bottom:1px solid #f9f5f0;transition:background .1s}
tbody tr:last-child{border-bottom:none}
tbody tr:hover{background:#fffaf7}
tbody td{padding:13px 20px;font-size:.83rem;color:#374151;vertical-align:middle}
.td-num{color:#b5a99a;font-weight:600}
.insumo-nombre{font-weight:700;color:#2d1f14;font-size:.88rem}
.insumo-desc{font-size:.72rem;color:#9ca3af;margin-top:2px}
.td-cantidad{font-size:1rem;font-weight:800;color:#2d1f14}
.badge-ok{display:inline-flex;align-items:center;gap:5px;background:#f0fdf4;color:#16a34a;font-size:.72rem;font-weight:700;padding:4px 10px;border-radius:20px}
.badge-bajo{display:inline-flex;align-items:center;gap:5px;background:#fef3c7;color:#d97706;font-size:.72rem;font-weight:700;padding:4px 10px;border-radius:20px}
.btn-icon{width:34px;height:34px;border-radius:8px;display:inline-flex;align-items:center;justify-content:center;font-size:.9rem;border:none;cursor:pointer;transition:all .15s;text-decoration:none}
.btn-ajustar{background:#fff7ed;color:#f97316}.btn-ajustar:hover{background:#ffe0cc}
.btn-historial{background:#f0f9ff;color:#0284c7}.btn-historial:hover{background:#e0f2fe}
.btn-ajustar-header{display:inline-flex;align-items:center;gap:8px;background:#f97316;color:#fff;border:none;padding:10px 22px;border-radius:50px;font-size:.85rem;font-weight:700;cursor:pointer;transition:background .15s}
.btn-ajustar-header:hover{background:#ea580c}
.empty-state{padding:48px;text-align:center;color:#b5a99a;font-size:.88rem}
/* Modal */
.modal-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,.45);z-index:1000;align-items:center;justify-content:center;padding:16px}
.modal-overlay.open{display:flex}
.modal-box{background:#fff;border-radius:18px;width:100%;max-width:440px;padding:28px 30px;position:relative;box-shadow:0 20px 60px rgba(0,0,0,.18)}
.modal-close{position:absolute;top:14px;right:18px;background:none;border:none;font-size:1.2rem;color:#9ca3af;cursor:pointer}
.modal-close:hover{color:#374151}
.modal-title{font-size:1.05rem;font-weight:800;color:#2d1f14;margin-bottom:4px}
.modal-subtitle{font-size:.78rem;color:#9ca3af;margin-bottom:20px}
.field-label{display:block;font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:#6b7280;margin-bottom:7px}
.field-wrap{margin-bottom:16px}
.field-input{width:100%;background:#f9f5f0;border:1.5px solid #f0e8df;border-radius:10px;padding:10px 14px;font-size:.875rem;color:#374151;outline:none;transition:border-color .15s}
.field-input:focus{border-color:#f97316;background:#fff}
/* Tipo selector */
.tipo-grid{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-top:4px}
.tipo-btn{display:flex;align-items:center;gap:10px;background:#f9f5f0;border:2px solid #f0e8df;border-radius:12px;padding:12px 14px;cursor:pointer;transition:all .15s;width:100%}
.tipo-btn:hover{border-color:#f97316;background:#fff7ed}
.tipo-btn.selected{border-color:#f97316;background:#fff7ed;box-shadow:0 0 0 3px rgba(249,115,22,.12)}
.tipo-icon{font-size:1.2rem;flex-shrink:0}
.tipo-nombre{font-size:.85rem;font-weight:700;color:#2d1f14}
.tipo-desc{font-size:.68rem;color:#9ca3af;margin-top:1px}
.modal-footer{display:flex;gap:10px;margin-top:20px}
.btn-submit{flex:1;background:#f97316;color:#fff;border:none;padding:12px;border-radius:50px;font-size:.9rem;font-weight:800;cursor:pointer;transition:background .15s}
.btn-submit:hover{background:#ea580c}
.btn-cancel{background:#fff;color:#6b5c4e;border:1.5px solid #f0e8df;padding:12px 18px;border-radius:50px;font-size:.85rem;font-weight:600;cursor:pointer;transition:border-color .15s}
.btn-cancel:hover{border-color:#f97316;color:#f97316}
@media(max-width:800px){.metrics-row{grid-template-columns:1fr}}
</style>

<div class="breadcrumb">
    <a href="{{ route('admin.inicio') }}">🏠 Dashboard</a> &nbsp;/&nbsp; <span>Inventario</span>
</div>

@if(session('success'))
    <div class="alert alert-success">✔ {{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="alert alert-error">✕ {{ session('error') }}</div>
@endif

<div class="metrics-row">
    <div class="metric-box">
        <div class="metric-icon bg-brown">📦</div>
        <div>
            <div class="metric-label">Total Insumos</div>
            <div class="metric-value">{{ $totalInsumos }}</div>
        </div>
    </div>
    <div class="metric-box">
        <div class="metric-icon bg-green">✅</div>
        <div>
            <div class="metric-label">Stock Suficiente</div>
            <div class="metric-value">{{ $stockSuficiente }}</div>
        </div>
    </div>
    <div class="metric-box">
        <div class="metric-icon bg-red">⚠️</div>
        <div>
            <div class="metric-label">Stock Bajo (≤5)</div>
            <div class="metric-value" style="{{ $stockBajo>0?'color:#d97706':'' }}">{{ $stockBajo }}</div>
        </div>
    </div>
</div>

<div class="main-card">
    <div class="main-card-header">
        <div class="card-title">Control de <span>Inventario</span></div>
        <button onclick="abrirModalAjuste(null,null,null)" class="btn-ajustar-header">+ Ajustar Stock</button>
    </div>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Insumo</th>
                <th>Proveedor</th>
                <th>Unidad</th>
                <th>Cantidad</th>
                <th>Estado</th>
                <th>Actualizado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($insumos as $i => $insumo)
                @php
                    $stock   = $insumo->inventario;
                    $cantidad = $stock->cantidad_actual ?? 0;
                    $esBajo  = $cantidad <= 5;
                @endphp
                <tr>
                    <td class="td-num">{{ $i + 1 }}</td>
                    <td>
                        <div class="insumo-nombre">{{ $insumo->nombre }}</div>
                        @if($insumo->descripcion)
                            <div class="insumo-desc">{{ $insumo->descripcion }}</div>
                        @endif
                    </td>
                    <td>{{ $insumo->proveedor->nombre ?? '—' }}</td>
                    <td>{{ $insumo->unidad_medida ?? '—' }}</td>
                    <td class="td-cantidad">{{ $cantidad }}</td>
                    <td>
                        @if($esBajo)
                            <span class="badge-bajo">⚠ Bajo</span>
                        @else
                            <span class="badge-ok">✔ OK</span>
                        @endif
                    </td>
                    <td style="font-size:.75rem;color:#9ca3af;">
                        {{ $stock && $stock->fecha_actualizacion ? \Carbon\Carbon::parse($stock->fecha_actualizacion)->format('d/m/Y H:i') : '—' }}
                    </td>
                    <td>
                        <div style="display:flex;gap:6px;">
                            @if($stock)
                                <button type="button" class="btn-icon btn-ajustar" title="Ajustar stock"
                                    onclick="abrirModalAjuste({{ $stock->id_inventario }}, '{{ addslashes($insumo->nombre) }}', {{ $cantidad }})">
                                    ✏
                                </button>
                            @endif
                            <a href="{{ route('admin.inventario.historial', $insumo->id_insumo) }}"
                               class="btn-icon btn-historial" title="Ver historial">📋</a>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="empty-state">No hay insumos registrados aún.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- MODAL AJUSTE DE STOCK --}}
<div class="modal-overlay" id="modalAjuste">
    <div class="modal-box">
        <button class="modal-close" onclick="cerrarModalAjuste()">✕</button>
        <div style="margin-bottom:20px;">
            <div class="modal-title">Ajustar <span style="color:#f97316;">Stock</span></div>
            <div class="modal-subtitle">Registra entradas o salidas de inventario</div>
        </div>

        <form method="POST" id="formAjuste" action="/admin/inventario/__ID__/ajustar">
            @csrf @method('PATCH')

            {{-- Selector de insumo --}}
            <div class="field-wrap">
                <label class="field-label">Insumo <span style="color:#f97316;">*</span></label>
                <select name="_insumo_inventario_id" id="ajuste-insumo-select" class="field-input" required
                        onchange="actualizarAccionForm(this)">
                    <option value="">🌾 — Selecciona un insumo —</option>
                    @foreach($insumosConInventario as $ins)
                        <option value="{{ $ins->inventario->id_inventario }}"
                                data-stock="{{ $ins->inventario->cantidad_actual }}">
                            {{ $ins->nombre }} (stock: {{ $ins->inventario->cantidad_actual }} {{ $ins->unidad_medida }})
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Tipo de movimiento --}}
            <div class="field-wrap">
                <label class="field-label">Tipo de Movimiento <span style="color:#f97316;">*</span></label>
                <input type="hidden" name="tipo" id="ajuste-tipo-hidden" value="">
                <div class="tipo-grid">
                    <label class="tipo-btn" id="btn-entrada" onclick="seleccionarTipo('entrada')">
                        <input type="radio" name="_tipo_radio" value="entrada" style="accent-color:#f97316;">
                        <span class="tipo-icon">📥</span>
                        <div>
                            <div class="tipo-nombre" style="color:#16a34a;">Entrada</div>
                            <div class="tipo-desc">Suma al stock</div>
                        </div>
                    </label>
                    <label class="tipo-btn" id="btn-salida" onclick="seleccionarTipo('salida')">
                        <input type="radio" name="_tipo_radio" value="salida" style="accent-color:#f97316;">
                        <span class="tipo-icon">📤</span>
                        <div>
                            <div class="tipo-nombre" style="color:#dc2626;">Salida</div>
                            <div class="tipo-desc">Resta del stock</div>
                        </div>
                    </label>
                </div>
            </div>

            {{-- Cantidad y motivo --}}
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                <div class="field-wrap" style="margin-bottom:0;">
                    <label class="field-label">Cantidad <span style="color:#f97316;">*</span></label>
                    <div style="display:flex;align-items:center;background:#f9f5f0;border:1.5px solid #f0e8df;border-radius:10px;padding:0 12px;gap:8px;">
                        <span style="color:#9ca3af;font-size:.85rem;">#</span>
                        <input type="number" name="cantidad" class="field-input"
                               style="background:transparent;border:none;padding:10px 0;" min="1" placeholder="Ej. 10" required>
                    </div>
                </div>
                <div class="field-wrap" style="margin-bottom:0;">
                    <label class="field-label">Motivo <span style="color:#9ca3af;font-weight:400;text-transform:none;">(opcional)</span></label>
                    <input type="text" name="motivo" class="field-input" placeholder="Ej. Compra a proveedor">
                </div>
            </div>

            <div class="modal-footer">
                <button type="submit" class="btn-submit">💾 Guardar Ajuste</button>
                <button type="button" class="btn-cancel" onclick="cerrarModalAjuste()">Cancelar</button>
            </div>
        </form>
    </div>
</div>

<script>
function abrirModalAjuste(inventarioId, nombre, stockActual) {
    // Resetear
    document.getElementById('ajuste-insumo-select').value = '';
    document.getElementById('ajuste-tipo-hidden').value = '';
    document.getElementById('btn-entrada').classList.remove('selected');
    document.getElementById('btn-salida').classList.remove('selected');
    document.querySelectorAll('input[name="_tipo_radio"]').forEach(function(r){ r.checked = false; });
    // Si se pasa desde fila, preseleccionar
    if (inventarioId) {
        document.getElementById('ajuste-insumo-select').value = inventarioId;
        actualizarAccionForm(document.getElementById('ajuste-insumo-select'));
    }
    document.getElementById('modalAjuste').classList.add('open');
}
function cerrarModalAjuste() {
    document.getElementById('modalAjuste').classList.remove('open');
}
function actualizarAccionForm(select) {
    var id = select.value;
    if (id) {
        document.getElementById('formAjuste').action = '/admin/inventario/' + id + '/ajustar';
    }
}
function seleccionarTipo(tipo) {
    document.getElementById('ajuste-tipo-hidden').value = tipo;
    document.getElementById('btn-entrada').classList.toggle('selected', tipo === 'entrada');
    document.getElementById('btn-salida').classList.toggle('selected', tipo === 'salida');
    var radio = document.querySelector('input[name="_tipo_radio"][value="'+tipo+'"]');
    if (radio) radio.checked = true;
}
document.getElementById('modalAjuste').addEventListener('click', function(e) {
    if (e.target === this) cerrarModalAjuste();
});
</script>
@endsection
