<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name'))</title>

    {{-- Bootstrap 5 CSS --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    {{-- Bootstrap Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    {{-- Estilos personalizados del proyecto --}}
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
</head>
<body>

<div class="app-shell">

    {{-- ========== SIDEBAR ========== --}}
    <aside class="app-sidebar">
        <a href="{{ route('dashboard') }}" class="sidebar-brand">
            <i class="bi bi-box-seam me-2"></i>{{ config('app.name') }}
        </a>

        <nav class="sidebar-nav">
            <a href="{{ route('dashboard') }}"
               class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
            <a href="{{ route('categorias.index') }}"
               class="nav-link {{ request()->routeIs('categorias.*') ? 'active' : '' }}">
                <i class="bi bi-tags"></i> Categorías
            </a>
            <a href="{{ route('productos.index') }}"
               class="nav-link {{ request()->routeIs('productos.*') ? 'active' : '' }}">
                <i class="bi bi-box"></i> Productos
            </a>
        </nav>

        <div class="sidebar-footer">
            <small class="text-secondary d-block mb-2">
                <i class="bi bi-person-circle me-1"></i>{{ Auth::user()->name }}
            </small>
            <a href="{{ route('profile.edit') }}" class="btn btn-sm btn-outline-secondary w-100 mb-2">
                <i class="bi bi-pencil-square me-1"></i>Mi perfil
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-danger w-100">
                    <i class="bi bi-box-arrow-right me-1"></i>Salir
                </button>
            </form>
        </div>
    </aside>

    {{-- ========== ÁREA PRINCIPAL ========== --}}
    <div class="app-main">

        {{-- Topbar --}}
        <header class="app-topbar">
            <h1 class="mb-0">@yield('title', 'Dashboard')</h1>
            @hasSection('actions')
                <div class="d-flex gap-2 flex-wrap">@yield('actions')</div>
            @endif
        </header>

        {{-- Contenido --}}
        <main class="app-content">

            {{-- Mensaje de éxito --}}
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            {{-- Errores de validación --}}
            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    <strong>Por favor corrige los siguientes errores:</strong>
                    <ul class="mb-0 mt-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </main>

    </div>{{-- /app-main --}}

</div>{{-- /app-shell --}}

{{-- Bootstrap 5 JS (para alertas dismissibles, modales, etc.) --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
