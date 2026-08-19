@extends('layouts.admin')
@section('title','Historial — ' . $insumo->nombre)
@section('page-title','Inventario')
@section('content')
<style>
.breadcrumb{font-size:.78rem;color:#9ca3af;margin-bottom:20px}
.breadcrumb a{color:#9ca3af;text-decoration:none}
.breadcrumb a:hover,.breadcrumb span{color:#f97316;font-weight:600}
.info-card{background:#fff;border-radius:14px;border:1px solid #f0e8df;padding:20px 24px;display:flex;align-items:center;gap:20px;margin-bottom:24px;flex-wrap:wrap}
.info-icon{width:52px;height:52px;background:#fff7ed;border-radius:14px;display:flex;align-items:center;justify-content:center;font-size:1.5rem;flex-shrink:0}
.info-nombre{font-size:1.1rem;font-weight:800;color:#2d1f14}
.info-desc{font-size:.78rem;color:#9ca3af;margin-top:2px}
.info-stock{margin-left:auto;text-align:right}
.stock-label{font-size:.68rem;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:#9ca3af}
.stock-value{font-size:1.6rem;font-weight:800;color:#2d1f14}
.main-card{background:#fff;border-radius:16px;border:1px solid #f0e8df;overflow:hidden}
.main-card-header{padding:18px 24px;border-bottom:1px solid #f0e8df;display:flex;align-items:center;justify-content:space-between}
.card-title{font-size:1rem;font-weight:700;color:#2d1f14}
.card-title span{color:#f97316}
.btn-back{display:inline-flex;align-items:center;gap:6px;background:#fff;color:#6b5c4e;border:1.5px solid #f0e8df;padding:8px 16px;border-radius:10px;font-size:.8rem;font-weight:600;text-decoration:none;transition:all .15s}
.btn-back:hover{border-color:#f97316;color:#f97316}
table{width:100%;border-collapse:collapse}
thead th{font-size:.67rem;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:#9ca3af;padding:10px 20px;text-align:left;border-bottom:1px solid #f0e8df;background:#fafafa}
tbody tr{border-bottom:1px solid #f9f5f0;transition:background .1s}
tbody tr:last-child{border-bottom:none}
tbody tr:hover{background:#fffaf7}
tbody td{padding:13px 20px;font-size:.83rem;color:#374151;vertical-align:middle}
.badge-entrada{display:inline-flex;align-items:center;gap:5px;background:#f0fdf4;color:#16a34a;font-size:.75rem;font-weight:700;padding:5px 12px;border-radius:20px}
.badge-salida{display:inline-flex;align-items:center;gap:5px;background:#fef2f2;color:#dc2626;font-size:.75rem;font-weight:700;padding:5px 12px;border-radius:20px}
.td-cantidad-pos{font-weight:800;color:#16a34a}
.td-cantidad-neg{font-weight:800;color:#dc2626}
.empty-state{padding:48px;text-align:center;color:#b5a99a;font-size:.88rem}
</style>

<div class="breadcrumb">
    <a href="{{ route('admin.inicio') }}">🏠 Dashboard</a>
    &nbsp;/&nbsp;
    <a href="{{ route('admin.inventario') }}">Inventario</a>
    &nbsp;/&nbsp;
    <span>{{ $insumo->nombre }}</span>
</div>

{{-- Info del insumo --}}
<div class="info-card">
    <div class="info-icon">📦</div>
    <div>
        <div class="info-nombre">{{ $insumo->nombre }}</div>
        <div class="info-desc">
            {{ $insumo->descripcion ?? 'Sin descripción' }}
            @if($insumo->proveedor) · Proveedor: {{ $insumo->proveedor->nombre }} @endif
        </div>
    </div>
    <div class="info-stock">
        <div class="stock-label">Stock actual</div>
        <div class="stock-value">{{ $insumo->inventario->cantidad_actual ?? 0 }} <span style="font-size:.9rem;font-weight:500;color:#9ca3af;">{{ $insumo->unidad_medida }}</span></div>
    </div>
</div>

{{-- Tabla de movimientos --}}
<div class="main-card">
    <div class="main-card-header">
        <div class="card-title">Historial de <span>Movimientos</span></div>
        <a href="{{ route('admin.inventario') }}" class="btn-back">← Volver</a>
    </div>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Fecha</th>
                <th>Tipo</th>
                <th>Cantidad</th>
                <th>Motivo</th>
            </tr>
        </thead>
        <tbody>
            @forelse($movimientos as $i => $mov)
                <tr>
                    <td style="color:#b5a99a;font-weight:600;">{{ $i + 1 }}</td>
                    <td style="font-size:.78rem;color:#6b7280;">
                        {{ $mov->fecha ? $mov->fecha->format('d/m/Y H:i') : '—' }}
                    </td>
                    <td>
                        @if(strtolower($mov->tipo) === 'entrada')
                            <span class="badge-entrada">📥 Entrada</span>
                        @else
                            <span class="badge-salida">📤 Salida</span>
                        @endif
                    </td>
                    <td>
                        @if(strtolower($mov->tipo) === 'entrada')
                            <span class="td-cantidad-pos">+{{ $mov->cantidad }}</span>
                        @else
                            <span class="td-cantidad-neg">-{{ $mov->cantidad }}</span>
                        @endif
                    </td>
                    <td style="color:#6b7280;">{{ $mov->motivo ?? '—' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="empty-state">No hay movimientos registrados para este insumo.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
