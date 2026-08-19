# Módulo de Insumos

## ¿Para qué sirve?

Administra el catálogo de insumos (materias primas) que usa la panadería para producir sus productos. Ejemplos: harina de trigo, azúcar, huevos, mantequilla, levadura.

Este módulo es la base del módulo de Inventario — cada insumo tiene automáticamente un registro de stock en `inventario_insumos`.

---

## Funcionalidades

### 1. Ver lista de insumos
- Tabla con columnas: #, Nombre, Descripción, Unidad de Medida (badge naranja), Proveedor (badge verde o "Sin proveedor"), Acciones

### 2. Agregar insumo (modal)
- **Nombre** (requerido): ej. "Harina de trigo"
- **Descripción** (opcional): texto libre
- **Unidad de medida** (requerido): selector con opciones: Kilo, Gramo, Litro, Mililitro, Unidad, Docena, Libra, Arroba, Bulto
- **Proveedor** (opcional): selector con los proveedores activos
- Al crear el insumo, automáticamente se crea su registro en `inventario_insumos` con `cantidad_actual = 0`

### 3. Editar insumo (modal)
- Precarga todos los campos incluyendo el proveedor seleccionado

### 4. Eliminar insumo
- Elimina el insumo y su registro de inventario (por `cascadeOnDelete`)
- También se eliminan sus movimientos de inventario

---

## Relación con otros módulos

| Módulo | Relación |
|---|---|
| **Inventario** | Cada insumo tiene un registro en `inventario_insumos`. El módulo de inventario usa los insumos para mostrar y ajustar stock |
| **Proveedores** | Un insumo puede tener un proveedor asociado (opcional). Si el proveedor se elimina, el `id_proveedor` queda en `null` |
| **Productos** | La tabla `producto_insumo` relaciona productos con los insumos que necesitan (receta). Esta relación existe en la BD pero no está implementada en la UI aún |

---

## Tabla de base de datos

### `insumos`
| Campo | Tipo | Descripción |
|---|---|---|
| `id_insumo` | PK | Identificador único |
| `nombre` | string(100) | Nombre del insumo |
| `descripcion` | string(150) | Descripción opcional |
| `unidad_medida` | string(50) | Unidad en que se mide |
| `id_proveedor` | FK → proveedores | Proveedor que lo suministra (nullable) |

---

## Archivos involucrados

### Modelo

**`App\Models\Insumo`** — tabla `insumos`
- `getRouteKeyName()` → `id_insumo`
- `inventario()` → `hasOne(InventarioInsumo)` — stock actual
- `movimientos()` → `hasMany(MovimientoInventario)` — historial
- `proveedor()` → `belongsTo(Proveedor)` — proveedor asociado

### Controlador

**`app/Http/Controllers/Admin/InsumosController.php`**

| Método | Ruta | Función |
|---|---|---|
| `index()` | GET /admin/insumos | Lista insumos con proveedor. Pasa también `$proveedores` para el selector del modal |
| `store()` | POST /admin/insumos | Crea insumo y crea automáticamente el registro en `inventario_insumos` con cantidad 0 |
| `update()` | PUT /admin/insumos/{insumo} | Edita nombre, descripción, unidad y proveedor |
| `destroy()` | DELETE /admin/insumos/{insumo} | Elimina insumo (inventario y movimientos se eliminan en cascada) |

### Rutas

```
GET    /admin/insumos              → lista de insumos
POST   /admin/insumos              → crear insumo
PUT    /admin/insumos/{insumo}     → editar insumo
DELETE /admin/insumos/{insumo}     → eliminar insumo
```

### Vista

**`resources/views/admin/insumos/index.blade.php`**

- Badge naranja para la unidad de medida
- Badge verde con ícono 🚚 para el proveedor, o texto gris "Sin proveedor"
- Modal "Nuevo Insumo" con campos con iconos (🌾 para nombre, ✏ para unidad, 🚚 para proveedor)
- Modal "Editar Insumo" precargado con JS
- Los modales usan `validateWithBag('store')` y `validateWithBag('update')` para errores independientes
