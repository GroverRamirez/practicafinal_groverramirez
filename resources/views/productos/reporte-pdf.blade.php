<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Reporte de Productos</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #1e293b; }
        h1   { font-size: 16px; color: #1d4ed8; margin-bottom: 4px; }
        p    { margin: 0 0 12px; color: #64748b; font-size: 9px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th   { background: #e2e8f0; padding: 6px 8px; text-align: left; border: 1px solid #cbd5e1; font-size: 9px; }
        td   { padding: 5px 8px; border: 1px solid #e2e8f0; }
        tr:nth-child(even) td { background: #f8fafc; }
        .footer { margin-top: 16px; font-size: 8px; color: #94a3b8; text-align: right; }
        .low { color: #dc2626; font-weight: bold; }
    </style>
</head>
<body>
    <h1>Reporte de Productos</h1>
    <p>Generado el {{ $fechaGeneracion->format('d/m/Y H:i') }} &mdash; {{ config('app.name') }}</p>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Nombre</th>
                <th>Categoría</th>
                <th style="text-align:right">Precio (S/)</th>
                <th style="text-align:center">Stock</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($productos as $producto)
            <tr>
                <td>{{ $producto->id }}</td>
                <td>{{ $producto->nombre }}</td>
                <td>{{ $producto->categoria->nombre ?? '—' }}</td>
                <td style="text-align:right">{{ number_format($producto->precio, 2) }}</td>
                <td style="text-align:center"
                    class="{{ $producto->stock <= 5 ? 'low' : '' }}">
                    {{ $producto->stock }}
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <p class="footer">Total: {{ $productos->count() }} productos</p>
</body>
</html>
