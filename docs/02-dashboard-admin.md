# Módulo de Dashboard — Admin

## ¿Para qué sirve?

Es la pantalla de inicio del administrador. Muestra un resumen general del negocio: ventas del día, ingresos, ventas completadas históricas e insumos con stock bajo. También muestra la actividad reciente y los productos más vendidos del mes.

---

## ¿Qué información muestra?

### Métricas (4 tarjetas)

| Métrica | Cómo se calcula |
|---|---|
| Ventas del día | Cuenta las ventas de la tabla `ventas` donde la fecha es hoy |
| Ingresos del día | Suma el campo `total` de ventas completadas de hoy |
| Ventas completadas | Cuenta el total histórico de ventas con `estado = 'completada'` |
| Insumos stock bajo | Cuenta los registros en `inventario_insumos` donde `cantidad_actual <= 5` |

### Actividad Reciente

Muestra las **últimas 5 ventas** del sistema ordenadas por fecha descendente. Por cada venta muestra:
- Número de venta (formateado como #0001)
- Fecha y hora
- Método de pago
- Total
- Estado (completada = verde, anulada = rojo)
- Botón para ver el detalle

### Top Productos

Muestra los **5 productos más vendidos del mes actual** basándose en la suma de `cantidad` en `detalle_venta` cruzado con `ventas` del mes actual.

---

## Archivos involucrados

### Controlador

**`app/Http/Controllers/Admin/InicioController.php`** — método `index()`

Consultas que realiza:
1. `Venta::whereDate('fecha', $hoy)->count()` → ventas del día
2. `Venta::whereDate('fecha', $hoy)->where('estado','completada')->sum('total')` → ingresos del día
3. `Venta::where('estado','completada')->count()` → total completadas
4. `InventarioInsumo::where('cantidad_actual','<=',5)->count()` → stock bajo
5. `Venta::with('metodoPago')->orderByDesc('fecha')->limit(5)->get()` → últimas 5 ventas
6. `DB::table('detalle_venta')->join(...)` → top productos del mes

### Ruta

```
GET /admin/inicio → admin.inicio → InicioController@index
```

### Vista

**`resources/views/admin/inicio.blade.php`**

Estructura:
- Banner de bienvenida naranja con fecha, nombre del usuario y botón "Nueva Venta"
- Grid de 4 métricas
- Sección inferior en dos columnas:
  - Izquierda: tabla "Actividad Reciente" con las últimas 5 ventas
  - Derecha: panel "Top Productos" con ranking del mes

### Layout

**`resources/views/layouts/admin.blade.php`**

El layout completo del panel admin incluye:
- Sidebar con navegación por módulos agrupada en secciones: General, Operaciones, Administración
- Topbar con título de página y badge de rol
- Footer del usuario con avatar, nombre, rol y botón de logout
