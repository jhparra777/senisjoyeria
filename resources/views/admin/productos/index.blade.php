@extends('layouts.admin')

@section('title', 'Productos')

@section('content')
  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <h1 class="font-serif text-2xl font-semibold">Productos</h1>
    <div class="flex items-center gap-3">
      <form method="GET" action="{{ route('admin.productos.index') }}">
        <select name="categoria" onchange="this.form.submit()" class="px-3 py-2 text-sm border border-neutral-300 bg-white rounded-sm focus:outline-none focus:border-burgundy">
          <option value="">Todas las categorías</option>
          @foreach ($categorias as $c)
            <option value="{{ $c->id }}" @selected($categoriaId === $c->id)>{{ $c->nombre }}</option>
          @endforeach
        </select>
      </form>
      <a href="{{ route('admin.productos.create') }}" class="px-5 py-2.5 text-sm font-medium bg-burgundy text-white rounded-sm hover:bg-burgundy-hover transition-colors">+ Nuevo producto</a>
    </div>
  </div>

  <div class="bg-white border border-neutral-200 rounded-sm overflow-x-auto">
    <table class="w-full text-sm">
      <thead class="text-left text-xs uppercase tracking-wider text-muted border-b border-neutral-200">
        <tr>
          <th class="px-4 py-3">Imagen</th>
          <th class="px-4 py-3">Título</th>
          <th class="px-4 py-3">Categoría</th>
          <th class="px-4 py-3">Precio</th>
          <th class="px-4 py-3">Orden</th>
          <th class="px-4 py-3">Estado</th>
          <th class="px-4 py-3 text-right">Acciones</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-neutral-100">
        @forelse ($productos as $p)
          <tr>
            <td class="px-4 py-3"><img src="{{ $p->imagen_url }}" alt="" class="w-14 h-14 object-cover rounded-sm bg-neutral-100"></td>
            <td class="px-4 py-3 font-medium">{{ $p->titulo }}</td>
            <td class="px-4 py-3 text-muted">{{ $p->categoria->nombre }}</td>
            <td class="px-4 py-3">${{ number_format($p->precio, 2) }}</td>
            <td class="px-4 py-3 text-muted">{{ $p->orden }}</td>
            <td class="px-4 py-3">
              <span class="text-xs px-2 py-0.5 rounded-sm {{ $p->activo ? 'bg-green-50 text-green-800' : 'bg-neutral-100 text-muted' }}">{{ $p->activo ? 'Visible' : 'Oculto' }}</span>
            </td>
            <td class="px-4 py-3 text-right whitespace-nowrap">
              <a href="{{ route('admin.productos.edit', $p) }}" class="text-burgundy hover:underline mr-3">Editar</a>
              <form method="POST" action="{{ route('admin.productos.destroy', $p) }}" class="inline" onsubmit="return confirm('¿Eliminar «{{ addslashes($p->titulo) }}»? Esta acción no se puede deshacer.')">
                @csrf @method('DELETE')
                <button class="text-red-700 hover:underline cursor-pointer">Eliminar</button>
              </form>
            </td>
          </tr>
        @empty
          <tr><td colspan="7" class="px-4 py-10 text-center text-muted">No hay productos todavía.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="mt-6">{{ $productos->links() }}</div>
@endsection
