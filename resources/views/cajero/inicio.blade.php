@extends('layouts.cajero')
@section('title','Inicio')
@section('page-title','Dashboard')
@section('content')
<style>
/* Banner */
.welcome-banner{background:linear-gradient(135deg,#f97316,#fb923c);border-radius:16px;padding:26px 30px;display:flex;align-items:center;justify-content:space-between;margin-bottom:26px;position:relative;overflow:hidden;gap:16px}
.welcome-banner::before{content:'';position:absolute;right:-40px;top:-40px;width:200px;height:200px;background:rgba(255,255,255,.08);border-radius:50%}
.welcome-banner::after{content:'';position:absolute;right:60px;bottom:-60px;width:160px;height:160px;background:rgba(255,255,255,.06);border-radius:50%}
.banner-text{position:relative;z-index:1}
.banner-date{font-size:.75rem;font-weight:600;color:rgba(255,255,255,.85);margin-bottom:5px}
.banner-title{font-size:1.5rem;font-weight:800;color:#fff;margin-bottom:3px}
.banner-sub{font-size:.8rem;color:rgba(255,255,255,.8)}
.banner-actions{position:relative;z-index:1;display:flex;align-items:center;gap:12px;flex-shrink:0}
.btn-nueva-venta{display:inline-flex;align-items:center;gap:8px;background:rgba(255,255,255,.2);color:#fff;border:1.5px solid rgba(255,255,255,.4);padding:10px 20px;border-radius:10px;font-size:.85rem;font-weight:700;text-decoration:none;backdrop-filter:blur(4px);transition:background .15s}
.btn-nueva-venta:hover{background:rgba(255,255,255,.32)}
.banner-icon{width:52px;height:52px;background:rgba(255,255,255,.18);border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1.5rem;border:1.5px solid rgba(255,255,255,.3)}
/* Métricas */
.metrics-row{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:26px}
.metric-card{background:#fff;border-radius:14px;border:1px solid #f0e8df;padding:18px 20px;position:relative}
.metric-badge{position:absolute;top:14px;right:14px;font-size:.62rem;font-weight:700;padding:3px 8px;border-radius:20px;letter-spacing:.04em}
.badge-hoy{background:#dcfce7;color:#16a34a}
.badge-semana{background:#ede9fe;color:#7c3aed}
.badge-total{background:#f0f9ff;color:#0284c7}
.metric-icon{width:38px;height:38px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:1.1rem;margin-bottom:12px}
.bg-blue{background:#eff6ff}.bg-orange{background:#fff7ed}.bg-purple{background:#f5f3ff}.bg-green{background:#f0fdf4}
.metric-value{font-size:1.8rem;font-weight:800;color:#2d1f14;line-height:1}
.metric-value.orange{color:#f97316}
.metric-label{font-size:.75rem;color:#9ca3af;margin-top:5px}
/* Bottom grid */
.bottom-grid{display:grid;grid-template-columns:1fr 300px;gap:20px}
/* Acciones rápidas */
.section-card{background:#fff;border-radius:14px;border:1px solid #f0e8df;padding:22px 24px}
.section-title{font-size:1rem;font-weight:700;color:#2d1f14;margin-bottom:4px}
.section-title span{color:#f97316}
.section-sub{font-size:.75rem;color:#9ca3af;margin-bottom:18px}
.acciones-grid{display:grid;grid-template-columns:1fr 1fr;gap:12px}
.accion-card{background:#fdf9f6;border:1.5px solid #f0e8df;border-radius:12px;padding:18px;text-decoration:none;transition:all .15s;display:flex;flex-direction:column;align-items:flex-start;gap:8px}
.accion-card:hover{border-color:#f97316;background:#fff7ed;transform:translateY(-1px);box-shadow:0 4px 14px rgba(249,115,22,.1)}
.accion-icon{width:42px;height:42px;border-radius:10px;background:#fff0e6;display:flex;align-items:center;justify-content:center;font-size:1.1rem}
.accion-title{font-size:.88rem;font-weight:700;color:#2d1f14}
.accion-desc{font-size:.72rem;color:#9ca3af}
/* Mi semana */
.semana-card{background:#fff;border-radius:14px;border:1px solid #f0e8df;padding:20px 22px}
.semana-title{font-size:.95rem;font-weight:700;color:#2d1f14;margin-bottom:4px}
.semana-title span{color:#f97316}
.semana-sub{font-size:.72rem;color:#9ca3af;margin-bottom:16px}
.semana-stat{background:#fdf9f6;border:1px solid #f0e8df;border-radius:10px;padding:14px 16px;margin-bottom:10px;display:flex;align-items:center;gap:12px}
.semana-stat:last-child{margin-bottom:0}
.semana-stat-icon{width:36px;height:36px;border-radius:9px;display:flex;align-items:center;justify-content:center;font-size:1rem;flex-shrink:0}
.semana-stat-label{font-size:.65rem;font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:#9ca3af}
.semana-stat-value{font-size:1rem;font-weight:800;color:#2d1f14}
.semana-stat-value.green{color:#16a34a}
@media(max-width:1100px){.metrics-row{grid-template-columns:repeat(2,1fr)}.bottom-grid{grid-template-columns:1fr}}
@media(max-width:640px){.metrics-row{grid-template-columns:1fr}.acciones-grid{grid-template-columns:1fr}}
</style>

{{-- Banner --}}
<div class="welcome-banner">
    <div class="banner-text">
        <div class="banner-date">{{ ucfirst(\Carbon\Carbon::now()->locale('es')->isoFormat('dddd, D [de] MMMM [de] YYYY')) }}</div>
        <div class="banner-title">¡Bienvenido, {{ explode(' ', auth()->user()->name)[0] }}! 👋</div>
        <div class="banner-sub">Panel de cajero · PanApp</div>
    </div>
    <div class="banner-actions">
        <a href="{{ route('cajero.ventas') }}" class="btn-nueva-venta">+ Nueva Venta</a>
        <div class="banner-icon">🛒</div>
    </div>
</div>

{{-- Métricas --}}
<div class="metrics-row">
    <div class="metric-card">
        <span class="metric-badge badge-hoy">Hoy</span>
        <div class="metric-icon bg-blue">🧾</div>
        <div class="metric-value">{{ $ventasHoy }}</div>
        <div class="metric-label">Ventas del día</div>
    </div>
    <div class="metric-card">
        <span class="metric-badge badge-hoy">Hoy</span>
        <div class="metric-icon bg-orange">💰</div>
        <div class="metric-value orange">${{ number_format($ingresosHoy,0,',','.') }}</div>
        <div class="metric-label">Ingresos del día</div>
    </div>
    <div class="metric-card">
        <span class="metric-badge badge-semana">Semana</span>
        <div class="metric-icon bg-purple">📆</div>
        <div class="metric-value">{{ $ventasSemana }}</div>
        <div class="metric-label">Ventas esta semana</div>
    </div>
    <div class="metric-card">
        <span class="metric-badge badge-total">Total</span>
        <div class="metric-icon bg-green">📦</div>
        <div class="metric-value">{{ $totalProductos }}</div>
        <div class="metric-label">Productos disponibles</div>
    </div>
</div>

{{-- Bottom --}}
<div class="bottom-grid">

    {{-- Acciones rápidas --}}
    <div class="section-card">
        <div class="section-title">Acciones <span>Rápidas</span></div>
        <div class="section-sub">Accede a las funciones principales</div>
        <div class="acciones-grid">
            <a href="{{ route('cajero.ventas') }}" class="accion-card">
                <div class="accion-icon">🧾</div>
                <div class="accion-title">Nueva Venta</div>
                <div class="accion-desc">Registrar cobro</div>
            </a>
            <a href="{{ route('cajero.ventas') }}" class="accion-card">
                <div class="accion-icon">📋</div>
                <div class="accion-title">Ver Ventas</div>
                <div class="accion-desc">Historial completo</div>
            </a>
            <a href="{{ route('cajero.productos') }}" class="accion-card">
                <div class="accion-icon">🍞</div>
                <div class="accion-title">Productos</div>
                <div class="accion-desc">Catálogo y precios</div>
            </a>
            <a href="{{ route('cajero.reportes') }}" class="accion-card">
                <div class="accion-icon">📊</div>
                <div class="accion-title">Reportes</div>
                <div class="accion-desc">Ventas y productos</div>
            </a>
        </div>
    </div>

    {{-- Mi Semana --}}
    <div class="semana-card">
        <div class="semana-title">Mi <span>Semana</span></div>
        <div class="semana-sub">Últimos 7 días</div>

        <div class="semana-stat">
            <div class="semana-stat-icon bg-blue">🧾</div>
            <div>
                <div class="semana-stat-label">Ventas</div>
                <div class="semana-stat-value">{{ $semanaVentas }}</div>
            </div>
        </div>
        <div class="semana-stat">
            <div class="semana-stat-icon bg-green">💵</div>
            <div>
                <div class="semana-stat-label">Ingresos</div>
                <div class="semana-stat-value green">${{ number_format($semanaIngresos,0,',','.') }}</div>
            </div>
        </div>
        <div class="semana-stat">
            <div class="semana-stat-icon bg-purple">📊</div>
            <div>
                <div class="semana-stat-label">Total Histórico</div>
                <div class="semana-stat-value">{{ $totalHistorico }}</div>
            </div>
        </div>
    </div>

</div>
@endsection
