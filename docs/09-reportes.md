# Módulo de Reportes

## ¿Para qué sirve?

Muestra estadísticas y análisis de las ventas del negocio. Permite filtrar por período y exportar/imprimir el reporte como PDF directamente desde el navegador.

Disponible para **Admin** y **Cajero** (cada uno ve sus propias rutas pero el mismo contenido).

---

## Funcionalidades

### 1. Filtros de período
Cuatro opciones:
- **Hoy**: ventas del día actual
- **Esta semana**: desde el lunes hasta el domingo de la semana actual
- **Este mes**: desde el 1 hasta el último día del mes actual
- **Todas**: historial completo sin filtro de fecha

### 2. Pestañas (tabs)

#### Tab: Reporte de Ventas
Muestra las ventas completadas del período seleccionado:

| Métrica | Cálculo |
|---|---|
| Ventas completadas | `COUNT` de ventas con `estado = 'completada'` |
| Total ingresos | `SUM(total)` de ventas completadas |
| Promedio por venta | `total_ingresos / ventas_completadas` |

Tabla detallada con: #Venta, Fecha, Cajero, Método de pago, Total.

#### Tab: Productos más vendidos
Ranking de los 10 productos más vendidos en el período:
- Nombre del producto
- Total de unidades vendidas (suma de `detalle_venta.cantidad`)
- Total de ingresos generados (suma de `detalle_venta.subtotal`)
- El producto #1 tiene badge dorado

### 3. Exportar PDF (modal)
Al hacer click en "Exportar PDF" se abre un modal que muestra 4 opciones de período. Al seleccionar una:
1. Se cierra el selector
2. Se abre un segundo modal con un **iframe** que carga la vista de impresión
3. La barra superior del visor tiene botones: **Imprimir / PDF** (ejecuta `window.print()`), **← Volver** (regresa al selector) y **✕** (cierra todo)
4. Al imprimir, la barra desaparece y solo queda el documento limpio

### Documento de impresión
El PDF incluye:
- Logo y nombre PanApp
- Datos del usuario que generó el reporte (nombre, rol, fecha)
- Banner naranja con el título y período
- Métricas (3 tarjetas)
- Tabla de ventas
- Tabla de top productos (si hay datos)
- Footer con fecha de generación

---

## Archivos involucrados

### Controlador

**`app/Http/Controllers/Admin/ReportesController.php`**

| Método | Ruta | Función |
|---|---|---|
| `index()` | GET /admin/reportes o GET /cajero/reportes | Vista principal con filtros, tabs y datos |
| `imprimir()` | GET /admin/reportes/imprimir o GET /cajero/reportes/imprimir | Vista de impresión cargada en el iframe del modal |

El método privado `rangoPeriodo(string $periodo)` devuelve `[$fechaInicio, $fechaFin, $labelPeriodo]` según el período seleccionado.

### Rutas

```
GET /admin/reportes              → vista principal (admin)
GET /admin/reportes/imprimir     → vista de impresión (admin)

GET /cajero/reportes             → vista principal (cajero)
GET /cajero/reportes/imprimir    → vista de impresión (cajero)
```

Los parámetros GET son:
- `?periodo=hoy|semana|mes|todas` (default: `hoy`)
- `?tab=ventas|productos` (default: `ventas`)

### Vistas

| Vista | Función |
|---|---|
| `resources/views/admin/reportes/index.blade.php` | Vista principal. Detecta el layout por rol. Contiene dos modales: el selector de período y el visor con iframe |
| `resources/views/admin/reportes/imprimir.blade.php` | Página HTML independiente (sin layout del sistema). Se carga en el iframe. Tiene estilos `@media print` que ocultan la barra de herramientas al imprimir |

### Cómo funciona el iframe

```javascript
function abrirReporte(periodo) {
    // 1. Cierra el modal selector
    cerrarModalExportar();
    // 2. Carga la URL en el iframe
    document.getElementById('reporteIframe').src = reporteUrls[periodo];
    // 3. Abre el modal visor
    document.getElementById('modalVisor').classList.add('open');
}
function imprimirIframe() {
    // Ejecuta window.print() dentro del iframe
    document.getElementById('reporteIframe').contentWindow.print();
}
```
