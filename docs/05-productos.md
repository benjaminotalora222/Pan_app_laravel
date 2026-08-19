# Módulo de Productos

## ¿Para qué sirve?

Administra el catálogo de productos que vende la panadería. Permite agregar, editar y eliminar productos con nombre, descripción, categoría, precio, unidad de medida e imagen.

---

## Funcionalidades

### 1. Ver catálogo
- Muestra todos los productos como tarjetas (grid responsive)
- Cada tarjeta muestra:
  - Imagen del producto (o emoji 🍞 si no tiene)
  - Badge de categoría sobre la imagen
  - Nombre del producto
  - Descripción breve
  - Precio en pesos colombianos
  - Unidad de medida (badge gris)
  - Botones de editar y eliminar (solo para admin)

### 2. Agregar producto (modal)
- Campo para subir imagen con preview antes de guardar
- Nombre, descripción, categoría, unidad de medida y precio
- La imagen se guarda en `storage/app/public/productos/`
- El public symlink se crea con `php artisan storage:link`

### 3. Editar producto (modal)
- Se precarga con todos los datos del producto incluyendo la imagen actual
- Si se sube imagen nueva, la anterior se elimina del disco automáticamente

### 4. Eliminar producto
- Elimina el registro de la BD y la imagen asociada del disco
- Se pide confirmación antes de eliminar

### Permisos por rol
| Acción | Admin | Cajero |
|---|---|---|
| Ver productos | ✓ | ✓ |
| Agregar producto | ✓ | ✗ |
| Editar producto | ✓ | ✗ |
| Eliminar producto | ✓ | ✗ |

El cajero ve las tarjetas en modo "Solo lectura" sin botones de acción.

---

## Tabla de base de datos

### `productos`
| Campo | Tipo | Descripción |
|---|---|---|
| `id_producto` | PK | Identificador único |
| `nombre` | string(100) | Nombre del producto |
| `descripcion` | string(150) | Descripción opcional |
| `categoria` | string(50) | Ej. Pan, Torta, Postre |
| `precio` | decimal(10,2) | Precio de venta en pesos |
| `unidad_medida` | string(50) | Ej. Unidad, Docena |
| `imagen` | string(255) | Ruta relativa en storage (ej. `productos/foto.jpg`) |

---

## Archivos involucrados

### Modelo

**`App\Models\Producto`** — tabla `productos`
- `getRouteKeyName()` devuelve `id_producto` para route binding
- Relación `detallesVenta()` → `hasMany(DetalleVenta)` para reportes de ventas

### Controlador

**`app/Http/Controllers/Admin/ProductosController.php`**

| Método | Ruta | Función |
|---|---|---|
| `index()` | GET /admin/productos | Lista todos los productos |
| `store()` | POST /admin/productos | Crea producto, guarda imagen en storage |
| `update()` | PUT /admin/productos/{producto} | Edita producto, reemplaza imagen si se sube una nueva |
| `destroy()` | DELETE /admin/productos/{producto} | Elimina producto y su imagen |

La validación usa `validateWithBag('store')` y `validateWithBag('update')` para separar los errores de los dos modales.

### Rutas

```
GET    /admin/productos              → catálogo de productos
POST   /admin/productos              → crear producto
PUT    /admin/productos/{producto}   → editar producto
DELETE /admin/productos/{producto}   → eliminar producto

GET    /cajero/productos             → catálogo (solo lectura, sin acciones)
```

### Vista

**`resources/views/admin/productos/index.blade.php`**

- Detecta el rol con `auth()->user()->role_id` para mostrar u ocultar el botón "Agregar" y los controles de editar/eliminar
- Modal "Agregar Producto" con preview de imagen
- Modal "Editar Producto" precargado con JS
- Si la validación falla, el modal correcto se reabre automáticamente

### Almacenamiento de imágenes

- Las imágenes se guardan con `$request->file('imagen')->store('productos', 'public')`
- Se acceden públicamente via `asset('storage/' . $producto->imagen)`
- Para que esto funcione debe existir el symlink: `php artisan storage:link`
