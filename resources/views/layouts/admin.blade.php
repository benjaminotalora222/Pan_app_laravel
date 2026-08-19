<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'PanApp') - Admin</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Inter', ui-sans-serif, system-ui, sans-serif;
            background: #f9f5f0;
            display: flex;
            min-height: 100vh;
        }

        /* ── SIDEBAR ── */
        .sidebar {
            width: 240px;
            min-width: 240px;
            background: #fff;
            display: flex;
            flex-direction: column;
            border-right: 1px solid #f0e8df;
            height: 100vh;
            position: sticky;
            top: 0;
            overflow-y: auto;
        }

        /* Logo */
        .sidebar-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 22px 20px 18px;
            text-decoration: none;
        }
        .sidebar-logo-icon {
            width: 40px; height: 40px;
            background: linear-gradient(135deg, #fb923c, #f97316);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.2rem;
            flex-shrink: 0;
        }
        .sidebar-logo-text {
            font-size: 1.2rem;
            font-weight: 800;
            color: #111;
        }
        .sidebar-logo-text span { color: #f97316; }

        /* Nav groups */
        .nav-section { padding: 0 12px; margin-bottom: 6px; }
        .nav-section-title {
            font-size: 0.62rem;
            font-weight: 700;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: #b5a99a;
            padding: 14px 8px 6px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .nav-section-title::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #f0e8df;
        }

        /* Nav items */
        .nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 12px;
            border-radius: 10px;
            text-decoration: none;
            color: #6b5c4e;
            font-size: 0.88rem;
            font-weight: 500;
            margin-bottom: 2px;
            transition: background 0.15s, color 0.15s;
            position: relative;
        }
        .nav-item:hover {
            background: #fff5ee;
            color: #c2440a;
        }
        .nav-item.active {
            background: #fff0e6;
            color: #c2440a;
            font-weight: 700;
        }
        .nav-item.active::before {
            content: '';
            position: absolute;
            left: -12px;
            top: 50%;
            transform: translateY(-50%);
            width: 4px;
            height: 28px;
            background: #f97316;
            border-radius: 0 4px 4px 0;
        }

        /* Nav icons */
        .nav-icon {
            width: 34px; height: 34px;
            background: #f5ede6;
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1rem;
            flex-shrink: 0;
            transition: background 0.15s;
        }
        .nav-item.active .nav-icon,
        .nav-item:hover .nav-icon {
            background: #ffe0cc;
        }

        /* Spacer */
        .sidebar-spacer { flex: 1; }

        /* User footer */
        .sidebar-footer {
            padding: 14px 16px;
            border-top: 1px solid #f0e8df;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .user-avatar {
            width: 38px; height: 38px;
            background: linear-gradient(135deg, #fb923c, #f97316);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 0.85rem;
            font-weight: 800;
            color: #fff;
            flex-shrink: 0;
        }
        .user-info { flex: 1; min-width: 0; }
        .user-name {
            font-size: 0.82rem;
            font-weight: 700;
            color: #2d1f14;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .user-role {
            font-size: 0.65rem;
            font-weight: 700;
            color: #22c55e;
            letter-spacing: 0.05em;
            display: flex;
            align-items: center;
            gap: 4px;
        }
        .user-role::before {
            content: '●';
            font-size: 0.6rem;
        }
        .logout-btn {
            background: none;
            border: none;
            cursor: pointer;
            color: #b5a99a;
            font-size: 1.1rem;
            padding: 4px;
            border-radius: 6px;
            transition: color 0.15s, background 0.15s;
            flex-shrink: 0;
        }
        .logout-btn:hover { color: #f97316; background: #fff0e6; }

        /* ── MAIN ── */
        .main-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
            overflow-y: auto;
        }

        /* Topbar */
        .topbar {
            background: #fff;
            border-bottom: 1px solid #f0e8df;
            padding: 14px 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .topbar-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: #2d1f14;
        }
        .topbar-right {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .topbar-badge {
            background: #fff0e6;
            color: #f97316;
            font-size: 0.72rem;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 20px;
        }

        /* Page content */
        .page-body {
            padding: 28px;
            flex: 1;
        }

        @media (max-width: 768px) {
            .sidebar { display: none; }
        }
    </style>
</head>
<body>

    <!-- ── SIDEBAR ── -->
    <aside class="sidebar">

        <!-- Logo -->
        <a href="/admin/inicio" class="sidebar-logo">
            <div class="sidebar-logo-icon">🍞</div>
            <span class="sidebar-logo-text">Pan<span>App</span></span>
        </a>

        <!-- GENERAL -->
        <div class="nav-section">
            <div class="nav-section-title">General</div>
            <a href="/admin/inicio" class="nav-item {{ request()->is('admin/inicio') ? 'active' : '' }}">
                <div class="nav-icon">🏠</div>
                Inicio
            </a>
        </div>

        <!-- OPERACIONES -->
        <div class="nav-section">
            <div class="nav-section-title">Operaciones</div>
            <a href="/admin/ventas" class="nav-item {{ request()->is('admin/ventas*') ? 'active' : '' }}">
                <div class="nav-icon">🧾</div>
                Ventas
            </a>
            <a href="/admin/inventario" class="nav-item {{ request()->is('admin/inventario*') ? 'active' : '' }}">
                <div class="nav-icon">📦</div>
                Inventario
            </a>
            <a href="/admin/productos" class="nav-item {{ request()->is('admin/productos*') ? 'active' : '' }}">
                <div class="nav-icon">🍞</div>
                Productos
            </a>
            <a href="/admin/proveedores" class="nav-item {{ request()->is('admin/proveedores*') ? 'active' : '' }}">
                <div class="nav-icon">🚚</div>
                Proveedores
            </a>
            <a href="/admin/insumos" class="nav-item {{ request()->is('admin/insumos*') ? 'active' : '' }}">
                <div class="nav-icon">🌾</div>
                Insumos
            </a>
        </div>

        <!-- ADMINISTRACIÓN -->
        <div class="nav-section">
            <div class="nav-section-title">Administración</div>
            <a href="/admin/reportes" class="nav-item {{ request()->is('admin/reportes*') ? 'active' : '' }}">
                <div class="nav-icon">📊</div>
                Reportes
            </a>
            <a href="/admin/usuarios" class="nav-item {{ request()->is('admin/usuarios*') ? 'active' : '' }}">
                <div class="nav-icon">👥</div>
                Usuarios
            </a>
        </div>

        <div class="sidebar-spacer"></div>

        <!-- Footer usuario -->
        <div class="sidebar-footer">
            <div class="user-avatar">
                {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 2)) }}
            </div>
            <div class="user-info">
                <div class="user-name">{{ auth()->user()->name ?? 'Usuario' }}</div>
                <div class="user-role">ADMIN</div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="logout-btn" title="Cerrar sesión">⇥</button>
            </form>
        </div>

    </aside>

    <!-- ── CONTENIDO ── -->
    <div class="main-content">

        <!-- Topbar -->
        <div class="topbar">
            <span class="topbar-title">@yield('page-title', 'Dashboard')</span>
            <div class="topbar-right">
                <span class="topbar-badge">🛡 Admin</span>
            </div>
        </div>

        <!-- Cuerpo de la página -->
        <div class="page-body">
            @yield('content')
        </div>

    </div>

</body>
</html>
