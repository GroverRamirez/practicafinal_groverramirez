<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }} - Sistema de Gestión</title>

    {{-- Bootstrap 5 CSS --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    {{-- Bootstrap Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <style>
        :root {
            --primary-color: #0d6efd;
            --dark-sidebar: #1e293b;
            --light-bg: #f8fafc;
            --border-light: #e2e8f0;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Roboto', sans-serif;
            background: var(--light-bg);
            color: #1e293b;
        }

        /* ===== NAVBAR ===== */
        .navbar {
            background: #fff;
            border-bottom: 1px solid var(--border-light);
            box-shadow: 0 1px 3px rgba(0,0,0,.05);
        }

        .navbar-brand {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--dark-sidebar) !important;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .navbar-brand i {
            font-size: 1.5rem;
            color: var(--primary-color);
        }

        /* ===== HERO SECTION ===== */
        .hero-section {
            background: linear-gradient(135deg, var(--dark-sidebar) 0%, #334155 100%);
            color: white;
            padding: 5rem 0;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 500px;
            height: 500px;
            background: rgba(13, 110, 253, 0.1);
            border-radius: 50%;
        }

        .hero-content {
            position: relative;
            z-index: 1;
            max-width: 700px;
            margin: 0 auto;
        }

        .hero-content h1 {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 1rem;
            line-height: 1.2;
        }

        .hero-content p {
            font-size: 1.25rem;
            opacity: 0.95;
            margin-bottom: 2rem;
        }

        .hero-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn-large {
            padding: 0.75rem 2rem;
            font-size: 1rem;
            font-weight: 600;
            border-radius: 0.5rem;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-primary-light {
            background: white;
            color: var(--dark-sidebar);
            border: 2px solid white;
        }

        .btn-primary-light:hover {
            background: transparent;
            color: white;
            text-decoration: none;
        }

        .btn-secondary-light {
            background: transparent;
            color: white;
            border: 2px solid white;
        }

        .btn-secondary-light:hover {
            background: white;
            color: var(--dark-sidebar);
            text-decoration: none;
        }

        /* ===== FEATURES SECTION ===== */
        .features-section {
            padding: 4rem 0;
            background: white;
        }

        .section-title {
            text-align: center;
            margin-bottom: 3rem;
        }

        .section-title h2 {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            color: var(--dark-sidebar);
        }

        .section-title p {
            font-size: 1.1rem;
            color: #64748b;
        }

        .feature-card {
            padding: 2rem;
            border-radius: 0.75rem;
            background: var(--light-bg);
            border: 1px solid var(--border-light);
            transition: all 0.3s ease;
            text-align: center;
            height: 100%;
        }

        .feature-card:hover {
            transform: translateY(-4px);
            border-color: var(--primary-color);
            box-shadow: 0 4px 12px rgba(13, 110, 253, 0.15);
        }

        .feature-icon {
            width: 60px;
            height: 60px;
            background: var(--primary-color);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin: 0 auto 1.5rem;
        }

        .feature-card h3 {
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 0.75rem;
            color: var(--dark-sidebar);
        }

        .feature-card p {
            color: #64748b;
            line-height: 1.6;
        }

        /* ===== STATS SECTION ===== */
        .stats-section {
            padding: 4rem 0;
            background: var(--dark-sidebar);
            color: white;
        }

        .stat-box {
            text-align: center;
            padding: 2rem;
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            color: #60a5fa;
            margin-bottom: 0.5rem;
        }

        .stat-label {
            font-size: 1rem;
            opacity: 0.9;
        }

        /* ===== CTA SECTION ===== */
        .cta-section {
            padding: 4rem 0;
            background: white;
        }

        .cta-content {
            background: linear-gradient(135deg, var(--primary-color) 0%, #0b5ed7 100%);
            color: white;
            padding: 3rem;
            border-radius: 1rem;
            text-align: center;
        }

        .cta-content h2 {
            font-size: 2rem;
            margin-bottom: 1rem;
        }

        .cta-content p {
            font-size: 1.1rem;
            margin-bottom: 2rem;
            opacity: 0.95;
        }

        /* ===== FOOTER ===== */
        footer {
            background: var(--dark-sidebar);
            color: white;
            padding: 2rem 0;
            text-align: center;
            border-top: 1px solid rgba(255,255,255,.1);
        }

        footer p {
            margin: 0;
            opacity: 0.8;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .hero-content h1 {
                font-size: 2rem;
            }

            .hero-content p {
                font-size: 1rem;
            }

            .hero-buttons {
                flex-direction: column;
            }

            .btn-large {
                width: 100%;
                justify-content: center;
            }

            .section-title h2 {
                font-size: 1.5rem;
            }

            .stat-number {
                font-size: 2rem;
            }

            .cta-content {
                padding: 2rem;
            }

            .cta-content h2 {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>

{{-- ===== NAVBAR ===== --}}
<nav class="navbar navbar-expand-lg">
    <div class="container-lg">
        <a class="navbar-brand" href="{{ route('welcome') }}">
            <i class="bi bi-box-seam"></i>
            {{ config('app.name') }}
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <div class="ms-auto d-flex gap-2">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-speedometer2 me-1"></i>Dashboard
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-danger">
                            <i class="bi bi-box-arrow-right me-1"></i>Salir
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-box-arrow-in-right me-1"></i>Ingresar
                    </a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn btn-sm btn-primary">
                            <i class="bi bi-person-plus me-1"></i>Registrarse
                        </a>
                    @endif
                @endauth
            </div>
        </div>
    </div>
</nav>

{{-- ===== HERO SECTION ===== --}}
<section class="hero-section">
    <div class="container-lg">
        <div class="hero-content">
            <h1>Bienvenido a {{ config('app.name') }}</h1>
            <p>Sistema profesional de gestión de productos y categorías. Organiza tu inventario de forma inteligente y eficiente.</p>
            <div class="hero-buttons">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn-large btn-primary-light">
                        <i class="bi bi-speedometer2"></i> Ir al Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn-large btn-primary-light">
                        <i class="bi bi-box-arrow-in-right"></i> Ingresar
                    </a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn-large btn-secondary-light">
                            <i class="bi bi-person-plus"></i> Crear Cuenta
                        </a>
                    @endif
                @endauth
            </div>
        </div>
    </div>
</section>

{{-- ===== FEATURES SECTION ===== --}}
<section class="features-section">
    <div class="container-lg">
        <div class="section-title">
            <h2>Características Principales</h2>
            <p>Todo lo que necesitas para gestionar tu negocio</p>
        </div>

        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-box"></i>
                    </div>
                    <h3>Gestión de Productos</h3>
                    <p>Crea, edita y gestiona tu catálogo de productos con facilidad. Controla precios, stock e imágenes.</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-tags"></i>
                    </div>
                    <h3>Categorías</h3>
                    <p>Organiza tus productos en categorías. Facilita la búsqueda y navegación para mejor experiencia.</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-file-pdf"></i>
                    </div>
                    <h3>Reportes PDF</h3>
                    <p>Genera reportes profesionales en PDF. Incluye imágenes, precios y detalles de stock.</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-file-earmark-excel"></i>
                    </div>
                    <h3>Exporta a Excel</h3>
                    <p>Exporta datos a archivos Excel. Ideal para análisis y compartir información con tu equipo.</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-shield-lock"></i>
                    </div>
                    <h3>Seguridad</h3>
                    <p>Autenticación segura con Laravel Breeze. Solo usuarios registrados acceden a la información.</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-speedometer2"></i>
                    </div>
                    <h3>Dashboard</h3>
                    <p>Panel de control con métricas clave. Visualiza datos importantes de un vistazo.</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-search"></i>
                    </div>
                    <h3>Búsqueda</h3>
                    <p>Busca y filtra productos por nombre o descripción. Encuentra lo que necesitas al instante.</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-image"></i>
                    </div>
                    <h3>Imágenes</h3>
                    <p>Sube y gestiona imágenes de productos. Visualización clara en catálogos y reportes.</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ===== STATS SECTION ===== --}}
<section class="stats-section">
    <div class="container-lg">
        <div class="row text-center">
            <div class="col-md-3 col-sm-6">
                <div class="stat-box">
                    <div class="stat-number">{{ $totalProductos ?? 0 }}</div>
                    <div class="stat-label">Productos Registrados</div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="stat-box">
                    <div class="stat-number">{{ $totalCategorias ?? 0 }}</div>
                    <div class="stat-label">Categorías</div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="stat-box">
                    <div class="stat-number">∞</div>
                    <div class="stat-label">Sin Límite</div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="stat-box">
                    <div class="stat-number">24/7</div>
                    <div class="stat-label">Disponible</div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ===== CTA SECTION ===== --}}
<section class="cta-section">
    <div class="container-lg">
        <div class="cta-content">
            @auth
                <h2>¡Bienvenido de vuelta!</h2>
                <p>Accede a tu dashboard para continuar gestionando tus productos.</p>
                <a href="{{ route('dashboard') }}" class="btn btn-light btn-lg">
                    <i class="bi bi-speedometer2 me-2"></i>Ir al Dashboard
                </a>
            @else
                <h2>¿Listo para empezar?</h2>
                <p>Crea una cuenta ahora y comienza a gestionar tus productos de forma profesional.</p>
                <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
                    <a href="{{ route('login') }}" class="btn btn-light btn-lg">
                        <i class="bi bi-box-arrow-in-right me-2"></i>Ingresar
                    </a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn btn-outline-light btn-lg">
                            <i class="bi bi-person-plus me-2"></i>Registrarse Gratis
                        </a>
                    @endif
                </div>
            @endauth
        </div>
    </div>
</section>

{{-- ===== FOOTER ===== --}}
<footer>
    <div class="container-lg">
        <p>&copy; {{ date('Y') }} {{ config('app.name') }}. Sistema de Gestión de Productos. Todos los derechos reservados.</p>
    </div>
</footer>

{{-- Bootstrap JS --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
