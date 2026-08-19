@extends(auth()->user()->role_id == 1 ? 'layouts.admin' : 'layouts.cajero')

@section('title', 'Detalle Venta #' . str_pad($venta->id_venta, 4, '0', STR_PAD_LEFT))
@section('page-title', 'Detalle de Venta')

@section('content')
@php $rp = auth()->user()->role_id == 1 ? 'admin' : 'cajero'; @endphp
<style>
    .breadcrumb { font-size: 0.78rem; color: #9ca3af; margin-bottom: 16px; }
    .breadcrumb a { color: #9ca3af; text-decoration: none; }
    .breadcrumb a:hover { color: #f97316; }
    .breadcrumb span { color: #f97316; font-weight: 600; }

    .detail-grid { display: grid; grid-template-columns: 1fr 300px; gap: 20px; }

    .card {
        background: #fff; border-radius: 16px;
        border: 1px solid #f0e8df; padding: 24px 28px;
    }
    .card-title {
        font-size: 0.72rem; font-weight: 700; text-transform: uppercase;
        letter-spacing: 0.1em; color: #b5a99a;
        margin-bottom: 16px; padding-bottom: 10px;
        border-bottom: 1px solid #f0e8df;
    }

    /* Info row */
    .info-row { display: flex; justify-content: space-between; align-items: center; padding: 10px 0; border-bottom: 1px solid #f9f5f0; }
    .info-row:last-child { border-bottom: none; }
    .info-label { font-size: 0.78rem; color: #9ca3af; font-weight: 500; }
    .info-value { font-size: 0.85rem; color: #2d1f14; font-weight: 600; }

    /* Badge estado */
    .badge-estado { display: inline-flex; align-items: center; gap: 5px; font-size: 0.78rem; font-weight: 700; padding: 5px 12px; border-radius: 20px; }
    .badge-completada { background: #f0fdf4; color: #16a34a; }
    .badge-anulada    { background: #fef2f2; color: #dc2626; }
    .badge-pendiente  { background: #fef3c7; color: #d97706; }

    /* Tabla detalles */
    table { width: 100%; border-collapse: collapse; }
    thead th { font-size: 0.68rem; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; color: #9ca3af; padding: 10px 0; text-align: left; border-bottom: 1px solid #f0e8df; }
    tbody td { padding: 12px 0; font-size: 0.85rem; color: #374151; border-bottom: 1px solid #f9f5f0; }
    tbody tr:last-child td { border-bottom: none; }

    .td-producto { font-weight: 600; color: #2d1f14; }
    .td-num { font-weight: 700; color: #374151; }

    /* Total */
    .total-row {
        display: flex; justify-content: space-between; align-items: center;
        padding: 16px 0; border-top: 2px solid #f0e8df; margin-top: 8px;
    }
    .total-label { font-size: 0.85rem; font-weight: 700; color: #6b5c4e; }
    .total-value { font-size: 1.4rem; font-weight: 800; color: #f97316; }

    /* Cajero card */
    .cajero-card { display: flex; align-items: center; gap: 12px; padding: 12px 0; }
    .cajero-avatar-lg {
        width: 48px; height: 48px;
        background: linear-gradient(135deg, #fb923c, #f97316);
        border-radius: 12px; color: #fff;
        font-size: 1rem; font-weight: 800;
        display: flex; align-items: center; justify-content: center;
    }
    .cajero-name { font-weight: 700; color: #2d1f14; font-size: 0.9rem; }
    .cajero-role { font-size: 0.72rem; color: #9ca3af; margin-top: 2px; }

    /* Botones */
    .actions { display: flex; gap: 10px; margin-top: 20px; flex-wrap: wrap; }
    .btn-back {
        display: inline-flex; align-items: center; gap: 6px;
        background: #fff; color: #6b5c4e;
        border: 1.5px solid #f0e8df; padding: 10px 20px;
        border-radius: 10px; font-size: 0.82rem; font-weight: 600;
        text-decoration: none; transition: all 0.15s;
    }
    .btn-back:hover { border-color: #f97316; color: #f97316; }
    .btn-anular {
        display: inline-flex; align-items: center; gap: 6px;
        background: #fef2f2; color: #dc2626;
        border: 1.5px solid #fecaca; padding: 10px 20px;
        border-radius: 10px; font-size: 0.82rem; font-weight: 600;
        cursor: pointer; transition: all 0.15s;
    }
    .btn-anular:hover { background: #fee2e2; }

    @media (max-width: 900px) { .detail-grid { grid-template-columns: 1fr; } }
</style>

{{-- Breadcrumb --}}
<div class="breadcrumb">
    <a href="{{ route($rp.'.inicio') }}">🏠 Dashboard</a>
    &nbsp;›&nbsp;
    <a href="{{ route($rp.'.ventas') }}">Ventas</a>
    &nbsp;›&nbsp;
    <span>#{{ str_pad($venta->id_venta, 4, '0', STR_PAD_LEFT) }}</span>
</div>

<div class="detail-grid">

    {{-- Columna izquierda: productos --}}
    <div>
        <div class="card">
            <div class="card-title">Productos de la venta</div>
            <table>
                <thead>
                    <tr>
                        <th>PRODUCTO</th>
                        <th>PRECIO UNIT.</th>
                        <th>CANTIDAD</th>
                        <th style="text-align:right;">SUBTOTAL</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($venta->detalles as $detalle)
                        <tr>
                            <td class="td-producto">{{ $detalle->producto->nombre ?? 'Producto eliminado' }}</td>
                            <td class="td-num">${{ number_format($detalle->precio_unitario ?? 0, 0, ',', '.') }}</td>
                            <td class="td-num">{{ $detalle->cantidad }}</td>
                            <td class="td-num" style="text-align:right;">${{ number_format($detalle->subtotal ?? 0, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" style="padding:24px;text-align:center;color:#9ca3af;">Sin productos registrados</td></tr>
                    @endforelse
                </tbody>
            </table>
            <div class="total-row">
                <span class="total-label">TOTAL</span>
                <span class="total-value">${{ number_format($venta->total ?? 0, 0, ',', '.') }}</span>
            </div>
        </div>

        <div class="actions">
            <a href="{{ route($rp.'.ventas') }}" class="btn-back">← Volver a ventas</a>
            @if (strtolower($venta->estado ?? '') !== 'anulada')
                <form method="POST" action="{{ route($rp.'.ventas.destroy', $venta->id_venta) }}"
                      onsubmit="return confirm('¿Estás seguro de anular esta venta?')">`
                    @csrf @method('DELETE')
                    <button type="submit" class="btn-anular">🚫 Anular venta</button>
                </form>
            @endif
        </div>
    </div>

    {{-- Columna derecha: info --}}
    <div style="display:flex;flex-direction:column;gap:16px;">

        <div class="card">
            <div class="card-title">Información</div>
            <div class="info-row">
                <span class="info-label"># Venta</span>
                <span class="info-value" style="color:#f97316;">#{{ str_pad($venta->id_venta, 4, '0', STR_PAD_LEFT) }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Fecha</span>
                <span class="info-value">{{ $venta->fecha ? $venta->fecha->format('d/m/Y H:i') : '—' }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Método de pago</span>
                <span class="info-value">{{ $venta->metodoPago->nombre ?? 'Sin método' }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Estado</span>
                @php
                    $estado = strtolower($venta->estado ?? 'pendiente');
                    $badgeClass = match($estado) {
                        'completada' => 'badge-completada',
                        'anulada'    => 'badge-anulada',
                        default      => 'badge-pendiente',
                    };
                @endphp
                <span class="badge-estado {{ $badgeClass }}">{{ ucfirst($estado) }}</span>
            </div>
        </div>

        <div class="card">
            <div class="card-title">Cajero</div>
            @php
                $nombre    = $venta->usuario->name ?? 'Sin cajero';
                $iniciales = strtoupper(implode('', array_map(fn($p) => substr($p,0,1), explode(' ', $nombre))));
                $iniciales = substr($iniciales, 0, 2);
            @endphp
            <div class="cajero-card">
                <div class="cajero-avatar-lg">{{ $iniciales }}</div>
                <div>
                    <div class="cajero-name">{{ $nombre }}</div>
                    <div class="cajero-role">{{ $venta->usuario->role->nombre ?? 'Sin rol' }}</div>
                </div>
            </div>
        </div>

    </div>
</div>

@endsection
