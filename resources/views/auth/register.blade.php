<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registrarse - PanApp</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            background: #fdecd8;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Inter', ui-sans-serif, system-ui, sans-serif;
            padding: 20px;
        }
        .wrapper { width: 100%; max-width: 820px; }

        /* Logo */
        .logo { display: flex; align-items: center; gap: 10px; text-decoration: none; justify-content: center; margin-bottom: 18px; }
        .logo-icon { width: 40px; height: 40px; background: linear-gradient(135deg,#fb923c,#f97316); border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; }
        .logo-text { font-size: 1.4rem; font-weight: 800; color: #111; }
        .logo-text span { color: #f97316; }

        /* Card */
        .card { display: flex; border-radius: 20px; overflow: hidden; box-shadow: 0 16px 48px rgba(0,0,0,.13); }

        /* Lado izquierdo */
        .left {
            width: 260px;
            min-width: 260px;
            background: linear-gradient(160deg,#fb923c,#f97316);
            padding: 36px 26px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            color: #fff;
        }
        .left h2 { font-size: 1.5rem; font-weight: 800; line-height: 1.2; margin-bottom: 10px; }
        .left .desc { font-size: 0.8rem; line-height: 1.55; color: rgba(255,255,255,.85); }
        .features { margin-top: 20px; display: flex; flex-direction: column; gap: 9px; }
        .feat { display: flex; align-items: center; gap: 8px; font-size: 0.77rem; color: rgba(255,255,255,.9); }
        .dot { width: 6px; height: 6px; background: rgba(255,255,255,.7); border-radius: 50%; flex-shrink: 0; }
        .left-foot { display: flex; align-items: center; gap: 9px; }
        .shield { width: 34px; height: 34px; background: rgba(255,255,255,.22); border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: .9rem; flex-shrink: 0; }
        .left-foot p { font-size: .7rem; color: rgba(255,255,255,.82); }

        /* Lado derecho */
        .right { flex: 1; background: #fff; padding: 30px 32px; overflow-y: auto; }
        .icon-box { width: 44px; height: 44px; background: #fff7ed; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.25rem; margin-bottom: 10px; }
        .right h1 { font-size: 1.3rem; font-weight: 800; color: #111; margin-bottom: 3px; }
        .right .sub { font-size: .78rem; color: #9ca3af; margin-bottom: 18px; }

        /* Alertas */
        .alert { border-radius: 10px; padding: 10px 14px; margin-bottom: 14px; font-size: .78rem; }
        .alert-err { background: #fef2f2; border: 1px solid #fecaca; color: #dc2626; }

        /* Grid */
        .grid2 { display: grid; grid-template-columns: 1fr 1fr; gap: 0 14px; }
        .full { grid-column: 1/-1; }
        .fg { margin-bottom: 11px; }
        label.lbl { display: block; font-size: .64rem; font-weight: 700; letter-spacing: .09em; text-transform: uppercase; color: #6b7280; margin-bottom: 5px; }

        /* Inputs */
        .iw { display: flex; align-items: center; gap: 8px; background: #f3f4f6; border-radius: 10px; padding: 9px 12px; }
        .iw .ic { font-size: .85rem; flex-shrink: 0; }
        .iw input, .iw select { flex: 1; border: none; background: transparent; outline: none; font-size: .82rem; color: #374151; min-width: 0; }
        .iw input::placeholder { color: #9ca3af; }
        .iw select { cursor: pointer; }
        .eye { background: none; border: none; cursor: pointer; font-size: .85rem; color: #9ca3af; padding: 0; flex-shrink: 0; }

        /* Botón */
        .btn { width: 100%; background: #f97316; color: #fff; border: none; border-radius: 12px; padding: 12px; font-size: .88rem; font-weight: 700; cursor: pointer; margin-top: 6px; transition: background .2s; }
        .btn:hover { background: #ea580c; }

        /* Divisor */
        .div { display: flex; align-items: center; gap: 10px; margin: 14px 0; }
        .div hr { flex: 1; border: none; border-top: 1px solid #e5e7eb; }
        .div span { font-size: .72rem; color: #9ca3af; }

        /* Links */
        .links { text-align: center; }
        .links p { font-size: .82rem; color: #6b7280; margin-bottom: 5px; }
        .links p a { color: #f97316; font-weight: 700; text-decoration: none; }
        .links a.back { font-size: .78rem; color: #9ca3af; text-decoration: none; display: block; }

        @media (max-width: 620px) {
            .left { display: none; }
            .right { padding: 24px 20px; }
            .grid2 { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
<div class="wrapper">

    <a href="/" class="logo">
        <div class="logo-icon">🍞</div>
        <span class="logo-text">Pan<span>App</span></span>
    </a>

    <div class="card">

        <!-- Izquierdo -->
        <div class="left">
            <div>
                <h2>¡Crea tu<br>cuenta!</h2>
                <p class="desc">Únete a PanApp y empieza a gestionar tu panadería de forma fácil y rápida.</p>
                <div class="features">
                    <div class="feat"><div class="dot"></div>Registro de ventas diarias</div>
                    <div class="feat"><div class="dot"></div>Control de inventario</div>
                    <div class="feat"><div class="dot"></div>Reportes y análisis</div>
                    <div class="feat"><div class="dot"></div>Catálogo de productos</div>
                </div>
            </div>
            <div class="left-foot">
                <div class="shield">🔒</div>
                <p>Acceso seguro y protegido para tu negocio.</p>
            </div>
        </div>

        <!-- Derecho -->
        <div class="right">
            <div class="icon-box">📝</div>
            <h1>Crear Cuenta</h1>
            <p class="sub">Completa tus datos para registrarte en el sistema</p>

            @if ($errors->any())
                <div class="alert alert-err">
                    @foreach ($errors->all() as $error)<p>• {{ $error }}</p>@endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf
                <div class="grid2">

                    <div class="fg">
                        <label class="lbl">Nombres</label>
                        <div class="iw"><span class="ic">👤</span><input type="text" name="nombres" value="{{ old('nombres') }}" placeholder="Juan Carlos" required></div>
                    </div>

                    <div class="fg">
                        <label class="lbl">Apellidos</label>
                        <div class="iw"><span class="ic">👤</span><input type="text" name="apellidos" value="{{ old('apellidos') }}" placeholder="Rodríguez Pérez" required></div>
                    </div>

                    <div class="fg full">
                        <label class="lbl">Correo Electrónico</label>
                        <div class="iw"><span class="ic">✉️</span><input type="email" name="email" value="{{ old('email') }}" placeholder="correo@ejemplo.com" required></div>
                    </div>

                    <div class="fg">
                        <label class="lbl">Contraseña</label>
                        <div class="iw"><span class="ic">🔒</span><input type="password" name="password" id="pwd1" placeholder="Mínimo 8 caracteres" required><button type="button" class="eye" onclick="toggle('pwd1')">👁</button></div>
                    </div>

                    <div class="fg">
                        <label class="lbl">Confirmar Contraseña</label>
                        <div class="iw"><span class="ic">🔒</span><input type="password" name="password_confirmation" id="pwd2" placeholder="Repite tu contraseña" required><button type="button" class="eye" onclick="toggle('pwd2')">👁</button></div>
                    </div>

                    <div class="fg full">
                        <label class="lbl">Rol</label>
                        <div class="iw"><span class="ic">🏷️</span>
                            <select name="rol" required>
                                <option value="" disabled {{ old('rol') ? '' : 'selected' }}>Selecciona un rol</option>
                                <option value="ADMIN"  {{ old('rol')==='ADMIN'  ? 'selected':'' }}>Administrador</option>
                                <option value="CAJERO" {{ old('rol')==='CAJERO' ? 'selected':'' }}>Cajero</option>
                            </select>
                        </div>
                    </div>

                </div>

                <button type="submit" class="btn">📝 Crear cuenta →</button>
            </form>

            <div class="div"><hr><span>o</span><hr></div>

            <div class="links">
                <p>¿Ya tienes cuenta? <a href="{{ route('login') }}">Iniciar sesión</a></p>
                <a href="/" class="back">← Volver al inicio</a>
            </div>
        </div>

    </div>
</div>

<script>
    function toggle(id) {
        const i = document.getElementById(id);
        i.type = i.type === 'password' ? 'text' : 'password';
    }
</script>
</body>
</html>
