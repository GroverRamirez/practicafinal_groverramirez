@extends('layouts.app')
@section('title', 'Categorías')

@section('actions')
    <a href="{{ route('categorias.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i>Nueva categoría
    </a>
    <a href="{{ route('categorias.reporte.pdf') }}" class="btn btn-outline-danger btn-sm" target="_blank">
        <i class="bi bi-file-pdf me-1"></i>PDF
    </a>
    <a href="{{ route('categorias.reporte.excel') }}" class="btn btn-outline-success btn-sm">
        <i class="bi bi-file-earmark-excel me-1"></i>Excel
    </a>
@endsection

@section('content')

{{-- Buscador --}}
<form method="GET" action="{{ route('categorias.index') }}" class="mb-3 d-flex gap-2">
    <input type="text" name="buscar" value="{{ $buscar }}"
           class="form-control form-control-sm" style="max-width:300px"
           placeholder="Buscar por nombre, descripción o estado…">
    <button type="submit" class="btn btn-sm btn-secondary">
        <i class="bi bi-search"></i>
    </button>
    @if ($buscar)
        <a href="{{ route('categorias.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-x-lg"></i>
        </a>
    @endif
</form>

@if ($categorias->isEmpty())
    <div class="alert alert-info">
        <i class="bi bi-info-circle me-2"></i>No hay categorías que coincidan con tu búsqueda.
    </div>
@else
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Nombre</th>
                        <th>Descripción</th>
                        <th>Estado</th>
                        <th>Productos</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($categorias as $categoria)
                    <tr>
                        <td class="text-muted small">{{ $categoria->id }}</td>
                        <td><strong>{{ $categoria->nombre }}</strong></td>
                        <td class="text-muted small">{{ Str::limit($categoria->descripcion, 60) }}</td>
                        <td>
                            <span class="badge rounded-pill px-3
                                {{ $categoria->estado === 'activo' ? 'badge-activo' : 'badge-inactivo' }}">
                                {{ ucfirst($categoria->estado) }}
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border">
                                {{ $categoria->productos_count }}
                            </span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('categorias.edit', $categoria) }}"
                               class="btn btn-sm btn-outline-primary me-1">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form method="POST" action="{{ route('categorias.destroy', $categoria) }}"
                                  class="d-inline"
                                  onsubmit="return confirm('¿Eliminar esta categoría y sus productos?')">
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

    {{-- Paginación --}}
    <div class="mt-3">
        {{ $categorias->links() }}
    </div>
@endif

@endsection
