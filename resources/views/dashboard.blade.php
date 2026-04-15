@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')

{{-- Tarjetas métricas --}}
<div class="row g-3 mb-4">

    <div class="col-sm-6 col-xl-3">
        <div class="card metric-card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="bg-primary bg-opacity-10 rounded-3 p-3">
                    <i class="bi bi-tags fs-3 text-primary"></i>
                </div>
                <div>
                    <div class="metric-value text-primary">{{ $totalCategorias }}</div>
                    <div class="text-muted small">Categorías</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card metric-card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="bg-success bg-opacity-10 rounded-3 p-3">
                    <i class="bi bi-box fs-3 text-success"></i>
                </div>
                <div>
                    <div class="metric-value text-success">{{ $totalProductos }}</div>
                    <div class="text-muted small">Productos</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card metric-card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="bg-info bg-opacity-10 rounded-3 p-3">
                    <i class="bi bi-currency-dollar fs-3 text-info"></i>
                </div>
                <div>
                    <div class="metric-value text-info">S/ {{ number_format($valorInventario, 2) }}</div>
                    <div class="text-muted small">Valor inventario</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card metric-card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="bg-warning bg-opacity-10 rounded-3 p-3">
                    <i class="bi bi-exclamation-triangle fs-3 text-warning"></i>
                </div>
                <div>
                    <div class="metric-value text-warning">{{ $productosBajoStock }}</div>
                    <div class="text-muted small">Bajo stock (≤5)</div>
                </div>
            </div>
        </div>
    </div>

</div>

{{-- Últimos productos --}}
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-clock-history me-2"></i>Últimos productos registrados</span>
        <a href="{{ route('productos.index') }}" class="btn btn-sm btn-outline-primary">Ver todos</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Imagen</th>
                    <th>Nombre</th>
                    <th>Categoría</th>
                    <th>Precio</th>
                    <th>Stock</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($ultimosProductos as $producto)
                <tr>
                    <td>
                        <img src="{{ $producto->imagen_url }}" alt="{{ $producto->nombre }}"
                             class="product-thumb">
                    </td>
                    <td>{{ $producto->nombre }}</td>
                    <td>{{ $producto->categoria->nombre ?? '—' }}</td>
                    <td>S/ {{ number_format($producto->precio, 2) }}</td>
                    <td>
                        <span class="badge {{ $producto->stock <= 5 ? 'bg-danger' : 'bg-success' }}">
                            {{ $producto->stock }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted py-4">
                        No hay productos registrados aún.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
