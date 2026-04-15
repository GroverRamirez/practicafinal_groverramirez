<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        {{-- Bootstrap 5 CSS --}}
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
        {{-- Bootstrap Icons --}}
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
        <style>
            body { background: #f1f5f9; }
            .auth-card {
                max-width: 420px; width: 100%; margin: 80px auto;
                background: #fff; border-radius: 0.75rem;
                box-shadow: 0 4px 24px rgba(0,0,0,.08);
                padding: 2rem;
            }
            .auth-logo {
                text-align: center; margin-bottom: 1.5rem;
                font-size: 1.3rem; font-weight: 700; color: #1e293b;
            }
        </style>
    </head>
    <body>
        <div class="auth-card">
            <div class="auth-logo">
                <i class="bi bi-box-seam me-2 text-primary"></i>{{ config('app.name') }}
            </div>
            {{ $slot }}
        </div>
        {{-- Bootstrap 5 JS --}}
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>
