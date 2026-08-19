@extends(auth()->check() && auth()->user()->role_id == 2 ? 'layouts.cajero' : 'layouts.admin')
@section('title', 'Ventas')
@section('page-title', 'Ventas')
@section('content')
@php $rp = (auth()->check() && auth()->user()->role_id == 2) ? 'cajero' : 'admin'; @endphp
<style>
.breadcrumb{font-size:.78rem;color:#9ca3af;margin-bottom:16px}.breadcrumb a{color:#9ca3af;text-decoration:none}.breadcrumb a:hover,.breadcrumb span{color:#f97316;font-weight:600}
.page-header{display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:24px;gap:16px;flex-wrap:wrap}
.page-header-text h1{font-size:1.5rem;font-weight:800;color:#2d1f14}
.page-header-text p{font-size:.82rem;color:#9ca3af;margin-top:4px}
.btn-nueva{display:flex;align-items:center;gap:8px;background:#f97316;color:#fff;padding:11px 22px;border-radius:12px;font-size:.85rem;font-weight:700;border:none;white-space:nowrap;cursor:pointer;transition:background .15s}
.btn-nueva:hover{background:#ea580c}
.metrics-row{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:24px}
.metric-box{background:#fff;border-radius:14px;border:1px solid #f0e8df;padding:18px 20px;display:flex;align-items:center;gap:14px}
.metric-box-icon{width:44px;height:44px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1.3rem;flex-shrink:0}
.bg-orange{background:#fff7ed}.bg-green{background:#f0fdf4}.bg-blue{background:#eff6ff}.bg-red{background:#fef2f2}
.metric-box-label{font-size:.68rem;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:#9ca3af}
.metric-box-value{font-size:1.6rem;font-weight:800;color:#2d1f14;line-height:1.1}
.metric-box-value.green{color:#16a34a}.metric-box-value.red{color:#dc2626}
.metric-box-sub{font-size:.72rem;color:#9ca3af;margin-top:2px}
.toolbar{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:24px;flex-wrap:wrap}
.filtros{display:flex;gap:8px;flex-wrap:wrap}
.btn-filtro{padding:8px 18px;border-radius:20px;font-size:.8rem;font-weight:600;text-decoration:none;border:1.5px solid transparent;transition:all .15s;display:flex;align-items:center;gap:6px}
.btn-filtro.active{background:#f97316;color:#fff;border-color:#f97316}
.btn-filtro:not(.active){background:#fff;color:#6b5c4e;border-color:#f0e8df}
.btn-filtro:not(.active):hover{border-color:#f97316;color:#f97316}
.search-wrap{display:flex;align-items:center;gap:8px;background:#fff;border:1.5px solid #f0e8df;border-radius:10px;padding:8px 14px;min-width:240px}
.search-wrap input{border:none;outline:none;font-size:.82rem;color:#374151;background:transparent;flex:1}
.search-wrap input::placeholder{color:#9ca3af}
.alert{padding:12px 16px;border-radius:10px;font-size:.82rem;margin-bottom:16px}
.alert-success{background:#f0fdf4;border:1px solid #bbf7d0;color:#16a34a}
.alert-error{background:#fef2f2;border:1px solid #fecaca;color:#dc2626}
.dia-group{margin-bottom:20px}
.dia-header{background:#f97316;color:#fff;border-radius:12px 12px 0 0;padding:14px 20px;display:flex;align-items:center;justify-content:space-between}
.dia-header-left{display:flex;align-items:center;gap:10px}
.dia-header-title{font-size:.95rem;font-weight:700}
.dia-header-sub{font-size:.72rem;opacity:.85;margin-top:2px}
.dia-header-total{font-size:1rem;font-weight:800}
.ventas-table-wrap{background:#fff;border:1px solid #f0e8df;border-top:none;border-radius:0 0 12px 12px;overflow:hidden}
table{width:100%;border-collapse:collapse}
thead th{font-size:.68rem;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:#9ca3af;padding:10px 16px;text-align:left;border-bottom:1px solid #f0e8df;background:#fafafa}
tbody tr{border-bottom:1px solid #f9f5f0;transition:background .1s}
tbody tr:last-child{border-bottom:none}
tbody tr:hover{background:#fffaf7}
tbody td{padding:12px 16px;font-size:.82rem;color:#374151;vertical-align:middle}
.td-id{font-weight:700;color:#f97316}
.td-hora{color:#9ca3af}
.cajero-cell{display:flex;align-items:center;gap:8px}
.cajero-avatar{width:30px;height:30px;background:linear-gradient(135deg,#fb923c,#f97316);border-radius:8px;color:#fff;font-size:.7rem;font-weight:800;display:flex;align-items:center;justify-content:center;flex-shrink:0}
.badge-metodo{display:inline-flex;align-items:center;gap:5px;background:#f0fdf4;color:#16a34a;font-size:.72rem;font-weight:700;padding:4px 10px;border-radius:20px}
.badge-estado{display:inline-flex;align-items:center;gap:5px;font-size:.72rem;font-weight:700;padding:4px 10px;border-radius:20px}
.badge-completada{background:#f0fdf4;color:#16a34a}
.badge-anulada{background:#fef2f2;color:#dc2626}
.badge-pendiente{background:#fef3c7;color:#d97706}
.td-total{font-weight:700;color:#2d1f14}
.btn-accion{width:32px;height:32px;border-radius:8px;display:inline-flex;align-items:center;justify-content:center;font-size:.85rem;text-decoration:none;border:none;cursor:pointer;transition:all .15s}
.btn-ver{background:#f0f9ff;color:#0284c7}.btn-ver:hover{background:#e0f2fe}
.btn-anular{background:#fef2f2;color:#dc2626}.btn-anular:hover{background:#fee2e2}
.empty-state{padding:48px;text-align:center;color:#b5a99a;font-size:.88rem}
.modal-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,.45);z-index:1000;align-items:center;justify-content:center;padding:16px}
.modal-overlay.open{display:flex}
.modal-box{background:#fff;border-radius:18px;width:100%;max-width:640px;padding:28px 30px;position:relative;max-height:90vh;overflow-y:auto;box-shadow:0 20px 60px rgba(0,0,0,.18)}
.modal-close{position:absolute;top:14px;right:18px;background:none;border:none;font-size:1.2rem;color:#9ca3af;cursor:pointer}
.modal-close:hover{color:#374151}
.modal-title{font-size:1.1rem;font-weight:800;color:#2d1f14;margin-bottom:20px}
.mf-section-title{font-size:.68rem;font-weight:700;text-transform:uppercase;letter-spacing:.1em;color:#b5a99a;border-bottom:1px solid #f0e8df;padding-bottom:6px;margin-bottom:12px}
.mf-label{display:block;font-size:.68rem;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:#6b7280;margin-bottom:6px}
.mf-input{width:100%;background:#f9f5f0;border:1.5px solid #f0e8df;border-radius:9px;padding:9px 12px;font-size:.83rem;color:#374151;outline:none;transition:border-color .15s}
.mf-input:focus{border-color:#f97316;background:#fff}
.mf-metodos-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(130px,1fr));gap:10px;margin-top:4px}
.mf-metodo-btn{display:flex;align-items:center;gap:10px;background:#fdf8f3;border:2px solid #f0e8df;border-radius:14px;padding:14px 16px;cursor:pointer;transition:all .15s;text-align:left;width:100%}
.mf-metodo-btn:hover{border-color:#f97316;background:#fff7ed}
.mf-metodo-btn.selected{border-color:#f97316;background:#fff7ed;box-shadow:0 0 0 3px rgba(249,115,22,.15)}
.mf-metodo-icon{font-size:1.4rem;flex-shrink:0}
.mf-metodo-nombre{font-size:.88rem;font-weight:700;color:#2d1f14}
.mf-producto-row{display:flex;gap:8px;align-items:flex-end;margin-bottom:8px}
.mf-btn-remove{width:34px;height:34px;border-radius:8px;background:#fef2f2;color:#dc2626;border:none;cursor:pointer;font-size:.9rem;display:flex;align-items:center;justify-content:center;flex-shrink:0}
.mf-btn-remove:hover{background:#fee2e2}
.mf-btn-add{display:inline-flex;align-items:center;gap:6px;background:#fff7ed;color:#f97316;border:1.5px dashed #fb923c;border-radius:9px;padding:8px 16px;font-size:.8rem;font-weight:600;cursor:pointer;margin-top:4px}
.mf-btn-add:hover{background:#ffe0cc}
.mf-total-box{display:flex;align-items:center;justify-content:space-between;background:#fff7ed;border:1.5px solid #fed7aa;border-radius:10px;padding:14px 18px;margin-top:16px}
.mf-btn-submit{flex:1;background:#f97316;color:#fff;border:none;padding:14px;border-radius:50px;font-size:1rem;font-weight:800;cursor:pointer}
.mf-btn-submit:hover{background:#ea580c}
.mf-btn-cancel{background:#fff;color:#6b5c4e;border:1.5px solid #f0e8df;padding:11px 18px;border-radius:50px;font-size:.85rem;font-weight:600;cursor:pointer}
.mf-btn-cancel:hover{border-color:#f97316;color:#f97316}
@media(max-width:1100px){.metrics-row{grid-template-columns:repeat(2,1fr)}}
@media(max-width:640px){.metrics-row{grid-template-columns:1fr}}
</style>

<div class="breadcrumb">
    <a href="{{ route($rp.'.inicio') }}">🏠 Dashboard</a> &nbsp;›&nbsp; <span>Ventas</span>
</div>

<div class="page-header">
    <div class="page-header-text"><h1>Gestión de Ventas</h1><p>Registro y seguimiento de todas las transacciones</p></div>
    <button onclick="abrirModalVenta()" class="btn-nueva">+ Nueva Venta</button>
</div>

@if(session('success'))<div class="alert alert-success">✔ {{ session('success') }}</div>@endif
@if(session('error'))<div class="alert alert-error">✕ {{ session('error') }}</div>@endif

<div class="metrics-row">
    <div class="metric-box"><div class="metric-box-icon bg-orange">🧾</div><div><div class="metric-box-label">Total Ventas</div><div class="metric-box-value">{{ $totalVentas }}</div><div class="metric-box-sub">en el período</div></div></div>
    <div class="metric-box"><div class="metric-box-icon bg-green">💵</div><div><div class="metric-box-label">Ingresos</div><div class="metric-box-value green">${{ number_format($ingresos,0,',','.') }}</div><div class="metric-box-sub">completados</div></div></div>
    <div class="metric-box"><div class="metric-box-icon bg-blue">📅</div><div><div class="metric-box-label">Ventas Hoy</div><div class="metric-box-value">{{ $ventasHoy }}</div><div class="metric-box-sub">{{ \Carbon\Carbon::today()->format('d/m/Y') }}</div></div></div>
    <div class="metric-box"><div class="metric-box-icon bg-red">🚫</div><div><div class="metric-box-label">Anuladas</div><div class="metric-box-value red">{{ $anuladas }}</div><div class="metric-box-sub">en el período</div></div></div>
</div>

<div class="toolbar">
    <div class="filtros">
        <a href="{{ route($rp.'.ventas', ['filtro'=>'todas','buscar'=>$buscar]) }}" class="btn-filtro {{ $filtro==='todas'?'active':'' }}">≡ Todas</a>
        <a href="{{ route($rp.'.ventas', ['filtro'=>'hoy','buscar'=>$buscar]) }}"    class="btn-filtro {{ $filtro==='hoy'?'active':'' }}">📅 Hoy</a>
        <a href="{{ route($rp.'.ventas', ['filtro'=>'semana','buscar'=>$buscar]) }}" class="btn-filtro {{ $filtro==='semana'?'active':'' }}">📆 Esta semana</a>
        <a href="{{ route($rp.'.ventas', ['filtro'=>'mes','buscar'=>$buscar]) }}"    class="btn-filtro {{ $filtro==='mes'?'active':'' }}">🗓 Este mes</a>
    </div>
    <form method="GET" action="{{ route($rp.'.ventas') }}" style="display:flex;gap:8px;align-items:center;">
        <input type="hidden" name="filtro" value="{{ $filtro }}">
        <div class="search-wrap"><span>🔍</span><input type="text" name="buscar" value="{{ $buscar }}" placeholder="Buscar # venta o cajero..."></div>
        <button type="submit" style="background:#f97316;color:#fff;border:none;padding:9px 16px;border-radius:10px;cursor:pointer;font-weight:700;font-size:.8rem;">Buscar</button>
    </form>
</div>

@forelse($ventasPorDia as $fecha => $ventas)
    @php
        $carbonFecha = $fecha !== 'sin-fecha' ? \Carbon\Carbon::parse($fecha) : null;
        $totalDia = $ventas->where('estado','!=','anulada')->sum('total');
    @endphp
    <div class="dia-group">
        <div class="dia-header">
            <div class="dia-header-left"><span>📅</span>
                <div>
                    <div class="dia-header-title">{{ $carbonFecha ? ucfirst($carbonFecha->locale('es')->isoFormat('dddd')).' — '.$carbonFecha->format('d/m/Y') : 'Sin fecha' }}</div>
                    <div class="dia-header-sub">{{ $ventas->count() }} {{ $ventas->count()===1?'venta registrada':'ventas registradas' }}</div>
                </div>
            </div>
            <div><div style="font-size:.7rem;opacity:.8;text-align:right;">INGRESOS DEL DÍA</div><div class="dia-header-total">${{ number_format($totalDia,0,',','.') }}</div></div>
        </div>
        <div class="ventas-table-wrap">
            <table>
                <thead><tr><th># VENTA</th><th>HORA</th><th>CAJERO</th><th>MÉTODO</th><th>TOTAL</th><th>ESTADO</th><th>ACCIÓN</th></tr></thead>
                <tbody>
                    @foreach($ventas as $venta)
                        @php
                            $estado = strtolower($venta->estado ?? 'pendiente');
                            $bc = match($estado){ 'completada'=>'badge-completada','anulada'=>'badge-anulada',default=>'badge-pendiente' };
                            $nombre = $venta->usuario->name ?? 'Sin cajero';
                            $ini = substr(strtoupper(implode('',array_map(fn($p)=>substr($p,0,1),explode(' ',$nombre)))),0,2);
                        @endphp
                        <tr>
                            <td class="td-id">#{{ str_pad($venta->id_venta,4,'0',STR_PAD_LEFT) }}</td>
                            <td><div class="td-hora">{{ $venta->fecha?$venta->fecha->format('H:i'):'—' }}</div></td>
                            <td><div class="cajero-cell"><div class="cajero-avatar">{{ $ini }}</div>{{ $nombre }}</div></td>
                            <td><span class="badge-metodo">💳 {{ $venta->metodoPago->nombre ?? '—' }}</span></td>
                            <td class="td-total">${{ number_format($venta->total??0,0,',','.') }}</td>
                            <td><span class="badge-estado {{ $bc }}">● {{ ucfirst($estado) }}</span></td>
                            <td>
                                <div style="display:flex;gap:6px;">
                                    <a href="{{ route($rp.'.ventas.show',$venta->id_venta) }}" class="btn-accion btn-ver" title="Ver">👁</a>
                                    @if($estado!=='anulada')
                                        <form method="POST" action="{{ route($rp.'.ventas.destroy',$venta->id_venta) }}" onsubmit="return confirm('¿Anular?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn-accion btn-anular" title="Anular">🚫</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@empty
    <div class="empty-state">
        <div style="font-size:2.5rem;margin-bottom:12px;">🧾</div>
        <p>No hay ventas registradas para este período.</p>
        <button onclick="abrirModalVenta()" class="btn-nueva" style="margin-top:16px;">+ Registrar primera venta</button>
    </div>
@endforelse

<div class="modal-overlay" id="modalNuevaVenta">
    <div class="modal-box">
        <button class="modal-close" onclick="cerrarModalVenta()">✕</button>
        <div class="modal-title">🧾 Nueva Venta</div>
        @if($errors->any())<div class="alert alert-error" style="margin-bottom:16px;">@foreach($errors->all() as $e)<p>• {{ $e }}</p>@endforeach</div>@endif
        <form method="POST" action="{{ route($rp.'.ventas.store') }}">
            @csrf
            <div class="mf-section-title">Método de pago</div>
            <input type="hidden" name="id_metodo_pago" id="mf-metodo-hidden" value="{{ old('id_metodo_pago') }}">
            <div class="mf-metodos-grid" style="margin-bottom:14px;">
                @php $iconosPago=['efectivo'=>'💵','nequi'=>'📱','daviplata'=>'💜','tarjeta'=>'💳','transferencia'=>'🏦']; @endphp
                @foreach($metodosPago as $metodo)
                    @php $icon=$iconosPago[strtolower($metodo->nombre)]??'💰'; @endphp
                    <button type="button" class="mf-metodo-btn {{ old('id_metodo_pago')==$metodo->id_metodo_pago?'selected':'' }}" data-id="{{ $metodo->id_metodo_pago }}" onclick="mfSeleccionarMetodo(this,{{ $metodo->id_metodo_pago }})">
                        <span class="mf-metodo-icon">{{ $icon }}</span><span class="mf-metodo-nombre">{{ $metodo->nombre }}</span>
                    </button>
                @endforeach
            </div>
            <div class="mf-section-title">Productos</div>
            <div id="mf-productos-container">
                <div class="mf-producto-row" data-index="0">
                    <div style="flex:1;min-width:0;"><label class="mf-label">Producto</label>
                        <select name="productos[0][id_producto]" class="mf-input mf-select-producto" required onchange="mfActualizarSubtotal(this)">
                            <option value="">— Selecciona —</option>
                            @foreach($productos as $producto)<option value="{{ $producto->id_producto }}" data-precio="{{ $producto->precio }}">{{ $producto->nombre }} — ${{ number_format($producto->precio,0,',','.') }}</option>@endforeach
                        </select>
                    </div>
                    <div style="width:80px;flex-shrink:0;"><label class="mf-label">Cant.</label><input type="number" name="productos[0][cantidad]" class="mf-input mf-input-cantidad" value="1" min="1" required onchange="mfActualizarTotal()"></div>
                    <div style="width:100px;flex-shrink:0;"><label class="mf-label">Subtotal</label><input type="text" class="mf-input mf-input-subtotal" value="$0" readonly style="background:#f0fdf4;color:#16a34a;font-weight:700;"></div>
                    <div style="padding-top:22px;"><button type="button" class="mf-btn-remove" onclick="mfEliminarFila(this)">✕</button></div>
                </div>
            </div>
            <button type="button" class="mf-btn-add" onclick="mfAgregarProducto()">+ Agregar producto</button>
            <div class="mf-total-box">
                <span style="font-size:.82rem;font-weight:600;color:#6b5c4e;">TOTAL A COBRAR</span>
                <span style="font-size:1.4rem;font-weight:800;color:#f97316;" id="mf-total-display">$0</span>
            </div>
            <div style="display:flex;gap:10px;margin-top:16px;">
                <button type="submit" class="mf-btn-submit">✔ Registrar Venta</button>
                <button type="button" class="mf-btn-cancel" onclick="cerrarModalVenta()">Cancelar</button>
            </div>
        </form>
    </div>
</div>

<script>
var mfProductos={@foreach($productos as $p)'{{ $p->id_producto }}':{nombre:'{{ addslashes($p->nombre) }}',precio:{{ $p->precio }}},@endforeach};
var mfIndice=1;
function abrirModalVenta(){document.getElementById('modalNuevaVenta').classList.add('open');}
function cerrarModalVenta(){document.getElementById('modalNuevaVenta').classList.remove('open');}
document.getElementById('modalNuevaVenta').addEventListener('click',function(e){if(e.target===this)cerrarModalVenta();});
function mfSeleccionarMetodo(btn,id){document.querySelectorAll('.mf-metodo-btn').forEach(function(b){b.classList.remove('selected');});btn.classList.add('selected');document.getElementById('mf-metodo-hidden').value=id;}
function mfAgregarProducto(){
    var c=document.getElementById('mf-productos-container'),opts='';
    for(var id in mfProductos){var p=mfProductos[id];opts+='<option value="'+id+'" data-precio="'+p.precio+'">'+p.nombre+' \u2014 $'+Number(p.precio).toLocaleString('es-CO')+'<\/option>';}
    var f=document.createElement('div');f.className='mf-producto-row';
    f.innerHTML='<div style="flex:1;min-width:0;"><label class="mf-label">Producto<\/label><select name="productos['+mfIndice+'][id_producto]" class="mf-input mf-select-producto" required onchange="mfActualizarSubtotal(this)"><option value="">— Selecciona —<\/option>'+opts+'<\/select><\/div>'+
        '<div style="width:80px;flex-shrink:0;"><label class="mf-label">Cant.<\/label><input type="number" name="productos['+mfIndice+'][cantidad]" class="mf-input mf-input-cantidad" value="1" min="1" required onchange="mfActualizarTotal()"><\/div>'+
        '<div style="width:100px;flex-shrink:0;"><label class="mf-label">Subtotal<\/label><input type="text" class="mf-input mf-input-subtotal" value="$0" readonly style="background:#f0fdf4;color:#16a34a;font-weight:700;"><\/div>'+
        '<div style="padding-top:22px;"><button type="button" class="mf-btn-remove" onclick="mfEliminarFila(this)">✕<\/button><\/div>';
    c.appendChild(f);mfIndice++;
}
function mfEliminarFila(btn){if(document.querySelectorAll('.mf-producto-row').length<=1)return;btn.closest('.mf-producto-row').remove();mfActualizarTotal();}
function mfActualizarSubtotal(sel){var f=sel.closest('.mf-producto-row'),c=parseInt(f.querySelector('.mf-input-cantidad').value)||0,p=parseFloat(sel.options[sel.selectedIndex].dataset.precio||0);f.querySelector('.mf-input-subtotal').value='$'+(p*c).toLocaleString('es-CO');mfActualizarTotal();}
function mfActualizarTotal(){var t=0;document.querySelectorAll('.mf-producto-row').forEach(function(f){var s=f.querySelector('.mf-select-producto'),c=parseInt(f.querySelector('.mf-input-cantidad').value)||0,p=parseFloat(s.options[s.selectedIndex].dataset.precio||0);t+=p*c;f.querySelector('.mf-input-subtotal').value='$'+(p*c).toLocaleString('es-CO');});document.getElementById('mf-total-display').textContent='$'+t.toLocaleString('es-CO');}
@if($errors->any())document.addEventListener('DOMContentLoaded',function(){abrirModalVenta();});@endif
</script>
@endsection
