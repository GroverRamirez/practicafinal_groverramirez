<html>
<head>
    <meta charset="UTF-8">
    <style>
        body  { font-family: Arial, sans-serif; font-size: 11pt; }
        table { border-collapse: collapse; width: 100%; }
        th    { background-color: #1d4ed8; color: #ffffff; padding: 6px 10px;
                border: 1px solid #93c5fd; }
        td    { padding: 5px 10px; border: 1px solid #dbeafe; }
        tr:nth-child(even) td { background-color: #eff6ff; }
        h2    { color: #1e40af; }
    </style>
</head>
<body>
    <h2>Reporte de Categorías — {{ config('app.name') }}</h2>
    <p>Generado: {{ $fechaGeneracion->format('d/m/Y H:i') }}</p>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Nombre</th>
                <th>Descripción</th>
                <th>Estado</th>
                <th>Productos</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($categorias as $cat)
            <tr>
                <td>{{ $cat->id }}</td>
                <td>{{ $cat->nombre }}</td>
                <td>{{ $cat->descripcion ?? '' }}</td>
                <td>{{ ucfirst($cat->estado) }}</td>
                <td>{{ $cat->productos_count }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
