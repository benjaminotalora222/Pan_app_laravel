# Módulo de Usuarios

## ¿Para qué sirve?

Permite al administrador gestionar las cuentas del sistema: crear usuarios, asignarles roles, activarlos/desactivarlos y eliminarlos. Solo accesible para el rol Admin.

---

## Funcionalidades

### 1. Ver lista de usuarios
- Tabla con columnas: #, Nombre (con avatar de iniciales), Correo, Rol (badge de color), Estado (Activo/Inactivo), Fecha de registro, Acciones
- Buscador en tiempo real por nombre o correo
- **Métricas** (4 tarjetas): Total usuarios, Admins, Cajeros, Activos

### 2. Agregar usuario (modal)
- Nombre completo, correo, contraseña, confirmar contraseña, rol (Admin o Cajero)
- El usuario se crea con `activo = true` por defecto

### 3. Editar usuario (modal)
- Permite cambiar nombre, correo y rol
- **No permite cambiar la contraseña** (por seguridad, requeriría un proceso separado)
- El modal se precarga con los datos del usuario al hacer click en ✏

### 4. Activar / Desactivar usuario
- Botón 🚫 en cada fila
- Invierte el campo `activo`: `true → false` o `false → true`
- **Protección**: no se puede desactivar la propia cuenta

### 5. Eliminar usuario
- Elimina permanentemente el registro
- **Protección**: no se puede eliminar la propia cuenta
- Se pide confirmación antes de eliminar

---

## Colores de los roles

| Rol | Color badge | Color avatar |
|---|---|---|
| Admin | Morado (`badge-admin`) | Gradiente azul-morado |
| Cajero | Naranja (`badge-cajero`) | Gradiente naranja |

---

## Tabla de base de datos

### `users`
| Campo | Tipo | Descripción |
|---|---|---|
| `id` | PK | Identificador único |
| `name` | string | Nombre completo |
| `email` | string, unique | Correo (usado para login) |
| `password` | string | Contraseña encriptada con bcrypt |
| `role_id` | FK → roles | Rol del usuario (default: 2 = cajero) |
| `activo` | boolean | Si la cuenta está habilitada (default: true) |
| `created_at` | datetime | Fecha de registro |

### `roles`
| ID | Nombre | Descripción |
|---|---|---|
| 1 | admin | Administrador del sistema |
| 2 | cajero | Cajero de la panadería |

---

## Archivos involucrados

### Modelos

**`App\Models\User`** — tabla `users`
- `role()` → `belongsTo(Role)` — rol del usuario
- Cast `activo` → `boolean`
- Cast `created_at` → `datetime`

**`App\Models\Role`** — tabla `roles`
- `users()` → `hasMany(User)` — usuarios con ese rol

### Controlador

**`app/Http/Controllers/Admin/UsuariosController.php`**

| Método | Ruta | Función |
|---|---|---|
| `index()` | GET /admin/usuarios | Lista usuarios con buscador y 4 métricas |
| `store()` | POST /admin/usuarios | Crea usuario. Validación con bag `store` |
| `update()` | PUT /admin/usuarios/{usuario} | Edita nombre, correo y rol. Validación con bag `update` |
| `toggleEstado()` | PATCH /admin/usuarios/{usuario}/estado | Activa o desactiva. Protección contra autodesactivación |
| `destroy()` | DELETE /admin/usuarios/{usuario} | Elimina. Protección contra autoelminación |

### Rutas

```
GET    /admin/usuarios                    → lista de usuarios
POST   /admin/usuarios                    → crear usuario
PUT    /admin/usuarios/{usuario}          → editar usuario
PATCH  /admin/usuarios/{usuario}/estado   → activar/desactivar
DELETE /admin/usuarios/{usuario}          → eliminar usuario
```

### Vista

**`resources/views/admin/usuarios/index.blade.php`**

- 4 métricas en grid
- Tabla con avatares de iniciales con colores por rol
- Modal "Agregar" con bag de errores `store`
- Modal "Editar" precargado con JS (`abrirModalEditar(id, nombre, email, roleId)`)
- Los errores de cada modal son independientes gracias a los named error bags
- Si hay errores de validación, el modal correspondiente se reabre automáticamente

### Migración adicional

`database/migrations/2026_08_11_000000_add_activo_to_users_table.php`  
Agrega la columna `activo boolean default true` a la tabla `users`.
