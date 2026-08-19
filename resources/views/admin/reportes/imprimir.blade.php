<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Reporte PanApp — {{ $labelPeriodo }}</title>
    <style>
        *{box-sizing:border-box;margin:0;padding:0}
        body{font-family:'Segoe UI',Arial,sans-serif;background:#f9f5f0;color:#1a1a1a}
        /* Barra superior (no imprime) */
        .print-bar{background:#1a0f08;padding:14px 24px;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:10}
        .print-bar-left{display:flex;align-items:center;gap:12px}
        .print-icon{width:40px;height:40px;background:rgba(255,255,255,.1);border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:1.1rem}
        .print-title{font-size:.95rem;font-weight:700;color:#fff}
        .print-sub{font-size:.72rem;color:rgba(255,255,255,.6);margin-top:2px}
        .btn-print{background:#f97316;color:#fff;border:none;padding:9px 18px;border-radius:8px;font-size:.82rem;font-weight:700;cursor:pointer;display:flex;align-items:center;gap:6px}
        .btn-print:hover{background:#ea580c}
        .btn-back{background:rgba(255,255,255,.1);color:#fff;border:none;padding:9px 16px;border-radius:8px;font-size:.82rem;font-weight:600;cursor:pointer}
        .btn-back:hover{background:rgba(255,255,255,.2)}
        /* Documento */
        .doc{max-width:800px;margin:24px auto;background:#fff;border-radius:16px;overflow:hidden;box-shadow:0 4px 24px rgba(0,0,0,.1)}
        .doc-top-bar{background:#f97316;height:6px}
        .doc-body{padding:32px 36px}
        /* Header del doc */
        .doc-header{display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:28px;padding-bottom:20px;border-bottom:1.5px solid #f0e8df}
        .doc-logo{display:flex;align-items:center;gap:10px}
        .doc-logo-icon{width:44px;height:44px;background:linear-gradient(135deg,#fb923c,#f97316);border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1.2rem}
        .doc-logo-text{font-size:1.4rem;font-weight:800;color:#1a1a1a}
        .doc-logo-text span{color:#f97316}
        .doc-meta{text-align:right;font-size:.75rem;color:#9ca3af;line-height:1.8}
        .doc-meta strong{color:#374151}
        /* Banner período */
        .period-banner{background:linear-gradient(135deg,#f97316,#fb923c);border-radius:14px;padding:18px 22px;margin-bottom:24px;color:#fff}
        .period-banner-title{font-size:1.1rem;font-weight:800;display:flex;align-items:center;gap:8px}
        .period-banner-sub{font-size:.78rem;opacity:.88;margin-top:4px}
        /* Métricas */
        .metrics{display:grid;grid-template-columns:repeat(3,1fr);gap:14px;margin-bottom:24px}
        .metric{background:#fdf9f6;border:1.5px solid #f0e8df;border-radius:12px;padding:16px 18px}
        .metric-label{font-size:.65rem;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:#9ca3af;margin-bottom:6px}
        .metric-value{font-size:1.6rem;font-weight:800;color:#2d1f14}
        .metric-value.orange{color:#f97316}
        /* Detalle */
        .section-title{font-size:.9rem;font-weight:700;color:#2d1f14;margin-bottom:14px;display:flex;align-items:center;gap:8px}
        .section-title::before{content:'';width:4px;height:18px;background:#f97316;border-radius:2px;display:inline-block}
        table{width:100%;border-collapse:collapse;margin-bottom:24px}
        thead th{font-size:.65rem;font-weight:700;letter-spacing:.07em;text-transform:uppercase;color:#9ca3af;padding:8px 12px;text-align:left;border-bottom:1.5px solid #f0e8df;background:#fafafa}
        tbody tr{border-bottom:1px solid #f9f5f0}
        tbody tr:last-child{border-bottom:none}
        tbody td{padding:10px 12px;font-size:.8rem;color:#374151;vertical-align:middle}
        .td-id{font-weight:700;color:#f97316}
        .td-total{font-weight:700;color:#2d1f14}
        .badge{display:inline-block;background:#f0fdf4;color:#16a34a;font-size:.65rem;font-weight:700;padding:2px 8px;border-radius:10px}
        .empty-row{padding:24px;text-align:center;color:#b5a99a;font-style:italic;font-size:.82rem}
        /* Footer doc */
        .doc-footer{border-top:1.5px solid #f0e8df;padding-top:16px;display:flex;align-items:center;justify-content:space-between;font-size:.72rem;color:#9ca3af}
        /* Print */
        @media print{
            .print-bar{display:none!important}
            body{background:#fff}
            .doc{box-shadow:none;border-radius:0;margin:0}
        }
    </style>
</head>
<body>

<!-- Barra de impresión (no se imprime) -->
<div class="print-bar">
    <div class="print-bar-left">
        <div class="print-icon">📄</div>
        <div>
            <div class="print-title">Reporte — {{ $labelPeriodo }}</div>
            <div class="print-sub">Usa el botón imprimir para guardar como PDF</div>
        </div>
    </div>
    <div style="display:flex;gap:10px;">
        <button class="btn-print" onclick="window.print()">🖨 Imprimir / PDF</button>
        <button class="btn-back" onclick="window.close()">✕</button>
    </div>
</div>

<!-- Documento imprimible -->
<div class="doc">
    <div class="doc-top-bar"></div>
    <div class="doc-body">

        <!-- Header -->
        <div class="doc-header">
            <div class="doc-logo">
                <div class="doc-logo-icon">🍞</div>
                <span class="doc-logo-text">Pan<span>App</span></span>
            </div>
            <div class="doc-meta">
                <div>Generado por: <strong>{{ auth()->user()->name }}</strong></div>
                <div>Rol: <strong>{{ auth()->user()->role->nombre ?? 'admin' }}</strong></div>
                <div>Fecha: <strong>{{ now()->format('d/m/Y H:i') }}</strong></div>
            </div>
        </div>

        <!-- Banner período -->
        <div class="period-banner">
            <div class="period-banner-title">📊 Reporte de Ventas</div>
            <div class="period-banner-sub">
                Período: {{ $labelPeriodo }}
                @if($fechaInicio)
                    ({{ $fechaInicio->format('d/m/Y') }} — {{ $fechaFin->format('d/m/Y') }})
                @endif
            </div>
        </div>

        <!-- Métricas -->
        <div class="metrics">
            <div class="metric">
                <div class="metric-label">Ventas Completadas</div>
                <div class="metric-value">{{ $ventasCompletadas }}</div>
            </div>
            <div class="metric">
                <div class="metric-label">Total Ingresos</div>
                <div class="metric-value orange">${{ number_format($totalIngresos,0,',','.') }}</div>
            </div>
            <div class="metric">
                <div class="metric-label">Promedio por Venta</div>
                <div class="metric-value">${{ number_format($promedioPorVenta,0,',','.') }}</div>
            </div>
        </div>

        <!-- Detalle ventas -->
        <div class="section-title">Detalle de Ventas</div>
        @if($ventas->isEmpty())
            <p class="empty-row">No hay ventas en este período.</p>
        @else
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
                    @foreach($ventas as $venta)
                        <tr>
                            <td class="td-id">#{{ str_pad($venta->id_venta,4,'0',STR_PAD_LEFT) }}</td>
                            <td>{{ $venta->fecha?$venta->fecha->format('d/m/Y H:i'):'—' }}</td>
                            <td>{{ $venta->usuario->name ?? '—' }}</td>
                            <td><span class="badge">{{ $venta->metodoPago->nombre ?? '—' }}</span></td>
                            <td class="td-total">${{ number_format($venta->total??0,0,',','.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif

        <!-- Top productos -->
        @if($topProductos->isNotEmpty())
            <div class="section-title" style="margin-top:8px;">Top Productos</div>
            <table>
                <thead>
                    <tr><th>#</th><th>Producto</th><th>Unidades</th><th>Ingresos</th></tr>
                </thead>
                <tbody>
                    @foreach($topProductos as $i => $prod)
                        <tr>
                            <td>{{ $i+1 }}</td>
                            <td>{{ $prod->nombre }}</td>
                            <td>{{ number_format($prod->total_unidades,0,',','.') }}</td>
                            <td class="td-total">${{ number_format($prod->total_ingresos,0,',','.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif

        <!-- Footer doc -->
        <div class="doc-footer">
            <span>PanApp · Sistema de Gestión de Panadería</span>
            <span>Reporte generado el {{ now()->format('d/m/Y') }} a las {{ now()->format('H:i') }}</span>
        </div>

    </div>
</div>

</body>
</html>
