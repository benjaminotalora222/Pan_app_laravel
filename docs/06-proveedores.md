# Módulo de Proveedores

## ¿Para qué sirve?

Lleva el registro de los proveedores que suministran insumos a la panadería. Permite agregar, editar y eliminar proveedores con sus datos de contacto y estado (activo/inactivo).

---

## Funcionalidades

### 1. Ver lista de proveedores
- Tabla con columnas: #, Nombre, Teléfono, Correo, Dirección, Estado, Acciones
- Estado muestra badge verde (Activo) o rojo (Inactivo)

### 2. Agregar proveedor (modal)
- Campos: Nombre (requerido), Teléfono, Correo, Dirección
- Selector de estado con botones visuales: ✔ Activo / ✕ Inactivo (default: Activo)

### 3. Editar proveedor (modal)
- Se precarga con los datos actuales del proveedor
- El campo estado se puede cambiar entre Activo e Inactivo

### 4. Eliminar proveedor
- Elimina el registro permanentemente
- Si el proveedor está vinculado a insumos, el campo `id_proveedor` en esos insumos queda en `null` (por la restricción `nullOnDelete()`)

---

## Tabla de base de datos

### `proveedores`
| Campo | Tipo | Descripción |
|---|---|---|
| `id_proveedor` | PK | Identificador único |
| `nombre` | string(100) | Nombre del proveedor |
| `telefono` | string(20) | Teléfono de contacto |
| `correo` | string(100) | Correo electrónico |
| `direccion` | string(150) | Dirección física |
| `estado` | string(20) | `Activo` o `Inactivo` |
| `fecha_registro` | datetime | Fecha de creación (automática) |

---

## Archivos involucrados

### Modelo

**`App\Models\Proveedor`** — tabla `proveedores`
- `getRouteKeyName()` devuelve `id_proveedor`
- `insumos()` → `hasMany(Insumo)` — permite saber qué insumos tiene cada proveedor

### Controlador

**`app/Http/Controllers/Admin/ProveedoresController.php`**

| Método | Ruta | Función |
|---|---|---|
| `index()` | GET /admin/proveedores | Lista todos los proveedores |
| `store()` | POST /admin/proveedores | Crea proveedor con estado Activo por defecto |
| `update()` | PUT /admin/proveedores/{proveedor} | Edita datos y estado |
| `destroy()` | DELETE /admin/proveedores/{proveedor} | Elimina proveedor |

La validación usa `validateWithBag('store')` y `validateWithBag('update')` para separar errores entre los dos modales.

### Rutas

```
GET    /admin/proveedores                → lista de proveedores
POST   /admin/proveedores                → crear proveedor
PUT    /admin/proveedores/{proveedor}    → editar proveedor
DELETE /admin/proveedores/{proveedor}    → eliminar proveedor
```

### Vista

**`resources/views/admin/proveedores/index.blade.php`**

- Tabla con badge de estado (verde/rojo)
- Modal "Agregar Proveedor" con selector visual de estado (dos botones)
- Modal "Editar Proveedor" precargado con JS (`abrirModalEditar(id, nombre, telefono, correo, direccion, estado)`)
- Función `seleccionarEstado(prefix, valor)` en JavaScript maneja el estado visual de los botones de Activo/Inactivo
