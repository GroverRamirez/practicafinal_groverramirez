@extends('layouts.app')
@section('title', 'Productos')

@section('actions')
    <a href="{{ route('productos.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i>Nuevo producto
    </a>
    <a href="{{ route('productos.reporte.pdf') }}" class="btn btn-outline-danger btn-sm" target="_blank">
        <i class="bi bi-file-pdf me-1"></i>PDF
    </a>
    <a href="{{ route('productos.reporte.excel') }}" class="btn btn-outline-success btn-sm">
        <i class="bi bi-file-earmark-excel me-1"></i>Excel
    </a>
@endsection

@section('content')

{{-- Buscador --}}
<form method="GET" action="{{ route('productos.index') }}" class="mb-3 d-flex gap-2">
    <input type="text" name="buscar" value="{{ $buscar }}"
           class="form-control form-control-sm" style="max-width:300px"
           placeholder="Buscar por nombre o descripción…">
    <button type="submit" class="btn btn-sm btn-secondary">
        <i class="bi bi-search"></i>
    </button>
    @if ($buscar)
        <a href="{{ route('productos.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-x-lg"></i>
        </a>
    @endif
</form>

@if ($productos->isEmpty())
    <div class="alert alert-info">
        <i class="bi bi-info-circle me-2"></i>No hay productos que coincidan con tu búsqueda.
    </div>
@else
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Imagen</th>
                        <th>Nombre</th>
                        <th>Categoría</th>
                        <th>Precio</th>
                        <th>Stock</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($productos as $producto)
                    <tr>
                        <td>
                            <img src="{{ $producto->imagen_url }}"
                                 alt="{{ $producto->nombre }}"
                                 class="product-thumb">
                        </td>
                        <td><strong>{{ $producto->nombre }}</strong></td>
                        <td class="text-muted small">{{ $producto->categoria->nombre ?? '—' }}</td>
                        <td>S/ {{ number_format($producto->precio, 2) }}</td>
                        <td>
                            <span class="badge {{ $producto->stock <= 5 ? 'bg-danger' : 'bg-success' }}">
                                {{ $producto->stock }}
                            </span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('productos.edit', $producto) }}"
                               class="btn btn-sm btn-outline-primary me-1">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form method="POST" action="{{ route('productos.destroy', $producto) }}"
                                  class="d-inline"
                                  onsubmit="return confirm('¿Eliminar este producto?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $productos->links() }}
    </div>
@endif

@endsection
