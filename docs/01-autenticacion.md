# Módulo de Autenticación

## ¿Para qué sirve?

Controla quién puede entrar al sistema y a qué parte puede acceder según su rol. Es el punto de entrada de toda la aplicación.

---

## Flujo de login

1. El usuario entra a `/login`
2. Ingresa correo y contraseña
3. Laravel verifica las credenciales contra la tabla `users`
4. Si son correctas, se crea la sesión y se redirige según el rol:
   - `role_id = 1` (Admin) → `/admin/inicio`
   - `role_id = 2` (Cajero) → `/cajero/inicio`

## Flujo de registro

1. El usuario entra a `/register`
2. Llena nombre, apellido, correo, contraseña y rol
3. Se crea el usuario en la tabla `users`
4. El `role_id` tiene `default(2)` en la BD, es decir, si no se especifica queda como Cajero
5. Se inicia sesión automáticamente y redirige al panel correspondiente

---

## Archivos involucrados

### Controladores

| Archivo | Función |
|---|---|
| `app/Http/Controllers/Auth/AuthenticatedSessionController.php` | Maneja el login y logout. El método `store()` autentica al usuario y redirige según `role_id` |
| `app/Http/Controllers/Auth/RegisteredUserController.php` | Maneja el registro. Valida los campos, crea el usuario y lo logea automáticamente |

### Middleware de roles

| Archivo | Función |
|---|---|
| `app/Http/Middleware/EsAdmin.php` | Protege las rutas `/admin/*`. Si el usuario no es admin (`role_id=1`), lo redirige al panel cajero |
| `app/Http/Middleware/EsCajero.php` | Protege las rutas `/cajero/*`. Si el usuario no es cajero (`role_id=2`), lo redirige al panel admin |

Los middlewares se registran en `bootstrap/app.php` con los alias `admin` y `cajero`.

### Rutas (`routes/auth.php`)

| Ruta | Función |
|---|---|
| `GET /login` | Muestra el formulario de login |
| `POST /login` | Procesa el login |
| `POST /logout` | Cierra la sesión y redirige a `/` |
| `GET /register` | Muestra el formulario de registro |
| `POST /register` | Procesa el registro |

### Vistas

| Vista | Función |
|---|---|
| `resources/views/auth/login.blade.php` | Formulario de login con dos columnas: panel izquierdo decorativo y formulario derecho. Incluye link de registro |
| `resources/views/auth/register.blade.php` | Formulario de registro con campos: nombres, apellidos, correo, contraseña, confirmar contraseña, rol |

---

## Roles del sistema

| ID | Nombre | Acceso |
|---|---|---|
| 1 | Admin | Panel completo: ventas, inventario, productos, proveedores, insumos, reportes, usuarios |
| 2 | Cajero | Panel limitado: ventas, productos (solo lectura), reportes propios |

Los roles se crean automáticamente en la migración `2026_07_29_000000_create_roles_table.php`.

---

## Seguridad

- Las contraseñas se encriptan con `bcrypt` (cast `hashed` en el modelo `User`)
- El campo `role_id` en `users` tiene `default(2)` — si no se especifica, el usuario es cajero
- Ningún usuario puede acceder a rutas del otro rol — los middlewares los redirigen automáticamente
- El registro está activo (`routes/auth.php`) pero puede deshabilitarse comentando las rutas
