# Módulo de Inventario

## ¿Para qué sirve?

Controla el stock de los insumos (materias primas) de la panadería. Permite ver cuánto hay de cada insumo, ajustar cantidades (entradas y salidas) y consultar el historial completo de movimientos de cada insumo.

---

## Funcionalidades

### 1. Ver el inventario
- Lista todos los insumos con su nombre, descripción, proveedor, unidad de medida, cantidad actual y estado
- **Estado OK** (verde): cantidad > 5
- **Estado Bajo** (amarillo): cantidad ≤ 5
- Última fecha de actualización de cada registro

### 2. Métricas (3 tarjetas)
| Métrica | Descripción |
|---|---|
| Total Insumos | Cantidad de insumos registrados |
| Stock Suficiente | Insumos con cantidad > 5 |
| Stock Bajo (≤5) | Insumos en alerta, se muestra en naranja/rojo si hay alguno |

### 3. Ajustar stock (modal)
- Botón "+ Ajustar Stock" en el encabezado de la tabla
- En el modal se selecciona:
  - **Insumo**: selector con todos los insumos que tienen registro en inventario
  - **Tipo**: Entrada (suma al stock) o Salida (resta del stock)
  - **Cantidad**: número entero positivo
  - **Motivo**: texto opcional (ej. "Compra a proveedor", "Uso en producción")
- No permite salidas que dejen el stock en negativo

### 4. Ver historial de un insumo
- Muestra todos los movimientos del insumo: fecha, tipo (📥 Entrada / 📤 Salida), cantidad (+verde / -rojo) y motivo
- Accesible desde el botón 📋 en cada fila

---

## Reglas de negocio

- Cuando se crea un insumo nuevo (módulo Insumos), automáticamente se crea su registro en `inventario_insumos` con `cantidad_actual = 0`
- Un ajuste de salida no puede reducir el stock por debajo de 0
- Cada ajuste queda registrado en `movimientos_inventario` con tipo, cantidad, motivo y fecha

---

## Tablas de base de datos

### `inventario_insumos`
| Campo | Tipo | Descripción |
|---|---|---|
| `id_inventario` | PK | Identificador único |
| `id_insumo` | FK → insumos | A qué insumo pertenece |
| `cantidad_actual` | integer | Stock actual |
| `fecha_actualizacion` | datetime | Última vez que se modificó |

### `movimientos_inventario`
| Campo | Tipo | Descripción |
|---|---|---|
| `id_movimiento` | PK | Identificador único |
| `id_insumo` | FK → insumos | Qué insumo se movió |
| `tipo` | string | `entrada` o `salida` |
| `cantidad` | integer | Cuántas unidades se movieron |
| `motivo` | string | Razón del movimiento |
| `fecha` | datetime | Cuándo ocurrió |

---

## Archivos involucrados

### Modelos

| Modelo | Tabla | Relaciones |
|---|---|---|
| `App\Models\Insumo` | `insumos` | `inventario()`, `movimientos()`, `proveedor()` |
| `App\Models\InventarioInsumo` | `inventario_insumos` | `insumo()` |
| `App\Models\MovimientoInventario` | `movimientos_inventario` | `insumo()` |

### Controlador

**`app/Http/Controllers/Admin/InventarioController.php`**

| Método | Ruta | Función |
|---|---|---|
| `index()` | GET /admin/inventario | Lista todos los insumos con su stock y calcula las 3 métricas. También prepara `$insumosConInventario` para el selector del modal |
| `ajustar()` | PATCH /admin/inventario/{inventario}/ajustar | Actualiza `cantidad_actual` (suma o resta) y crea el `MovimientoInventario` |
| `historial()` | GET /admin/inventario/{insumo}/historial | Lista todos los movimientos del insumo ordenados por fecha |

### Rutas

```
GET   /admin/inventario                        → ver lista de inventario
PATCH /admin/inventario/{inventario}/ajustar   → ajustar stock
GET   /admin/inventario/{insumo}/historial     → historial de un insumo
```

El `{inventario}` corresponde al `id_inventario` de `inventario_insumos`.  
El `{insumo}` corresponde al `id_insumo` de `insumos` (definido por `getRouteKeyName()`).

### Vistas

| Vista | Función |
|---|---|
| `resources/views/admin/inventario/index.blade.php` | Tabla de inventario con 3 métricas y modal de ajuste. El modal tiene selector de insumo, botones de tipo Entrada/Salida, campo de cantidad y motivo |
| `resources/views/admin/inventario/historial.blade.php` | Detalle del insumo con su stock actual y tabla de todos los movimientos con colores (verde=entrada, rojo=salida) |
