@extends(auth()->user()->role_id == 1 ? 'layouts.admin' : 'layouts.cajero')
@section('title','Reportes')
@section('page-title','Reportes')
@section('content')
@php $rp = auth()->user()->role_id == 1 ? 'admin' : 'cajero'; @endphp
<style>
.breadcrumb{font-size:.78rem;color:#9ca3af;margin-bottom:20px}
.breadcrumb a{color:#9ca3af;text-decoration:none}
.breadcrumb a:hover,.breadcrumb span{color:#f97316;font-weight:600}
/* Header card */
.report-header-card{background:#fff;border-radius:16px;border:1px solid #f0e8df;padding:20px 24px;margin-bottom:20px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px}
.report-header-left h2{font-size:1.2rem;font-weight:800;color:#2d1f14}
.report-header-left h2 span{color:#f97316}
.report-header-left p{font-size:.78rem;color:#9ca3af;margin-top:3px}
.periodo-btns{display:flex;gap:8px;flex-wrap:wrap;align-items:center}
.btn-periodo{padding:8px 18px;border-radius:20px;font-size:.8rem;font-weight:600;text-decoration:none;border:1.5px solid #f0e8df;background:#fff;color:#6b5c4e;transition:all .15s}
.btn-periodo.active,.btn-periodo:hover{background:#f97316;color:#fff;border-color:#f97316}
.btn-exportar{display:inline-flex;align-items:center;gap:8px;background:#1a1a1a;color:#fff;border:none;padding:9px 18px;border-radius:10px;font-size:.82rem;font-weight:700;cursor:pointer;transition:background .15s}
.btn-exportar:hover{background:#333}
/* Tabs */
.tabs{display:flex;gap:4px;margin-bottom:20px;background:#f9f5f0;padding:4px;border-radius:12px;width:fit-content}
.tab-btn{padding:9px 20px;border-radius:9px;font-size:.83rem;font-weight:600;border:none;cursor:pointer;background:transparent;color:#6b5c4e;transition:all .15s;display:flex;align-items:center;gap:6px}
.tab-btn.active{background:#f97316;color:#fff;box-shadow:0 2px 8px rgba(249,115,22,.25)}
.tab-btn:not(.active):hover{background:#f0e8df}
/* Métricas */
.metrics-row{display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:20px}
.metric-box{background:#fff;border-radius:14px;border:1px solid #f0e8df;padding:20px 24px;display:flex;align-items:center;gap:16px}
.metric-icon{width:48px;height:48px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1.3rem;flex-shrink:0}
.bg-gray{background:#f3f4f6}.bg-orange{background:#fff7ed}.bg-purple{background:#f5f3ff}
.metric-label{font-size:.68rem;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:#9ca3af}
.metric-value{font-size:1.7rem;font-weight:800;color:#2d1f14;line-height:1.1}
.metric-value.orange{color:#f97316}
/* Tabla ventas */
.section-card{background:#fff;border-radius:14px;border:1px solid #f0e8df;overflow:hidden}
.section-card-header{padding:16px 22px;border-bottom:1px solid #f0e8df}
.section-card-title{font-size:.95rem;font-weight:700;color:#2d1f14}
.section-card-title span{color:#f97316}
table{width:100%;border-collapse:collapse}
thead th{font-size:.67rem;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:#9ca3af;padding:10px 20px;text-align:left;border-bottom:1px solid #f0e8df;background:#fafafa}
tbody tr{border-bottom:1px solid #f9f5f0;transition:background .1s}
tbody tr:last-child{border-bottom:none}
tbody tr:hover{background:#fffaf7}
tbody td{padding:12px 20px;font-size:.82rem;color:#374151;vertical-align:middle}
.td-id{font-weight:700;color:#f97316}
.badge-metodo{display:inline-flex;align-items:center;gap:4px;background:#f0fdf4;color:#16a34a;font-size:.7rem;font-weight:700;padding:3px 9px;border-radius:20px}
.td-total{font-weight:700;color:#2d1f14}
.empty-msg{padding:40px;text-align:center;color:#b5a99a;font-size:.85rem;font-style:italic}
/* Top productos */
.top-row{display:flex;align-items:center;gap:14px;padding:14px 22px;border-bottom:1px solid #f9f5f0}
.top-row:last-child{border-bottom:none}
.top-rank{width:28px;height:28px;border-radius:8px;background:#fff0e6;color:#f97316;font-size:.75rem;font-weight:800;display:flex;align-items:center;justify-content:center;flex-shrink:0}
.top-rank.gold{background:#fef3c7;color:#d97706}
.top-nombre{flex:1;font-size:.85rem;font-weight:600;color:#2d1f14}
.top-unidades{font-size:.75rem;color:#9ca3af;margin-right:12px}
.top-ingresos{font-size:.85rem;font-weight:700;color:#f97316}
/* Modal exportar */
.modal-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,.55);z-index:1000;align-items:center;justify-content:center;padding:16px}
.modal-overlay.open{display:flex}
.modal-box{background:#fff;border-radius:20px;width:100%;max-width:440px;overflow:hidden;box-shadow:0 24px 64px rgba(0,0,0,.2)}
.modal-header-dark{background:#1a0f08;padding:20px 24px;display:flex;align-items:center;gap:14px}
.modal-header-icon{width:44px;height:44px;background:rgba(255,255,255,.1);border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1.2rem}
.modal-header-text{flex:1}
.modal-header-title{font-size:1rem;font-weight:800;color:#fff}
.modal-header-sub{font-size:.75rem;color:rgba(255,255,255,.6);margin-top:2px}
.modal-close-dark{background:rgba(255,255,255,.1);border:none;width:32px;height:32px;border-radius:50%;color:#fff;font-size:.9rem;cursor:pointer;display:flex;align-items:center;justify-content:center}
.modal-close-dark:hover{background:rgba(255,255,255,.2)}
.modal-body{padding:24px}
.modal-section-label{font-size:.68rem;font-weight:700;text-transform:uppercase;letter-spacing:.1em;color:#f97316;margin-bottom:12px}
.export-option{display:flex;align-items:center;gap:14px;background:#fdf8f3;border:1.5px solid #f0e8df;border-radius:12px;padding:14px 16px;margin-bottom:10px;cursor:pointer;transition:border-color .15s;text-decoration:none}
.export-option:hover{border-color:#f97316}
.export-option:last-child{margin-bottom:0}
.export-icon{width:44px;height:44px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:1.2rem;flex-shrink:0}
.bg-exp-hoy{background:#fff0e6}.bg-exp-semana{background:#eff6ff}.bg-exp-mes{background:#f0fdf4}.bg-exp-todas{background:#f5f3ff}
.export-title{font-size:.88rem;font-weight:700;color:#2d1f14}
.export-sub{font-size:.72rem;color:#9ca3af;margin-top:2px}
.export-eye{color:#d1c4bb;font-size:.9rem;margin-left:auto}
.btn-cancelar-export{display:block;width:100%;margin-top:14px;background:#fdf8f3;border:1.5px solid #f0e8df;border-radius:12px;padding:12px;font-size:.85rem;font-weight:600;color:#6b5c4e;cursor:pointer;transition:all .15s;text-align:center}
.btn-cancelar-export:hover{border-color:#f97316;color:#f97316}
@media(max-width:900px){.metrics-row{grid-template-columns:repeat(2,1fr)}}
@media(max-width:600px){.metrics-row{grid-template-columns:1fr}}
</style>

<div class="breadcrumb">
    <a href="{{ route($rp.'.inicio') }}">🏠 Dashboard</a> &nbsp;/&nbsp; <span>Reportes</span>
</div>

{{-- Header con filtros de período --}}
<div class="report-header-card">
    <div class="report-header-left">
        <h2>Reportes <span>Generales</span></h2>
        <p>📅 {{ $labelPeriodo }}</p>
    </div>
    <div class="periodo-btns">
        <a href="{{ route($rp.'.reportes', ['periodo'=>'hoy','tab'=>$tab]) }}"
           class="btn-periodo {{ $periodo==='hoy'?'active':'' }}">Hoy</a>
        <a href="{{ route($rp.'.reportes', ['periodo'=>'semana','tab'=>$tab]) }}"
           class="btn-periodo {{ $periodo==='semana'?'active':'' }}">Esta semana</a>
        <a href="{{ route($rp.'.reportes', ['periodo'=>'mes','tab'=>$tab]) }}"
           class="btn-periodo {{ $periodo==='mes'?'active':'' }}">Este mes</a>
        <a href="{{ route($rp.'.reportes', ['periodo'=>'todas','tab'=>$tab]) }}"
           class="btn-periodo {{ $periodo==='todas'?'active':'' }}">Todas</a>
        <button class="btn-exportar" onclick="abrirModalExportar()">📄 Exportar PDF</button>
    </div>
</div>

{{-- Tabs --}}
<div class="tabs">
    <a href="{{ route($rp.'.reportes', ['periodo'=>$periodo,'tab'=>'ventas']) }}"
       class="tab-btn {{ $tab==='ventas'?'active':'' }}">🧾 Reporte de Ventas</a>
    <a href="{{ route($rp.'.reportes', ['periodo'=>$periodo,'tab'=>'productos']) }}"
       class="tab-btn {{ $tab==='productos'?'active':'' }}">🏆 Productos más vendidos</a>
</div>

{{-- TAB: VENTAS --}}
@if($tab === 'ventas')

    <div class="metrics-row">
        <div class="metric-box">
            <div class="metric-icon bg-gray">🧾</div>
            <div>
                <div class="metric-label">Ventas Completadas</div>
                <div class="metric-value">{{ $ventasCompletadas }}</div>
            </div>
        </div>
        <div class="metric-box">
            <div class="metric-icon bg-orange">💰</div>
            <div>
                <div class="metric-label">Total Ingresos</div>
                <div class="metric-value orange">${{ number_format($totalIngresos,0,',','.') }}</div>
            </div>
        </div>
        <div class="metric-box">
            <div class="metric-icon bg-purple">📊</div>
            <div>
                <div class="metric-label">Promedio por Venta</div>
                <div class="metric-value">${{ number_format($promedioPorVenta,0,',','.') }}</div>
            </div>
        </div>
    </div>

    <div class="section-card">
        <div class="section-card-header">
            <div class="section-card-title">Detalle de <span>Ventas</span></div>
        </div>
        <table>
            <thead>
                <tr>
                    <th># Venta</th>
                    <th>Fecha</th>
                    <th>Cajero</th>
                    <th>Método Pago</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @forelse($ventas as $venta)
                    <tr>
                        <td class="td-id">#{{ str_pad($venta->id_venta,4,'0',STR_PAD_LEFT) }}</td>
                        <td style="font-size:.75rem;color:#6b7280;">{{ $venta->fecha?$venta->fecha->format('d/m/Y H:i'):'—' }}</td>
                        <td>{{ $venta->usuario->name ?? '—' }}</td>
                        <td><span class="badge-metodo">{{ $venta->metodoPago->nombre ?? '—' }}</span></td>
                        <td class="td-total">${{ number_format($venta->total??0,0,',','.') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="empty-msg">📋 No hay ventas en este período.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

{{-- TAB: PRODUCTOS --}}
@else

    <div class="metrics-row" style="grid-template-columns:repeat(2,1fr);">
        <div class="metric-box">
            <div class="metric-icon bg-gray">🏆</div>
            <div>
                <div class="metric-label">Productos distintos</div>
                <div class="metric-value">{{ $topProductos->count() }}</div>
            </div>
        </div>
        <div class="metric-box">
            <div class="metric-icon bg-orange">📦</div>
            <div>
                <div class="metric-label">Total unidades vendidas</div>
                <div class="metric-value orange">{{ number_format($topProductos->sum('total_unidades'),0,',','.') }}</div>
            </div>
        </div>
    </div>

    <div class="section-card">
        <div class="section-card-header">
            <div class="section-card-title">Top <span>Productos</span> más vendidos</div>
        </div>
        @forelse($topProductos as $i => $prod)
            <div class="top-row">
                <div class="top-rank {{ $i===0?'gold':'' }}">{{ $i+1 }}</div>
                <div class="top-nombre">{{ $prod->nombre }}</div>
                <span class="top-unidades">{{ number_format($prod->total_unidades,0,',','.') }} uds.</span>
                <span class="top-ingresos">${{ number_format($prod->total_ingresos,0,',','.') }}</span>
            </div>
        @empty
            <div class="empty-msg">📋 No hay datos de productos para este período.</div>
        @endforelse
    </div>

@endif

{{-- MODAL SELECTOR DE PERÍODO --}}
<div class="modal-overlay" id="modalExportar">
    <div class="modal-box">
        <div class="modal-header-dark">
            <div class="modal-header-icon">📄</div>
            <div class="modal-header-text">
                <div class="modal-header-title">Exportar PDF</div>
                <div class="modal-header-sub">Selecciona el período a exportar</div>
            </div>
            <button class="modal-close-dark" onclick="cerrarModalExportar()">✕</button>
        </div>
        <div class="modal-body">
            <div class="modal-section-label">Período del Reporte</div>
            <div class="export-option" onclick="abrirReporte('hoy')">
                <div class="export-icon bg-exp-hoy">📅</div>
                <div>
                    <div class="export-title">Hoy</div>
                    <div class="export-sub">{{ \Carbon\Carbon::today()->format('d/m/Y') }}</div>
                </div>
                <span class="export-eye">👁</span>
            </div>
            <div class="export-option" onclick="abrirReporte('semana')">
                <div class="export-icon bg-exp-semana">🗓</div>
                <div>
                    <div class="export-title">Esta semana</div>
                    <div class="export-sub">{{ \Carbon\Carbon::now()->startOfWeek()->format('d/m/Y') }} — {{ \Carbon\Carbon::now()->endOfWeek()->format('d/m/Y') }}</div>
                </div>
                <span class="export-eye">👁</span>
            </div>
            <div class="export-option" onclick="abrirReporte('mes')">
                <div class="export-icon bg-exp-mes">📆</div>
                <div>
                    <div class="export-title">Este mes</div>
                    <div class="export-sub">{{ \Carbon\Carbon::now()->locale('es')->isoFormat('MMMM YYYY') }}</div>
                </div>
                <span class="export-eye">👁</span>
            </div>
            <div class="export-option" onclick="abrirReporte('todas')">
                <div class="export-icon bg-exp-todas">📋</div>
                <div>
                    <div class="export-title">Todas las ventas</div>
                    <div class="export-sub">Historial completo</div>
                </div>
                <span class="export-eye">👁</span>
            </div>
            <button class="btn-cancelar-export" onclick="cerrarModalExportar()">Cancelar</button>
        </div>
    </div>
</div>

{{-- MODAL VISOR DEL REPORTE (iframe) --}}
<div class="modal-overlay" id="modalVisor" style="z-index:1100;">
    <div style="background:#fff;border-radius:16px;width:100%;max-width:860px;height:90vh;display:flex;flex-direction:column;overflow:hidden;box-shadow:0 24px 64px rgba(0,0,0,.25);">
        <!-- Header del visor -->
        <div style="background:#1a0f08;padding:14px 20px;display:flex;align-items:center;justify-content:space-between;flex-shrink:0;">
            <div style="display:flex;align-items:center;gap:10px;">
                <div style="width:36px;height:36px;background:rgba(255,255,255,.1);border-radius:9px;display:flex;align-items:center;justify-content:center;font-size:1rem;">📄</div>
                <div>
                    <div style="font-size:.88rem;font-weight:700;color:#fff;" id="visor-titulo">Reporte</div>
                    <div style="font-size:.68rem;color:rgba(255,255,255,.5);">Usa el botón imprimir para guardar como PDF</div>
                </div>
            </div>
            <div style="display:flex;gap:8px;">
                <button onclick="imprimirIframe()" style="background:#f97316;color:#fff;border:none;padding:8px 16px;border-radius:8px;font-size:.8rem;font-weight:700;cursor:pointer;display:flex;align-items:center;gap:6px;">🖨 Imprimir / PDF</button>
                <button onclick="volverAlSelector()" style="background:rgba(255,255,255,.1);color:#fff;border:none;padding:8px 14px;border-radius:8px;font-size:.8rem;cursor:pointer;">← Volver</button>
                <button onclick="cerrarVisor()" style="background:rgba(255,255,255,.1);color:#fff;border:none;width:34px;height:34px;border-radius:50%;cursor:pointer;font-size:.9rem;">✕</button>
            </div>
        </div>
        <!-- iframe -->
        <iframe id="reporteIframe" src="" style="flex:1;border:none;background:#f9f5f0;"></iframe>
    </div>
</div>

<style>
.modal-overlay-visor-bg{background:rgba(0,0,0,.6)!important}
</style>

<script>
var reporteUrls = {
    hoy:    '{{ route($rp.'.reportes.imprimir', ['periodo'=>'hoy']) }}',
    semana: '{{ route($rp.'.reportes.imprimir', ['periodo'=>'semana']) }}',
    mes:    '{{ route($rp.'.reportes.imprimir', ['periodo'=>'mes']) }}',
    todas:  '{{ route($rp.'.reportes.imprimir', ['periodo'=>'todas']) }}'
};
var titulos = {
    hoy:    'Reporte — Hoy',
    semana: 'Reporte — Esta semana',
    mes:    'Reporte — Este mes',
    todas:  'Reporte — Todas las ventas'
};

function abrirModalExportar(){
    document.getElementById('modalExportar').classList.add('open');
}
function cerrarModalExportar(){
    document.getElementById('modalExportar').classList.remove('open');
}
function abrirReporte(periodo){
    cerrarModalExportar();
    document.getElementById('reporteIframe').src = reporteUrls[periodo];
    document.getElementById('visor-titulo').textContent = titulos[periodo];
    document.getElementById('modalVisor').classList.add('open');
}
function cerrarVisor(){
    document.getElementById('modalVisor').classList.remove('open');
    document.getElementById('reporteIframe').src = '';
}
function volverAlSelector(){
    cerrarVisor();
    setTimeout(function(){ abrirModalExportar(); }, 150);
}
function imprimirIframe(){
    var iframe = document.getElementById('reporteIframe');
    iframe.contentWindow.print();
}
document.getElementById('modalExportar').addEventListener('click',function(e){ if(e.target===this) cerrarModalExportar(); });
document.getElementById('modalVisor').addEventListener('click',function(e){ if(e.target===this) cerrarVisor(); });
</script>
@endsection
