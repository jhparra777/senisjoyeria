@php $editando = $producto->exists; @endphp

<form method="POST" enctype="multipart/form-data"
      action="{{ $editando ? route('admin.productos.update', $producto) : route('admin.productos.store') }}"
      class="bg-white border border-neutral-200 rounded-sm p-6 sm:p-8 grid grid-cols-1 md:grid-cols-2 gap-6">
  @csrf
  @if ($editando) @method('PUT') @endif

  <div class="md:col-span-2">
    <label class="block text-xs font-medium uppercase tracking-wider mb-1.5">Título *</label>
    <input type="text" name="titulo" value="{{ old('titulo', $producto->titulo) }}" required maxlength="150"
           class="w-full px-4 py-3 text-sm border border-neutral-300 rounded-sm focus:outline-none focus:border-burgundy">
  </div>

  <div>
    <label class="block text-xs font-medium uppercase tracking-wider mb-1.5">Categoría *</label>
    <select name="categoria_id" required class="w-full px-4 py-3 text-sm border border-neutral-300 bg-white rounded-sm focus:outline-none focus:border-burgundy">
      <option value="">Selecciona…</option>
      @foreach ($categorias as $c)
        <option value="{{ $c->id }}" @selected((int) old('categoria_id', $producto->categoria_id) === $c->id)>{{ $c->nombre }}</option>
      @endforeach
    </select>
    @if ($categorias->isEmpty())
      <p class="text-xs text-red-700 mt-1.5">Primero crea una <a href="{{ route('admin.categorias.index') }}" class="underline">categoría</a>.</p>
    @endif
  </div>

  <div>
    <label class="block text-xs font-medium uppercase tracking-wider mb-1.5">Precio (USD) *</label>
    <input type="number" step="0.01" min="0" name="precio" value="{{ old('precio', $producto->precio) }}" required
           class="w-full px-4 py-3 text-sm border border-neutral-300 rounded-sm focus:outline-none focus:border-burgundy">
  </div>

  <div>
    <label class="block text-xs font-medium uppercase tracking-wider mb-1.5">Material</label>
    <input type="text" name="material" value="{{ old('material', $producto->material) }}" maxlength="150" placeholder="Oro 18 kilates"
           class="w-full px-4 py-3 text-sm border border-neutral-300 rounded-sm focus:outline-none focus:border-burgundy">
  </div>

  <div>
    <label class="block text-xs font-medium uppercase tracking-wider mb-1.5">Orden (menor aparece primero)</label>
    <input type="number" min="0" name="orden" value="{{ old('orden', $producto->orden) }}"
           class="w-full px-4 py-3 text-sm border border-neutral-300 rounded-sm focus:outline-none focus:border-burgundy">
  </div>

  <div class="md:col-span-2">
    <label class="block text-xs font-medium uppercase tracking-wider mb-1.5">Descripción</label>
    <textarea name="descripcion" rows="4" maxlength="2000"
              class="w-full px-4 py-3 text-sm border border-neutral-300 rounded-sm focus:outline-none focus:border-burgundy">{{ old('descripcion', $producto->descripcion) }}</textarea>
  </div>

  <div class="md:col-span-2">
    <label class="block text-xs font-medium uppercase tracking-wider mb-1.5">
      Imagen {{ $editando ? '(déjala vacía para conservar la actual)' : '*' }}
    </label>
    <div class="flex items-start gap-4">
      <img id="preview" src="{{ $editando ? $producto->imagen_url : '' }}" alt=""
           class="w-28 h-28 object-cover rounded-sm bg-neutral-100 border border-neutral-200 {{ $editando ? '' : 'hidden' }}">
      <div>
        <input type="file" name="imagen" accept="image/jpeg,image/png,image/webp" {{ $editando ? '' : 'required' }}
               onchange="previewImagen(this)" class="text-sm">
        <p class="text-xs text-muted mt-1.5">JPG, PNG o WEBP. Máximo 4 MB.</p>
      </div>
    </div>
  </div>

  <label class="md:col-span-2 flex items-center gap-2 text-sm">
    <input type="hidden" name="activo" value="0">
    <input type="checkbox" name="activo" value="1" class="accent-[#a83846]" @checked(old('activo', $producto->activo))>
    Visible en el sitio
  </label>

  <div class="md:col-span-2 flex items-center gap-4 pt-2">
    <button type="submit" class="px-8 py-3 text-sm font-medium bg-burgundy text-white rounded-sm hover:bg-burgundy-hover transition-colors cursor-pointer">
      {{ $editando ? 'Guardar cambios' : 'Crear producto' }}
    </button>
    <a href="{{ route('admin.productos.index') }}" class="text-sm text-muted hover:text-burgundy">Cancelar</a>
  </div>
</form>

@push('scripts')
<script>
  function previewImagen(input) {
    const img = document.getElementById('preview');
    if (!input.files || !input.files[0]) return;
    img.src = URL.createObjectURL(input.files[0]);
    img.classList.remove('hidden');
  }
</script>
@endpush
