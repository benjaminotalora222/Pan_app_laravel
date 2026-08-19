# Módulo de Dashboard — Cajero

## ¿Para qué sirve?

Es la pantalla de inicio del cajero. Muestra un resumen personal del rendimiento del cajero (sus propias ventas), accesos rápidos a las funciones que puede usar y un resumen de la semana.

---

## ¿Qué información muestra?

### Métricas (4 tarjetas)

| Métrica | Cómo se calcula |
|---|---|
| Ventas del día | Ventas del cajero autenticado con fecha = hoy |
| Ingresos del día | Suma de `total` de las ventas completadas del cajero hoy |
| Ventas esta semana | Ventas del cajero en la semana actual (lunes a domingo) |
| Productos disponibles | Total de productos en el catálogo (sin filtro de cajero) |

> Las métricas de ventas e ingresos son **propias del cajero** — no ve las ventas de otros usuarios.

### Acciones Rápidas (grid 2×2)

| Acción | Destino | Función |
|---|---|---|
| Nueva Venta | `/cajero/ventas` | Ir al módulo de ventas |
| Ver Ventas | `/cajero/ventas` | Ver historial completo |
| Productos | `/cajero/productos` | Ver catálogo de productos |
| Reportes | `/cajero/reportes` | Ver reportes de ventas |

### Panel "Mi Semana"

Tres estadísticas del cajero en la semana actual:
- **Ventas**: cantidad de ventas completadas
- **Ingresos**: suma de totales completados en pesos
- **Total Histórico**: todas las ventas completadas del cajero desde siempre

---

## Diferencias con el Dashboard de Admin

| Aspecto | Admin | Cajero |
|---|---|---|
| Ventas mostradas | Todas del sistema | Solo las del cajero autenticado |
| Módulos en sidebar | 8 módulos | 4 módulos |
| Top productos | Del sistema completo | No aplica |
| Actividad reciente | Últimas 5 del sistema | Resumen semanal personal |

---

## Archivos involucrados

### Controlador

**`app/Http/Controllers/Cajero/InicioController.php`** — método `index()`

Todas las consultas filtran por `id_usuario = auth()->id()`:

```php
$ventasHoy    = Venta::whereDate('fecha', $hoy)->where('id_usuario', $userId)->count();
$ingresosHoy  = Venta::whereDate('fecha', $hoy)->where('id_usuario', $userId)->where('estado','completada')->sum('total');
$ventasSemana = Venta::whereBetween('fecha', [startOfWeek, endOfWeek])->where('id_usuario', $userId)->count();
$totalProductos = Producto::count(); // Sin filtro por cajero
```

### Ruta

```
GET /cajero/inicio → cajero.inicio → Cajero\InicioController@index
```

Protegida con middlewares `auth` + `cajero`.

### Vista

**`resources/views/cajero/inicio.blade.php`**

Estructura similar al dashboard admin pero con:
- Banner con texto "Panel de cajero · PanApp"
- 4 métricas enfocadas en el cajero
- Grid 2×2 de acciones rápidas (tarjetas clickeables)
- Panel lateral "Mi Semana" con 3 stats

### Layout

**`resources/views/layouts/cajero.blade.php`**

Sidebar con secciones:
- **GENERAL**: Inicio
- **MI TRABAJO**: Ventas, Productos
- **REPORTES**: Reporte Ventas, Reporte Productos

Badge del rol en el topbar muestra "CAJERO" en naranja.  
El footer del sidebar muestra el avatar con iniciales del cajero y botón de logout.

---

## Acceso y seguridad

El middleware `Es Cajero` (`app/Http/Middleware/EsCajero.php`) protege todas las rutas `/cajero/*`:
- Si el usuario no es cajero (`role_id != 2`), lo redirige a `/admin/inicio`
- Si no está autenticado, Laravel lo redirige al login
