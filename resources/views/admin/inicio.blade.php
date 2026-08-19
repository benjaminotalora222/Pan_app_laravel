@extends('layouts.admin')

@section('title', 'Inicio')
@section('page-title', 'Dashboard')

@push('topbar-right')
    <span style="font-size:0.85rem;color:#6b5c4e;">
        Hola, <strong>{{ auth()->user()->name }}</strong> 👋
    </span>
    <span style="background:#fff0e6;color:#f97316;font-size:0.72rem;font-weight:700;padding:4px 12px;border-radius:20px;">
        Admin
    </span>
@endpush

@section('content')
<style>
    /* ── Banner ── */
    .welcome-banner {
        background: linear-gradient(135deg, #f97316 0%, #fb923c 100%);
        border-radius: 16px;
        padding: 28px 32px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 28px;
        position: relative;
        overflow: hidden;
        gap: 16px;
    }
    .welcome-banner::before {
        content: '';
        position: absolute;
        right: -40px; top: -40px;
        width: 200px; height: 200px;
        background: rgba(255,255,255,0.08);
        border-radius: 50%;
    }
    .welcome-banner::after {
        content: '';
        position: absolute;
        right: 60px; bottom: -60px;
        width: 160px; height: 160px;
        background: rgba(255,255,255,0.06);
        border-radius: 50%;
    }
    .banner-text { position: relative; z-index: 1; }
    .banner-date { font-size: 0.78rem; font-weight: 600; color: rgba(255,255,255,0.85); margin-bottom: 6px; }
    .banner-title { font-size: 1.6rem; font-weight: 800; color: #fff; margin-bottom: 4px; }
    .banner-subtitle { font-size: 0.82rem; color: rgba(255,255,255,0.8); }
    .banner-actions { display: flex; align-items: center; gap: 12px; position: relative; z-index: 1; flex-shrink: 0; }
    .btn-nueva-venta {
        background: rgba(255,255,255,0.2);
        color: #fff;
        border: 1.5px solid rgba(255,255,255,0.4);
        padding: 10px 20px;
        border-radius: 10px;
        font-size: 0.85rem;
        font-weight: 700;
        cursor: pointer;
        text-decoration: none;
        backdrop-filter: blur(4px);
        transition: background 0.15s;
        white-space: nowrap;
    }
    .btn-nueva-venta:hover { background: rgba(255,255,255,0.32); }
    .banner-icon-box {
        width: 56px; height: 56px;
        background: rgba(255,255,255,0.18);
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.6rem;
        border: 1.5px solid rgba(255,255,255,0.3);
    }

    /* ── Cards de métricas ── */
    .metrics-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
        margin-bottom: 28px;
    }
    .metric-card {
        background: #fff;
        border-radius: 14px;
        padding: 20px 22px;
        position: relative;
        border: 1px solid #f0e8df;
    }
    .metric-badge {
        position: absolute;
        top: 16px; right: 16px;
        font-size: 0.62rem;
        font-weight: 700;
        padding: 3px 8px;
        border-radius: 20px;
        letter-spacing: 0.04em;
    }
    .badge-hoy   { background: #dcfce7; color: #16a34a; }
    .badge-total { background: #ede9fe; color: #7c3aed; }
    .badge-ok    { background: #dcfce7; color: #16a34a; }
    .badge-warn  { background: #fef3c7; color: #d97706; }

    .metric-icon {
        width: 40px; height: 40px;
        border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.2rem;
        margin-bottom: 14px;
    }
    .icon-blue   { background: #eff6ff; }
    .icon-orange { background: #fff7ed; }
    .icon-purple { background: #f5f3ff; }
    .icon-brown  { background: #fef3c7; }

    .metric-value {
        font-size: 2rem;
        font-weight: 800;
        color: #2d1f14;
        line-height: 1;
        margin-bottom: 6px;
    }
    .metric-value.orange { color: #f97316; }
    .metric-label { font-size: 0.78rem; color: #9ca3af; font-weight: 500; }

    /* ── Sección inferior ── */
    .bottom-grid {
        display: grid;
        grid-template-columns: 1fr 320px;
        gap: 20px;
    }

    /* ── Actividad reciente ── */
    .section-card {
        background: #fff;
        border-radius: 14px;
        border: 1px solid #f0e8df;
        overflow: hidden;
    }
    .section-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 20px 22px 14px;
        border-bottom: 1px solid #f9f5f0;
    }
    .section-title { font-size: 1rem; font-weight: 700; color: #2d1f14; }
    .section-title span { color: #f97316; }
    .section-subtitle { font-size: 0.75rem; color: #9ca3af; margin-top: 2px; }
    .btn-ver-todas {
        display: flex; align-items: center; gap: 6px;
        font-size: 0.78rem; font-weight: 600;
        color: #f97316;
        text-decoration: none;
        background: #fff7ed;
        padding: 6px 14px;
        border-radius: 8px;
        transition: background 0.15s;
        white-space: nowrap;
    }
    .btn-ver-todas:hover { background: #ffe0cc; }

    /* Filas de ventas */
    .venta-row {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 14px 22px;
        border-bottom: 1px solid #f9f5f0;
        transition: background 0.12s;
    }
    .venta-row:last-child { border-bottom: none; }
    .venta-row:hover { background: #fffaf7; }

    .venta-status-icon {
        width: 34px; height: 34px;
        border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        font-size: 0.9rem;
        flex-shrink: 0;
    }
    .status-ok    { background: #dcfce7; }
    .status-error { background: #fee2e2; }
    .status-pend  { background: #fef3c7; }

    .venta-info { flex: 1; min-width: 0; }
    .venta-id {
        font-size: 0.82rem;
        font-weight: 700;
        color: #f97316;
    }
    .venta-meta {
        font-size: 0.72rem;
        color: #9ca3af;
        margin-top: 2px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .venta-total {
        font-size: 0.9rem;
        font-weight: 700;
        color: #2d1f14;
        flex-shrink: 0;
    }
    .venta-eye {
        color: #d1c4bb;
        font-size: 0.9rem;
        padding: 6px;
        border-radius: 6px;
        text-decoration: none;
        transition: color 0.15s, background 0.15s;
    }
    .venta-eye:hover { color: #f97316; background: #fff0e6; }

    .empty-state {
        padding: 40px 22px;
        text-align: center;
        color: #b5a99a;
        font-size: 0.85rem;
    }

    /* ── Top productos ── */
    .top-producto-row {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 22px;
        border-bottom: 1px solid #f9f5f0;
    }
    .top-producto-row:last-child { border-bottom: none; }
    .top-rank {
        width: 24px; height: 24px;
        border-radius: 6px;
        background: #fff0e6;
        color: #f97316;
        font-size: 0.7rem;
        font-weight: 800;
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
    }
    .top-nombre { flex: 1; font-size: 0.82rem; font-weight: 600; color: #2d1f14; }
    .top-cantidad { font-size: 0.78rem; font-weight: 700; color: #9ca3af; }

    .btn-ver-reporte {
        display: flex; align-items: center; justify-content: center; gap: 8px;
        margin: 16px 22px;
        padding: 10px;
        border: 1.5px solid #f0e8df;
        border-radius: 10px;
        font-size: 0.8rem;
        font-weight: 600;
        color: #f97316;
        text-decoration: none;
        transition: background 0.15s, border-color 0.15s;
    }
    .btn-ver-reporte:hover { background: #fff7ed; border-color: #fb923c; }

    @media (max-width: 1100px) {
        .metrics-grid { grid-template-columns: repeat(2, 1fr); }
        .bottom-grid  { grid-template-columns: 1fr; }
    }
    @media (max-width: 640px) {
        .metrics-grid { grid-template-columns: 1fr; }
        .welcome-banner { flex-direction: column; align-items: flex-start; }
    }
</style>

{{-- ── BANNER DE BIENVENIDA ── --}}
<div class="welcome-banner">
    <div class="banner-text">
        <div class="banner-date">
            {{ ucfirst(\Carbon\Carbon::now()->locale('es')->isoFormat('dddd, D [de] MMMM [de] YYYY')) }}
        </div>
        <div class="banner-title">¡Bienvenido, {{ explode(' ', auth()->user()->name)[0] }}! 👋</div>
        <div class="banner-subtitle">Panel de administración · PanApp</div>
    </div>
    <div class="banner-actions">
        <a href="{{ route('admin.ventas') }}" class="btn-nueva-venta">+ Nueva Venta</a>
        <div class="banner-icon-box">🍞</div>
    </div>
</div>

{{-- ── TARJETAS DE MÉTRICAS ── --}}
<div class="metrics-grid">
    {{-- Ventas del día --}}
    <div class="metric-card">
        <span class="metric-badge badge-hoy">Hoy</span>
        <div class="metric-icon icon-blue">🧾</div>
        <div class="metric-value">{{ $ventasHoy }}</div>
        <div class="metric-label">Ventas del día</div>
    </div>

    {{-- Ingresos del día --}}
    <div class="metric-card">
        <span class="metric-badge badge-hoy">Hoy</span>
        <div class="metric-icon icon-orange">💰</div>
        <div class="metric-value orange">${{ number_format($ingresosHoy, 0, ',', '.') }}</div>
        <div class="metric-label">Ingresos del día</div>
    </div>

    {{-- Ventas completadas --}}
    <div class="metric-card">
        <span class="metric-badge badge-total">Total</span>
        <div class="metric-icon icon-purple">📊</div>
        <div class="metric-value">{{ $ventasCompletadas }}</div>
        <div class="metric-label">Ventas completadas</div>
    </div>

    {{-- Insumos stock bajo --}}
    <div class="metric-card">
        <span class="metric-badge {{ $insumosStockBajo > 0 ? 'badge-warn' : 'badge-ok' }}">
            {{ $insumosStockBajo > 0 ? 'Alerta' : 'OK' }}
        </span>
        <div class="metric-icon icon-brown">📦</div>
        <div class="metric-value">{{ $insumosStockBajo }}</div>
        <div class="metric-label">Insumos con stock bajo</div>
    </div>
</div>

{{-- ── SECCIÓN INFERIOR ── --}}
<div class="bottom-grid">

    {{-- Actividad reciente --}}
    <div class="section-card">
        <div class="section-header">
            <div>
                <div class="section-title">Actividad <span>Reciente</span></div>
                <div class="section-subtitle">Últimas 5 ventas del sistema</div>
            </div>
            <a href="{{ route('admin.ventas') }}" class="btn-ver-todas">Ver todas →</a>
        </div>

        @forelse ($ultimasVentas as $venta)
            @php
                $estado = strtolower($venta->estado ?? '');
                if ($estado === 'completada') {
                    $iconClass = 'status-ok';
                    $icon      = '✔';
                } elseif ($estado === 'cancelada') {
                    $iconClass = 'status-error';
                    $icon      = '✕';
                } else {
                    $iconClass = 'status-pend';
                    $icon      = '…';
                }
            @endphp
            <div class="venta-row">
                <div class="venta-status-icon {{ $iconClass }}">{{ $icon }}</div>
                <div class="venta-info">
                    <div class="venta-id">#{{ str_pad($venta->id_venta, 4, '0', STR_PAD_LEFT) }}</div>
                    <div class="venta-meta">
                        {{ $venta->fecha ? $venta->fecha->format('d/m/Y H:i') : '—' }}
                        &nbsp;·&nbsp;
                        {{ $venta->metodoPago->nombre ?? 'Sin método' }}
                    </div>
                </div>
                <div class="venta-total">${{ number_format($venta->total ?? 0, 0, ',', '.') }}</div>
                <a href="{{ route('admin.ventas') }}" class="venta-eye" title="Ver venta">👁</a>
            </div>
        @empty
            <div class="empty-state">Sin ventas registradas aún.</div>
        @endforelse
    </div>

    {{-- Top productos --}}
    <div class="section-card">
        <div class="section-header">
            <div>
                <div class="section-title">Top <span>Productos</span></div>
                <div class="section-subtitle">Más vendidos este mes</div>
            </div>
        </div>

        @forelse ($topProductos as $i => $prod)
            <div class="top-producto-row">
                <div class="top-rank">{{ $i + 1 }}</div>
                <div class="top-nombre">{{ $prod->nombre }}</div>
                <div class="top-cantidad">{{ $prod->total_vendido }} uds.</div>
            </div>
        @empty
            <div class="empty-state">Sin datos este mes.</div>
        @endforelse

        <a href="{{ route('admin.reportes') }}" class="btn-ver-reporte">Ver reporte completo →</a>
    </div>

</div>
@endsection
