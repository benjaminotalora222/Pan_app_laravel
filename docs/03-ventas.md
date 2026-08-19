# Módulo de Ventas

## ¿Para qué sirve?

Permite registrar, visualizar y anular las transacciones de venta de la panadería. Cada venta contiene uno o más productos, un método de pago, el cajero que la registró, y un estado.

---

## Funcionalidades

### 1. Listar ventas
- Muestra todas las ventas agrupadas por día
- Cada grupo tiene un encabezado naranja con la fecha y el total del día
- Filtros por período: Todas / Hoy / Esta semana / Este mes
- Buscador por número de venta o nombre de cajero

### 2. Registrar una venta (modal)
- Se abre con el botón "+ Nueva Venta"
- El cajero selecciona el método de pago (tarjetas visuales: Efectivo, Nequi, etc.)
- Agrega uno o más productos con sus cantidades
- El subtotal y total se calculan automáticamente con JavaScript
- Al enviar, se crea la venta y sus detalles en una transacción atómica

### 3. Ver detalle de una venta
- Muestra todos los productos, precios unitarios, cantidades y subtotales
- Información del método de pago, fecha, estado y cajero
- Opción de anular si la venta no está ya anulada

### 4. Anular una venta
- Cambia el campo `estado` a `'anulada'`
- No elimina el registro — queda como historial
- No se puede anular una venta que ya está anulada

---

## Reglas de negocio

- Una venta debe tener al menos 1 producto
- Debe seleccionarse un método de pago
- El `id_usuario` se asigna automáticamente con el usuario autenticado (`auth()->id()`)
- El `total` se calcula sumando los subtotales de cada `detalle_venta`
- Toda la creación (venta + detalles) ocurre dentro de `DB::transaction()` — si algo falla, todo se revierte

---

## Tablas de base de datos

### `ventas`
| Campo | Tipo | Descripción |
|---|---|---|
| `id_venta` | PK | Identificador único |
| `fecha` | datetime | Fecha y hora del registro |
| `total` | decimal | Monto total de la venta |
| `id_usuario` | FK → users | Quién registró la venta |
| `id_metodo_pago` | FK → metodos_pago | Cómo se pagó |
| `estado` | string | `completada`, `anulada`, `pendiente` |

### `detalle_venta`
| Campo | Tipo | Descripción |
|---|---|---|
| `id_detalle` | PK | Identificador único |
| `id_venta` | FK → ventas | A qué venta pertenece |
| `id_producto` | FK → productos | Qué producto se vendió |
| `cantidad` | integer | Unidades vendidas |
| `precio_unitario` | decimal | Precio al momento de la venta |
| `subtotal` | decimal | `cantidad × precio_unitario` |

### `metodos_pago`
| Campo | Tipo | Descripción |
|---|---|---|
| `id_metodo_pago` | PK | Identificador único |
| `nombre` | string | Efectivo, Nequi, Daviplata, Tarjeta |

---

## Archivos involucrados

### Modelos

| Modelo | Tabla | Relaciones |
|---|---|---|
| `App\Models\Venta` | `ventas` | `usuario()`, `metodoPago()`, `detalles()` |
| `App\Models\DetalleVenta` | `detalle_venta` | `venta()`, `producto()` |
| `App\Models\MetodoPago` | `metodos_pago` | `ventas()` |

El modelo `Venta` tiene `getRouteKeyName()` que devuelve `id_venta` para el route binding.

### Controladores

**Admin:** `app/Http/Controllers/Admin/VentasController.php`

| Método | Ruta | Función |
|---|---|---|
| `index()` | GET /admin/ventas | Lista con filtros, métricas y datos para el modal |
| `store()` | POST /admin/ventas | Crea venta y detalles en transacción |
| `show()` | GET /admin/ventas/{venta} | Detalle de una venta |
| `destroy()` | DELETE /admin/ventas/{venta} | Anula la venta |

**Cajero:** `app/Http/Controllers/Cajero/VentasController.php`  
Misma lógica pero bajo el prefijo `/cajero/` y con las rutas `cajero.*`

### Rutas

```
GET    /admin/ventas              → lista de ventas
POST   /admin/ventas              → registrar venta
GET    /admin/ventas/{venta}      → detalle de venta
DELETE /admin/ventas/{venta}      → anular venta

GET    /cajero/ventas             → lista (mismo controlador, layout cajero)
POST   /cajero/ventas             → registrar
GET    /cajero/ventas/{venta}     → detalle
DELETE /cajero/ventas/{venta}     → anular
```

### Vistas

| Vista | Función |
|---|---|
| `resources/views/admin/ventas/index.blade.php` | Lista principal con modal de nueva venta. Detecta el rol para usar el layout correcto (`layouts.admin` o `layouts.cajero`) y las rutas correctas (`$rp = 'admin'` o `'cajero'`) |
| `resources/views/admin/ventas/show.blade.php` | Detalle de la venta. También detecta el layout por rol |
