@extends('layouts.admin')

@section('title', 'Categorías')

@section('content')
  <h1 class="font-serif text-2xl font-semibold mb-6">Categorías</h1>

  <form method="POST" action="{{ route('admin.categorias.store') }}" class="bg-white border border-neutral-200 rounded-sm p-4 mb-6 flex flex-col sm:flex-row gap-3 sm:items-end">
    @csrf
    <div class="flex-1">
      <label class="block text-xs font-medium uppercase tracking-wider mb-1.5">Nueva categoría</label>
      <input type="text" name="nombre" required maxlength="80" placeholder="Ej.: Anillos"
             class="w-full px-4 py-2.5 text-sm border border-neutral-300 rounded-sm focus:outline-none focus:border-burgundy">
    </div>
    <div class="w-full sm:w-28">
      <label class="block text-xs font-medium uppercase tracking-wider mb-1.5">Orden</label>
      <input type="number" name="orden" min="0" value="0"
             class="w-full px-4 py-2.5 text-sm border border-neutral-300 rounded-sm focus:outline-none focus:border-burgundy">
    </div>
    <button class="px-6 py-2.5 text-sm font-medium bg-burgundy text-white rounded-sm hover:bg-burgundy-hover transition-colors cursor-pointer">Agregar</button>
  </form>

  <div class="bg-white border border-neutral-200 rounded-sm divide-y divide-neutral-100">
    @forelse ($categorias as $c)
      <div class="p-4 flex flex-col sm:flex-row gap-3 sm:items-center">
        <form method="POST" action="{{ route('admin.categorias.update', $c) }}" class="flex flex-1 flex-col sm:flex-row gap-3 sm:items-center">
          @csrf @method('PUT')
          <input type="text" name="nombre" value="{{ $c->nombre }}" required maxlength="80"
                 class="flex-1 px-3 py-2 text-sm border border-neutral-300 rounded-sm focus:outline-none focus:border-burgundy">
          <input type="number" name="orden" min="0" value="{{ $c->orden }}" title="Orden"
                 class="w-full sm:w-24 px-3 py-2 text-sm border border-neutral-300 rounded-sm focus:outline-none focus:border-burgundy">
          <span class="text-xs text-muted whitespace-nowrap">{{ $c->productos_count }} producto(s)</span>
          <button class="text-sm text-burgundy hover:underline cursor-pointer">Guardar</button>
        </form>
        <form method="POST" action="{{ route('admin.categorias.destroy', $c) }}" onsubmit="return confirm('¿Eliminar la categoría «{{ addslashes($c->nombre) }}»?')">
          @csrf @method('DELETE')
          <button class="text-sm text-red-700 hover:underline cursor-pointer">Eliminar</button>
        </form>
      </div>
    @empty
      <p class="p-8 text-center text-sm text-muted">Aún no hay categorías.</p>
    @endforelse
  </div>
@endsection
