<section id="productos" class="py-16 sm:py-24 border-t border-neutral-100">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-5 mb-10 border-b border-neutral-200">
      <h2 class="font-serif text-2xl sm:text-3xl font-semibold text-charcoal">
        Nuestras Colecciones
      </h2>
      <div class="flex items-center gap-2">
        <label for="sort-select" class="sr-only">Ordenar por</label>
        <select id="sort-select" class="px-3.5 py-2 text-xs font-medium tracking-wider uppercase border border-neutral-300 bg-white text-charcoal rounded-sm focus:outline-none focus:border-burgundy cursor-pointer">
          <option value="featured">Ordenado por: DESTACADOS</option>
          <option value="price-asc">Precio: MENOR A MAYOR</option>
          <option value="price-desc">Precio: MAYOR A MENOR</option>
        </select>
      </div>
    </div>

    <div id="products-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
      {{-- Se renderiza con JS (ver @push('scripts') en landing.blade.php) --}}
    </div>

  </div>
</section>
