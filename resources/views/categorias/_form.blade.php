@csrf
@isset($categoria)
    @method('PUT')
@endisset

<div class="mb-3">
    <label for="nombre" class="form-label fw-semibold">Nombre <span class="text-danger">*</span></label>
    <input type="text" id="nombre" name="nombre"
           class="form-control @error('nombre') is-invalid @enderror"
           value="{{ old('nombre', $categoria->nombre ?? '') }}"
           placeholder="Ej: Laptops">
    @error('nombre')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

@isset($categoria)
<div class="mb-3">
    <label for="estado" class="form-label fw-semibold">Estado <span class="text-danger">*</span></label>
    <select id="estado" name="estado"
            class="form-select @error('estado') is-invalid @enderror">
        <option value="activo"   @selected(old('estado', $categoria->estado) === 'activo')>Activo</option>
        <option value="inactivo" @selected(old('estado', $categoria->estado) === 'inactivo')>Inactivo</option>
    </select>
    @error('estado')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
@endisset

<div class="mb-4">
    <label for="descripcion" class="form-label fw-semibold">Descripción <span class="text-danger">*</span></label>
    <textarea id="descripcion" name="descripcion" rows="3"
              class="form-control @error('descripcion') is-invalid @enderror"
              placeholder="Describe brevemente esta categoría…">{{ old('descripcion', $categoria->descripcion ?? '') }}</textarea>
    @error('descripcion')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="d-flex gap-2">
    <button type="submit" class="btn btn-primary">
        <i class="bi bi-check-lg me-1"></i>{{ isset($categoria) ? 'Actualizar' : 'Guardar' }}
    </button>
    <a href="{{ route('categorias.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Cancelar
    </a>
</div>
