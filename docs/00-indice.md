# PanApp — Documentación Técnica

Sistema de gestión para panaderías colombianas.  
Desarrollado con **Laravel 11** + **MySQL** + **Tailwind CSS** (vía CDN en algunos layouts).

---

## Índice de documentación

| # | Módulo | Archivo | Descripción |
|---|---|---|---|
| 1 | Autenticación | [01-autenticacion.md](./01-autenticacion.md) | Login, registro, roles y middleware de acceso |
| 2 | Dashboard Admin | [02-dashboard-admin.md](./02-dashboard-admin.md) | Panel de inicio del administrador con métricas generales |
| 3 | Ventas | [03-ventas.md](./03-ventas.md) | Registro, listado, detalle y anulación de ventas |
| 4 | Inventario | [04-inventario.md](./04-inventario.md) | Control de stock de insumos con ajustes e historial |
| 5 | Productos | [05-productos.md](./05-productos.md) | Catálogo de productos con imágenes y precios |
| 6 | Proveedores | [06-proveedores.md](./06-proveedores.md) | Registro de proveedores de insumos |
| 7 | Insumos | [07-insumos.md](./07-insumos.md) | Catálogo de materias primas con unidades y proveedores |
| 8 | Usuarios | [08-usuarios.md](./08-usuarios.md) | Gestión de cuentas, roles y estados |
| 9 | Reportes | [09-reportes.md](./09-reportes.md) | Estadísticas de ventas y productos con exportación a PDF |
| 10 | Dashboard Cajero | [10-dashboard-cajero.md](./10-dashboard-cajero.md) | Panel de inicio del cajero con sus propias métricas |

---

## Estructura de roles

```
Admin (role_id = 1)
├── /admin/inicio       Dashboard general
├── /admin/ventas       Todas las ventas del sistema
├── /admin/inventario   Control de stock
├── /admin/productos    CRUD de productos
├── /admin/proveedores  CRUD de proveedores
├── /admin/insumos      CRUD de insumos
├── /admin/reportes     Reportes del sistema completo
└── /admin/usuarios     Gestión de usuarios

Cajero (role_id = 2)
├── /cajero/inicio      Dashboard personal
├── /cajero/ventas      Sus propias ventas (puede registrar y ver)
├── /cajero/productos   Solo lectura del catálogo
└── /cajero/reportes    Sus propios reportes
```

---

## Stack tecnológico

| Tecnología | Versión | Uso |
|---|---|---|
| PHP | 8.3 | Lenguaje backend |
| Laravel | 11 | Framework |
| MySQL | 8 | Base de datos |
| Carbon | incluido en Laravel | Manejo de fechas |
| Blade | incluido en Laravel | Motor de plantillas |
| CSS puro | - | Estilos del sistema (sin framework externo en layouts custom) |
| Tailwind CSS | CDN | Landing page (`welcome.blade.php`) |

---

## Comandos útiles

```bash
# Correr migraciones desde cero (borra todo)
php artisan migrate:fresh --seed

# Correr migraciones pendientes
php artisan migrate

# Limpiar caché de vistas compiladas
php artisan view:clear

# Crear symlink para imágenes de productos
php artisan storage:link

# Ver todas las rutas registradas
php artisan route:list

# Ver rutas de un módulo específico
php artisan route:list --path=admin
php artisan route:list --path=cajero
```

---

## Base de datos — Tablas principales

| Tabla | Descripción |
|---|---|
| `users` | Usuarios del sistema (admins y cajeros) |
| `roles` | Roles disponibles (admin, cajero) |
| `ventas` | Cabecera de cada venta |
| `detalle_venta` | Líneas de productos por venta |
| `metodos_pago` | Métodos de pago disponibles |
| `productos` | Catálogo de productos |
| `insumos` | Materias primas |
| `inventario_insumos` | Stock actual de cada insumo |
| `movimientos_inventario` | Historial de entradas y salidas de stock |
| `proveedores` | Proveedores de insumos |
| `producto_insumo` | Relación receta: qué insumos necesita cada producto |
