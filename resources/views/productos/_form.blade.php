@csrf
@isset($producto)
    @method('PUT')
@endisset

<div class="mb-3">
    <label for="nombre" class="form-label fw-semibold">Nombre <span class="text-danger">*</span></label>
    <input type="text" id="nombre" name="nombre"
           class="form-control @error('nombre') is-invalid @enderror"
           value="{{ old('nombre', $producto->nombre ?? '') }}"
           placeholder="Ej: Laptop Lenovo ThinkPad">
    @error('nombre') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="categoria_id" class="form-label fw-semibold">Categoría <span class="text-danger">*</span></label>
    <select id="categoria_id" name="categoria_id"
            class="form-select @error('categoria_id') is-invalid @enderror">
        <option value="">Selecciona una categoría…</option>
        @foreach ($categorias as $categoria)
            <option value="{{ $categoria->id }}"
                @selected(old('categoria_id', $producto->categoria_id ?? '') == $categoria->id)>
                {{ $categoria->nombre }}
            </option>
        @endforeach
    </select>
    @error('categoria_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="row">
    <div class="col-sm-6 mb-3">
        <label for="precio" class="form-label fw-semibold">Precio (S/) <span class="text-danger">*</span></label>
        <input type="number" id="precio" name="precio" step="0.01" min="0"
               class="form-control @error('precio') is-invalid @enderror"
               value="{{ old('precio', $producto->precio ?? '') }}"
               placeholder="0.00">
        @error('precio') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-sm-6 mb-3">
        <label for="stock" class="form-label fw-semibold">Stock <span class="text-danger">*</span></label>
        <input type="number" id="stock" name="stock" min="0"
               class="form-control @error('stock') is-invalid @enderror"
               value="{{ old('stock', $producto->stock ?? '') }}"
               placeholder="0">
        @error('stock') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="mb-3">
    <label for="descripcion" class="form-label fw-semibold">Descripción</label>
    <textarea id="descripcion" name="descripcion" rows="3"
              class="form-control @error('descripcion') is-invalid @enderror"
              placeholder="Descripción opcional del producto…">{{ old('descripcion', $producto->descripcion ?? '') }}</textarea>
    @error('descripcion') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-4">
    <label for="imagen" class="form-label fw-semibold">Imagen</label>
    <input type="file" id="imagen" name="imagen" accept=".jpg,.jpeg,.png,.webp"
           class="form-control @error('imagen') is-invalid @enderror">
    @error('imagen') <div class="invalid-feedback">{{ $message }}</div> @enderror

    @isset($producto)
        @if ($producto->imagen)
            <div class="mt-2 d-flex align-items-center gap-3">
                <img src="{{ $producto->imagen_url }}" alt="Imagen actual"
                     class="product-thumb" style="width:60px;height:60px">
                <small class="text-muted">Imagen actual. Si subes una nueva, se reemplazará.</small>
            </div>
        @endif
    @endisset
</div>

<div class="d-flex gap-2">
    <button type="submit" class="btn btn-primary">
        <i class="bi bi-check-lg me-1"></i>{{ isset($producto) ? 'Actualizar' : 'Guardar' }}
    </button>
    <a href="{{ route('productos.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Cancelar
    </a>
</div>
