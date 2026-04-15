<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Reporte de Categorías</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1e293b; }
        h1   { font-size: 18px; color: #1d4ed8; margin-bottom: 4px; }
        p    { margin: 0 0 12px; color: #64748b; font-size: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th   { background: #e2e8f0; padding: 7px 10px; text-align: left; border: 1px solid #cbd5e1; }
        td   { padding: 6px 10px; border: 1px solid #e2e8f0; }
        tr:nth-child(even) td { background: #f8fafc; }
        .badge-a { background: #dcfce7; color: #166534; padding: 2px 8px; border-radius: 9999px; }
        .badge-i { background: #fee2e2; color: #991b1b; padding: 2px 8px; border-radius: 9999px; }
        .footer { margin-top: 20px; font-size: 9px; color: #94a3b8; text-align: right; }
    </style>
</head>
<body>
    <h1>Reporte de Categorías</h1>
    <p>Generado el {{ $fechaGeneracion->format('d/m/Y H:i') }} &mdash; {{ config('app.name') }}</p>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Nombre</th>
                <th>Descripción</th>
                <th>Estado</th>
                <th style="text-align:center">Productos</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($categorias as $cat)
            <tr>
                <td>{{ $cat->id }}</td>
                <td>{{ $cat->nombre }}</td>
                <td>{{ $cat->descripcion ?? 'Sin descripción' }}</td>
                <td>
                    <span class="{{ $cat->estado === 'activo' ? 'badge-a' : 'badge-i' }}">
                        {{ ucfirst($cat->estado) }}
                    </span>
                </td>
                <td style="text-align:center">{{ $cat->productos_count }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <p class="footer">Total: {{ $categorias->count() }} categorías</p>
</body>
</html>
