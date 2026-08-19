<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PanApp — Sistema de Gestión para Panaderías</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
    <style>
        *{box-sizing:border-box;margin:0;padding:0}
        body{font-family:'Inter',sans-serif;background:#fff;color:#1a1a1a;line-height:1.6}
        a{text-decoration:none}

        /* NAV */
        nav{position:sticky;top:0;z-index:100;background:rgba(255,255,255,.95);backdrop-filter:blur(8px);border-bottom:1px solid #f0e8df;padding:0 5%}
        .nav-inner{max-width:1200px;margin:0 auto;display:flex;align-items:center;justify-content:space-between;height:64px}
        .nav-logo{display:flex;align-items:center;gap:10px}
        .nav-logo-icon{width:38px;height:38px;background:linear-gradient(135deg,#fb923c,#f97316);border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:1.1rem}
        .nav-logo-text{font-size:1.2rem;font-weight:800;color:#1a1a1a}
        .nav-logo-text span{color:#f97316}
        .nav-links{display:flex;align-items:center;gap:32px}
        .nav-links a{font-size:.88rem;font-weight:500;color:#555;transition:color .15s}
        .nav-links a:hover{color:#f97316}
        .nav-cta{background:#f97316;color:#fff;padding:9px 20px;border-radius:8px;font-size:.85rem;font-weight:700;transition:background .15s}
        .nav-cta:hover{background:#ea580c;color:#fff}

        /* HERO */
        .hero{background:linear-gradient(135deg,#fff9f5 0%,#fff 60%);padding:96px 5% 80px}
        .hero-inner{max-width:1200px;margin:0 auto;display:grid;grid-template-columns:1fr 480px;gap:80px;align-items:center}
        .hero-tag{display:inline-flex;align-items:center;gap:8px;background:#fff0e6;color:#f97316;font-size:.72rem;font-weight:700;letter-spacing:.08em;text-transform:uppercase;padding:6px 14px;border-radius:20px;margin-bottom:20px}
        .hero-title{font-size:3rem;font-weight:800;color:#1a1a1a;line-height:1.15;margin-bottom:16px}
        .hero-title span{color:#f97316}
        .hero-desc{font-size:1rem;color:#666;max-width:480px;margin-bottom:32px;line-height:1.7}
        .hero-btns{display:flex;gap:12px;flex-wrap:wrap}
        .btn-primary{background:#f97316;color:#fff;padding:13px 28px;border-radius:10px;font-size:.9rem;font-weight:700;transition:background .15s;display:inline-flex;align-items:center;gap:8px}
        .btn-primary:hover{background:#ea580c;color:#fff}
        .btn-secondary{background:#fff;color:#374151;border:1.5px solid #e5e7eb;padding:13px 24px;border-radius:10px;font-size:.9rem;font-weight:600;transition:all .15s}
        .btn-secondary:hover{border-color:#f97316;color:#f97316}

        /* HERO VISUAL — Dashboard mockup */
        .hero-visual{background:#fff;border-radius:20px;box-shadow:0 20px 60px rgba(0,0,0,.1),0 0 0 1px #f0e8df;overflow:hidden}
        .mock-topbar{background:#fff;border-bottom:1px solid #f0e8df;padding:12px 20px;display:flex;align-items:center;justify-content:space-between}
        .mock-dots{display:flex;gap:6px}
        .mock-dot{width:10px;height:10px;border-radius:50%;background:#f0e8df}
        .mock-dot:first-child{background:#fc5c65}
        .mock-dot:nth-child(2){background:#fed330}
        .mock-dot:last-child{background:#26de81}
        .mock-title{font-size:.75rem;font-weight:700;color:#9ca3af}
        .mock-body{padding:16px 20px}
        .mock-metrics{display:grid;grid-template-columns:repeat(3,1fr);gap:10px;margin-bottom:14px}
        .mock-metric{background:#f9f5f0;border-radius:10px;padding:12px;text-align:center}
        .mock-metric-val{font-size:1.1rem;font-weight:800;color:#f97316}
        .mock-metric-label{font-size:.62rem;color:#9ca3af;margin-top:2px;font-weight:500}
        .mock-table-header{display:grid;grid-template-columns:1fr 1fr 80px;gap:8px;padding:6px 0;border-bottom:1px solid #f0e8df;margin-bottom:6px}
        .mock-th{font-size:.6rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#b5a99a}
        .mock-row{display:grid;grid-template-columns:1fr 1fr 80px;gap:8px;padding:7px 0;border-bottom:1px solid #fafafa;align-items:center}
        .mock-badge{display:inline-block;background:#f0fdf4;color:#16a34a;font-size:.6rem;font-weight:700;padding:2px 7px;border-radius:10px}
        .mock-text{font-size:.7rem;color:#374151;font-weight:500}
        .mock-price{font-size:.7rem;font-weight:700;color:#2d1f14}

        /* STATS */
        .stats{background:#f97316;padding:48px 5%}
        .stats-inner{max-width:1200px;margin:0 auto;display:grid;grid-template-columns:repeat(4,1fr);gap:32px;text-align:center}
        .stat-val{font-size:2.2rem;font-weight:800;color:#fff}
        .stat-label{font-size:.82rem;color:rgba(255,255,255,.8);margin-top:4px}

        /* FEATURES */
        .features{padding:96px 5%;background:#fff}
        .section-tag{font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.1em;color:#f97316;margin-bottom:10px}
        .section-title{font-size:2.2rem;font-weight:800;color:#1a1a1a;margin-bottom:8px}
        .section-desc{color:#666;font-size:.95rem;max-width:520px;margin:0 auto 56px}
        .features-grid{max-width:1200px;margin:0 auto}
        .features-header{text-align:center;margin-bottom:56px}
        .feat-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:24px}
        .feat-card{background:#fff;border:1px solid #f0e8df;border-radius:16px;padding:28px;transition:box-shadow .2s,transform .2s}
        .feat-card:hover{box-shadow:0 12px 40px rgba(249,115,22,.1);transform:translateY(-2px)}
        .feat-icon{width:52px;height:52px;background:#fff0e6;border-radius:14px;display:flex;align-items:center;justify-content:center;font-size:1.4rem;margin-bottom:18px}
        .feat-title{font-size:1rem;font-weight:700;color:#1a1a1a;margin-bottom:8px}
        .feat-desc{font-size:.85rem;color:#666;line-height:1.6}
        .feat-list{margin-top:14px;list-style:none}
        .feat-list li{font-size:.8rem;color:#888;padding:3px 0;display:flex;align-items:center;gap:6px}
        .feat-list li::before{content:'✓';color:#f97316;font-weight:700;font-size:.75rem}

        /* WHY */
        .why{padding:96px 5%;background:#fdf9f6}
        .why-inner{max-width:1200px;margin:0 auto;display:grid;grid-template-columns:1fr 1fr;gap:80px;align-items:center}
        .why-list{display:flex;flex-direction:column;gap:20px}
        .why-item{display:flex;gap:16px;align-items:flex-start;background:#fff;border-radius:14px;padding:20px;border:1px solid #f0e8df}
        .why-item-icon{width:44px;height:44px;border-radius:12px;background:#fff0e6;display:flex;align-items:center;justify-content:center;font-size:1.2rem;flex-shrink:0}
        .why-item-title{font-size:.9rem;font-weight:700;color:#1a1a1a;margin-bottom:4px}
        .why-item-desc{font-size:.82rem;color:#888}

        /* TESTIMONIOS */
        .testimonios{padding:96px 5%;background:#fff}
        .test-grid{max-width:1200px;margin:0 auto;display:grid;grid-template-columns:repeat(3,1fr);gap:24px}
        .test-card{background:#fdf9f6;border-radius:16px;padding:28px;border:1px solid #f0e8df}
        .test-stars{color:#f97316;font-size:.9rem;margin-bottom:14px}
        .test-text{font-size:.88rem;color:#555;line-height:1.7;font-style:italic;margin-bottom:18px}
        .test-author{display:flex;align-items:center;gap:12px}
        .test-avatar{width:40px;height:40px;border-radius:10px;background:#f97316;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:.85rem}
        .test-name{font-size:.85rem;font-weight:700;color:#1a1a1a}
        .test-place{font-size:.75rem;color:#999}

        /* CTA */
        .cta{background:linear-gradient(135deg,#f97316,#fb923c);padding:80px 5%;text-align:center}
        .cta h2{font-size:2.2rem;font-weight:800;color:#fff;margin-bottom:12px}
        .cta p{color:rgba(255,255,255,.85);font-size:.95rem;margin-bottom:32px;max-width:480px;margin-left:auto;margin-right:auto}
        .cta-btns{display:flex;gap:12px;justify-content:center;flex-wrap:wrap}
        .btn-white{background:#fff;color:#f97316;padding:13px 28px;border-radius:10px;font-size:.9rem;font-weight:700;transition:all .15s}
        .btn-white:hover{background:#fff0e6}
        .btn-outline-white{background:transparent;color:#fff;border:2px solid rgba(255,255,255,.5);padding:13px 24px;border-radius:10px;font-size:.9rem;font-weight:600;transition:all .15s}
        .btn-outline-white:hover{background:rgba(255,255,255,.1)}

        /* FOOTER */
        footer{background:#111;padding:56px 5% 24px}
        .footer-inner{max-width:1200px;margin:0 auto}
        .footer-top{display:grid;grid-template-columns:2fr 1fr 1fr 1fr;gap:48px;margin-bottom:48px}
        .footer-brand-desc{font-size:.83rem;color:#888;margin-top:10px;line-height:1.7;max-width:260px}
        .footer-col-title{font-size:.75rem;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:#666;margin-bottom:16px}
        .footer-col a{display:block;font-size:.83rem;color:#888;margin-bottom:8px;transition:color .15s}
        .footer-col a:hover{color:#f97316}
        .footer-bottom{border-top:1px solid #222;padding-top:24px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px}
        .footer-copy{font-size:.78rem;color:#555}

        @media(max-width:1024px){
            .hero-inner{grid-template-columns:1fr;gap:48px}
            .hero-visual{display:none}
            .why-inner{grid-template-columns:1fr}
            .feat-grid{grid-template-columns:repeat(2,1fr)}
            .stats-inner{grid-template-columns:repeat(2,1fr)}
            .footer-top{grid-template-columns:1fr 1fr}
        }
        @media(max-width:640px){
            .hero-title{font-size:2rem}
            .feat-grid{grid-template-columns:1fr}
            .test-grid{grid-template-columns:1fr}
            .stats-inner{grid-template-columns:repeat(2,1fr)}
            nav .nav-links{display:none}
        }
    </style>
</head>
<body>

<!-- NAV -->
<nav>
    <div class="nav-inner">
        <a href="/" class="nav-logo">
            <div class="nav-logo-icon">🍞</div>
            <span class="nav-logo-text">Pan<span>App</span></span>
        </a>
        <div class="nav-links">
            <a href="#inicio">Inicio</a>
            <a href="#modulos">Módulos</a>
            <a href="#por-que">¿Por qué?</a>
            <a href="#contacto">Contacto</a>
        </div>
        <a href="{{ route('login') }}" class="nav-cta">Iniciar sesión</a>
    </div>
</nav>

<!-- HERO -->
<section id="inicio" class="hero">
    <div class="hero-inner">
        <div>
            <div class="hero-tag">🥐 Sistema de gestión para panaderías</div>
            <h1 class="hero-title">
                Tu panadería,<br>
                bajo <span>control total</span>
            </h1>
            <p class="hero-desc">
                Registra ventas, controla tu inventario y genera reportes sin complicaciones.
                Todo en un solo lugar, diseñado para panaderías colombianas.
            </p>
            <div class="hero-btns">
                <a href="{{ route('login') }}" class="btn-primary">🔐 Ingresar ahora</a>
                <a href="#modulos" class="btn-secondary">Ver módulos →</a>
            </div>
        </div>

        <!-- Dashboard mockup -->
        <div class="hero-visual">
            <div class="mock-topbar">
                <div class="mock-dots">
                    <div class="mock-dot"></div>
                    <div class="mock-dot"></div>
                    <div class="mock-dot"></div>
                </div>
                <span class="mock-title">Panel PanApp</span>
                <span style="font-size:.65rem;color:#9ca3af;">13/08/2026</span>
            </div>
            <div class="mock-body">
                <div class="mock-metrics">
                    <div class="mock-metric">
                        <div class="mock-metric-val">$128K</div>
                        <div class="mock-metric-label">Ingresos hoy</div>
                    </div>
                    <div class="mock-metric">
                        <div class="mock-metric-val">24</div>
                        <div class="mock-metric-label">Ventas</div>
                    </div>
                    <div class="mock-metric">
                        <div class="mock-metric-val" style="color:#16a34a;">OK</div>
                        <div class="mock-metric-label">Inventario</div>
                    </div>
                </div>
                <div class="mock-table-header">
                    <span class="mock-th">Producto</span>
                    <span class="mock-th">Estado</span>
                    <span class="mock-th">Total</span>
                </div>
                <div class="mock-row">
                    <span class="mock-text">Pan de bono</span>
                    <span class="mock-badge">Completada</span>
                    <span class="mock-price">$8.000</span>
                </div>
                <div class="mock-row">
                    <span class="mock-text">Almojábana</span>
                    <span class="mock-badge">Completada</span>
                    <span class="mock-price">$5.500</span>
                </div>
                <div class="mock-row">
                    <span class="mock-text">Torta moca</span>
                    <span class="mock-badge">Completada</span>
                    <span class="mock-price">$45.000</span>
                </div>
                <div style="margin-top:14px;background:#fff0e6;border-radius:10px;padding:10px 12px;display:flex;align-items:center;justify-content:space-between;">
                    <span style="font-size:.72rem;font-weight:600;color:#c2440a;">Top producto del día</span>
                    <span style="font-size:.72rem;font-weight:800;color:#f97316;">🥐 Croissant</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- STATS -->
<section class="stats">
    <div class="stats-inner">
        <div><div class="stat-val">+500</div><div class="stat-label">Panaderías activas</div></div>
        <div><div class="stat-val">+12K</div><div class="stat-label">Ventas registradas</div></div>
        <div><div class="stat-val">24/7</div><div class="stat-label">Disponibilidad</div></div>
        <div><div class="stat-val">100%</div><div class="stat-label">En la nube</div></div>
    </div>
</section>

<!-- MÓDULOS -->
<section id="modulos" class="features">
    <div class="features-grid">
        <div class="features-header">
            <div class="section-tag">Funcionalidades</div>
            <h2 class="section-title">Todo lo que necesita tu panadería</h2>
            <p class="section-desc">Módulos diseñados específicamente para el flujo de trabajo de una panadería colombiana.</p>
        </div>
        <div class="feat-grid">
            <div class="feat-card">
                <div class="feat-icon">🛒</div>
                <div class="feat-title">Registro de Ventas</div>
                <div class="feat-desc">Registra cada venta rápidamente con método de pago, productos y totales automáticos.</div>
                <ul class="feat-list">
                    <li>Ventas por producto</li>
                    <li>Filtros por período</li>
                    <li>Historial completo</li>
                </ul>
            </div>
            <div class="feat-card">
                <div class="feat-icon">📦</div>
                <div class="feat-title">Control de Inventario</div>
                <div class="feat-desc">Controla materias primas. Recibe alertas de stock bajo y registra entradas y salidas.</div>
                <ul class="feat-list">
                    <li>Stock en tiempo real</li>
                    <li>Alertas automáticas</li>
                    <li>Historial de movimientos</li>
                </ul>
            </div>
            <div class="feat-card">
                <div class="feat-icon">🍞</div>
                <div class="feat-title">Catálogo de Productos</div>
                <div class="feat-desc">Administra tu menú con fotos, precios y categorías. Actualiza en segundos.</div>
                <ul class="feat-list">
                    <li>Fotos de productos</li>
                    <li>Categorías personalizadas</li>
                    <li>Precios actualizables</li>
                </ul>
            </div>
            <div class="feat-card">
                <div class="feat-icon">🚚</div>
                <div class="feat-title">Gestión de Proveedores</div>
                <div class="feat-desc">Lleva el registro completo de tus proveedores con contacto y estado.</div>
                <ul class="feat-list">
                    <li>Datos de contacto</li>
                    <li>Estado activo/inactivo</li>
                    <li>Vinculación a insumos</li>
                </ul>
            </div>
            <div class="feat-card">
                <div class="feat-icon">📊</div>
                <div class="feat-title">Reportes y Análisis</div>
                <div class="feat-desc">Genera reportes de ventas, ganancias y productos más vendidos para tomar mejores decisiones.</div>
                <ul class="feat-list">
                    <li>Reportes por período</li>
                    <li>Productos más vendidos</li>
                    <li>Resumen de ingresos</li>
                </ul>
            </div>
            <div class="feat-card">
                <div class="feat-icon">👥</div>
                <div class="feat-title">Gestión de Usuarios</div>
                <div class="feat-desc">Administra tu equipo con roles de Admin y Cajero. Control total de accesos.</div>
                <ul class="feat-list">
                    <li>Roles diferenciados</li>
                    <li>Activar / desactivar</li>
                    <li>Registro de actividad</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- ¿POR QUÉ? -->
<section id="por-que" class="why">
    <div class="why-inner">
        <div>
            <div class="section-tag">¿Por qué PanApp?</div>
            <h2 class="section-title" style="text-align:left;">Pensado para panaderos,<br>no para contadores</h2>
            <p style="color:#666;font-size:.95rem;line-height:1.7;margin-top:12px;max-width:420px;">
                Interfaz simple, sin tecnicismos, para que puedas enfocarte en lo que mejor haces: hornear.
                Sin instalaciones, sin complicaciones.
            </p>
            <a href="{{ route('login') }}" class="btn-primary" style="margin-top:28px;display:inline-flex;">Comenzar ahora →</a>
        </div>
        <div class="why-list">
            <div class="why-item">
                <div class="why-item-icon">⚡</div>
                <div>
                    <div class="why-item-title">Fácil y rápido</div>
                    <div class="why-item-desc">Aprende a usarlo en minutos. Diseñado para personas sin experiencia técnica.</div>
                </div>
            </div>
            <div class="why-item">
                <div class="why-item-icon">☁️</div>
                <div>
                    <div class="why-item-title">Siempre en la nube</div>
                    <div class="why-item-desc">Accede desde tu celular, tablet o computador. Datos siempre seguros.</div>
                </div>
            </div>
            <div class="why-item">
                <div class="why-item-icon">🇨🇴</div>
                <div>
                    <div class="why-item-title">Hecho para Colombia</div>
                    <div class="why-item-desc">Moneda en pesos, adaptado al flujo de panaderías colombianas.</div>
                </div>
            </div>
            <div class="why-item">
                <div class="why-item-icon">💬</div>
                <div>
                    <div class="why-item-title">Soporte real</div>
                    <div class="why-item-desc">¿Tienes dudas? Nuestro equipo te responde rápido por WhatsApp.</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- TESTIMONIOS -->
<section class="testimonios">
    <div style="max-width:1200px;margin:0 auto;">
        <div style="text-align:center;margin-bottom:48px;">
            <div class="section-tag">Testimonios</div>
            <h2 class="section-title">Lo que dicen nuestros panaderos</h2>
        </div>
        <div class="test-grid">
            <div class="test-card">
                <div class="test-stars">★★★★★</div>
                <p class="test-text">"Antes perdía horas cuadrando el inventario. Ahora con PanApp lo hago en 10 minutos. Increíble herramienta."</p>
                <div class="test-author">
                    <div class="test-avatar">CR</div>
                    <div>
                        <div class="test-name">Carmen Rodríguez</div>
                        <div class="test-place">Panadería La Espiga, Bogotá</div>
                    </div>
                </div>
            </div>
            <div class="test-card">
                <div class="test-stars">★★★★★</div>
                <p class="test-text">"Las ventas de mi panadería subieron un 30% desde que empecé a usar los reportes de PanApp para tomar decisiones."</p>
                <div class="test-author">
                    <div class="test-avatar">AM</div>
                    <div>
                        <div class="test-name">Andrés Morales</div>
                        <div class="test-place">Pan Dorado, Medellín</div>
                    </div>
                </div>
            </div>
            <div class="test-card">
                <div class="test-stars">★★★★★</div>
                <p class="test-text">"Lo mejor es que lo uso desde el celular. Cuando estoy en el horno veo mis ventas en tiempo real sin problema."</p>
                <div class="test-author">
                    <div class="test-avatar">LP</div>
                    <div>
                        <div class="test-name">Luz Marina Pérez</div>
                        <div class="test-place">Hornos del Valle, Cali</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="cta">
    <h2>¿Listo para tomar el control<br>de tu panadería?</h2>
    <p>Únete a cientos de panaderías colombianas que ya confían en PanApp.</p>
    <div class="cta-btns">
        <a href="{{ route('login') }}" class="btn-white">🔐 Comenzar ahora</a>
        <a href="#modulos" class="btn-outline-white">Ver módulos</a>
    </div>
</section>

<!-- FOOTER -->
<footer id="contacto">
    <div class="footer-inner">
        <div class="footer-top">
            <div>
                <div style="display:flex;align-items:center;gap:10px;">
                    <div style="width:34px;height:34px;background:linear-gradient(135deg,#fb923c,#f97316);border-radius:9px;display:flex;align-items:center;justify-content:center;font-size:.9rem;">🍞</div>
                    <span style="font-size:1.1rem;font-weight:800;color:#fff;">Pan<span style="color:#f97316;">App</span></span>
                </div>
                <p class="footer-brand-desc">La herramienta más completa para gestionar tu panadería. Ventas, inventario y reportes en un solo lugar.</p>
            </div>
            <div class="footer-col">
                <div class="footer-col-title">Sistema</div>
                <a href="{{ route('login') }}">Iniciar sesión</a>
                <a href="#modulos">Módulos</a>
                <a href="#por-que">¿Por qué PanApp?</a>
            </div>
            <div class="footer-col">
                <div class="footer-col-title">Soporte</div>
                <a href="#">Centro de ayuda</a>
                <a href="#">Manual de usuario</a>
                <a href="#">Política de privacidad</a>
            </div>
            <div class="footer-col">
                <div class="footer-col-title">Contacto</div>
                <a href="mailto:soporte@panapp.co">📧 soporte@panapp.co</a>
                <a href="#">💬 WhatsApp</a>
                <a href="#">📍 Colombia</a>
            </div>
        </div>
        <div class="footer-bottom">
            <span class="footer-copy">© {{ date('Y') }} PanApp · Hecho con ❤️ para panaderías colombianas</span>
            <span class="footer-copy">Todos los derechos reservados</span>
        </div>
    </div>
</footer>

</body>
</html>
