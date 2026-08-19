<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Iniciar Sesión - PanApp</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            min-height: 100vh;
            background-color: #fdecd8;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            font-family: 'Inter', ui-sans-serif, system-ui, sans-serif;
            padding: 2rem 1rem;
        }

        /* Logo */
        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 24px;
            text-decoration: none;
        }
        .logo-icon {
            width: 44px; height: 44px;
            background: linear-gradient(135deg, #fb923c, #f97316);
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.3rem;
            box-shadow: 0 4px 12px rgba(249,115,22,0.3);
        }
        .logo-text { font-size: 1.5rem; font-weight: 800; color: #111; }
        .logo-text span { color: #f97316; }

        /* Card */
        .card {
            width: 100%;
            max-width: 760px;
            display: flex;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0,0,0,0.12);
        }

        /* Panel izquierdo */
        .left-panel {
            width: 42%;
            background: linear-gradient(160deg, #fb923c 0%, #f97316 100%);
            padding: 40px 32px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            color: white;
        }
        .left-panel h2 {
            font-size: 1.75rem;
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: 14px;
        }
        .left-panel p {
            font-size: 0.85rem;
            line-height: 1.6;
            color: rgba(255,255,255,0.88);
        }
        .left-bottom {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-top: 40px;
        }
        .lock-badge {
            width: 40px; height: 40px;
            background: rgba(255,255,255,0.25);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.1rem;
            flex-shrink: 0;
        }
        .left-bottom p {
            font-size: 0.75rem;
            color: rgba(255,255,255,0.82);
        }

        /* Panel derecho */
        .right-panel {
            flex: 1;
            background: white;
            padding: 40px 36px;
        }
        .key-icon {
            width: 52px; height: 52px;
            background: #fff7ed;
            border-radius: 16px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 20px;
        }
        .right-panel h1 {
            font-size: 1.6rem;
            font-weight: 800;
            color: #111;
            margin-bottom: 4px;
        }
        .subtitle {
            font-size: 0.82rem;
            color: #9ca3af;
            margin-bottom: 28px;
        }

        /* Errores */
        .alert-error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            border-radius: 12px;
            padding: 12px 16px;
            margin-bottom: 18px;
            font-size: 0.82rem;
            color: #dc2626;
        }
        .alert-success {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            border-radius: 12px;
            padding: 12px 16px;
            margin-bottom: 18px;
            font-size: 0.82rem;
            color: #16a34a;
        }

        /* Labels */
        .field-label {
            display: block;
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: #6b7280;
            margin-bottom: 8px;
        }

        /* Input boxes */
        .input-wrap {
            display: flex;
            align-items: center;
            gap: 10px;
            background: #f3f4f6;
            border-radius: 14px;
            padding: 12px 16px;
            margin-bottom: 18px;
        }
        .input-wrap .icon { font-size: 1rem; flex-shrink: 0; }
        .input-wrap input {
            flex: 1;
            border: none;
            background: transparent;
            outline: none;
            font-size: 0.875rem;
            color: #374151;
        }
        .input-wrap input::placeholder { color: #9ca3af; }
        .eye-btn {
            background: none;
            border: none;
            cursor: pointer;
            font-size: 1rem;
            color: #9ca3af;
            padding: 0;
            line-height: 1;
        }

        /* Row recordarme */
        .remember-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 22px;
        }
        .remember-row label {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: #6b7280;
        }
        .remember-row input[type=checkbox] { accent-color: #f97316; width: 15px; height: 15px; }
        .forgot-link {
            font-size: 0.78rem;
            font-weight: 600;
            color: #f97316;
            text-decoration: none;
        }
        .forgot-link:hover { text-decoration: underline; }

        /* Botón */
        .btn-submit {
            width: 100%;
            background: #f97316;
            color: white;
            border: none;
            border-radius: 16px;
            padding: 14px;
            font-size: 0.9rem;
            font-weight: 700;
            cursor: pointer;
            transition: background 0.2s;
        }
        .btn-submit:hover { background: #ea580c; }

        /* Divisor */
        .divider {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 20px 0;
        }
        .divider hr { flex: 1; border: none; border-top: 1px solid #e5e7eb; }
        .divider span { font-size: 0.75rem; color: #9ca3af; }

        /* Links inferiores */
        .bottom-links { text-align: center; }
        .bottom-links p { font-size: 0.85rem; color: #6b7280; margin-bottom: 6px; }
        .bottom-links p a { color: #f97316; font-weight: 700; text-decoration: none; }
        .bottom-links p a:hover { text-decoration: underline; }
        .back-link { font-size: 0.82rem; color: #9ca3af; text-decoration: none; }
        .back-link:hover { color: #6b7280; }

        @media (max-width: 600px) {
            .left-panel { display: none; }
            .right-panel { padding: 32px 24px; }
        }
    </style>
</head>
<body>

    <!-- Logo -->
    <a href="/" class="logo">
        <div class="logo-icon">🍞</div>
        <span class="logo-text">Pan<span>App</span></span>
    </a>

    <!-- Card -->
    <div class="card">

        <!-- Panel izquierdo -->
        <div class="left-panel">
            <div>
                <h2>¡Bienvenido<br>de nuevo!</h2>
                <p>Accede a tu panadería para gestionar ventas, controlar el inventario y revisar reportes en tiempo real.</p>
            </div>
            <div class="left-bottom">
                <div class="lock-badge">🔒</div>
                <p>Acceso seguro y protegido para tu negocio.</p>
            </div>
        </div>

        <!-- Panel derecho -->
        <div class="right-panel">

            <div class="key-icon">🔑</div>
            <h1>Iniciar Sesión</h1>
            <p class="subtitle">Ingresa tus datos para acceder al sistema</p>

            @if ($errors->any())
                <div class="alert-error">
                    @foreach ($errors->all() as $error)
                        <p>• {{ $error }}</p>
                    @endforeach
                </div>
            @endif

            @if (session('status'))
                <div class="alert-success">{{ session('status') }}</div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email -->
                <label class="field-label">Correo Electrónico</label>
                <div class="input-wrap">
                    <span class="icon">✉️</span>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="correo@ejemplo.com" required autofocus>
                </div>

                <!-- Contraseña -->
                <label class="field-label">Contraseña</label>
                <div class="input-wrap">
                    <span class="icon">🔒</span>
                    <input type="password" name="password" id="password" placeholder="••••••••" required>
                    <button type="button" class="eye-btn" onclick="togglePassword()">👁</button>
                </div>

                <!-- Recordarme -->
                <div class="remember-row">
                    <label>
                        <input type="checkbox" name="remember">
                        Recordarme
                    </label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="forgot-link">¿Olvidaste tu contraseña?</a>
                    @endif
                </div>

                <button type="submit" class="btn-submit">Ingresar →</button>
            </form>

            <div class="divider">
                <hr><span>o</span><hr>
            </div>

            <div class="bottom-links">
                @if (Route::has('register'))
                    <p>¿No tienes cuenta? <a href="{{ route('register') }}">Regístrate aquí</a></p>
                @endif
                <a href="/" class="back-link">← Volver al inicio</a>
            </div>

        </div>
    </div>

    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            input.type = input.type === 'password' ? 'text' : 'password';
        }
    </script>
</body>
</html>
