@push('styles')
<style>
  .carousel-track { scrollbar-width: none; -ms-overflow-style: none; }
  .carousel-track::-webkit-scrollbar { display: none; }
</style>
@endpush

<section id="productos" class="py-16 sm:py-24 border-t border-neutral-100">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 md:px-20">

    <!-- Título -->
    <div class="mb-8">
      <h2 class="font-serif text-2xl sm:text-3xl font-semibold text-charcoal">
        Nuestras Colecciones
      </h2>
    </div>

    <!-- Filtros por categoría + orden -->
    <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-5 pb-4 mb-12 border-b border-neutral-200">
      <div id="category-filters" role="tablist" aria-label="Filtrar por categoría" class="flex flex-wrap gap-x-7 gap-y-3">
        <!-- Se generan con JS a partir de colecciones.json -->
      </div>

      <div class="flex items-center gap-2">
        <label for="sort-select" class="sr-only">Ordenar por</label>
        <select id="sort-select" class="px-3.5 py-2 text-xs font-medium tracking-wider uppercase border border-neutral-300 bg-white text-charcoal rounded-sm focus:outline-none focus:border-burgundy cursor-pointer">
          <option value="featured">Ordenado por: DESTACADOS</option>
          <option value="price-asc">Precio: MENOR A MAYOR</option>
          <option value="price-desc">Precio: MAYOR A MENOR</option>
        </select>
      </div>
    </div>

    <!-- Carrusel (desliza con el dedo, el mouse o las flechas) -->
    <div class="relative">
      <button id="carousel-prev" type="button" onclick="scrollCarousel(-1)" aria-label="Piezas anteriores"
              class="absolute top-[38%] -translate-y-1/2 z-10 left-1 md:-left-16 w-10 h-10 md:w-11 md:h-11 flex items-center justify-center rounded-full bg-burgundy text-white shadow-lg ring-2 ring-white hover:bg-burgundy-hover transition-colors cursor-pointer disabled:bg-neutral-200 disabled:text-neutral-400 disabled:shadow-none disabled:pointer-events-none">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
      </button>

      <div id="products-grid" role="region" aria-roledescription="carrusel" aria-label="Piezas de la colección" tabindex="0"
           class="carousel-track flex gap-8 overflow-x-auto snap-x snap-mandatory pb-2 focus:outline-none">
        {{-- Se renderiza con JS (ver @push('scripts') en landing.blade.php) --}}
      </div>

      <button id="carousel-next" type="button" onclick="scrollCarousel(1)" aria-label="Piezas siguientes"
              class="absolute top-[38%] -translate-y-1/2 z-10 right-1 md:-right-16 w-10 h-10 md:w-11 md:h-11 flex items-center justify-center rounded-full bg-burgundy text-white shadow-lg ring-2 ring-white hover:bg-burgundy-hover transition-colors cursor-pointer disabled:bg-neutral-200 disabled:text-neutral-400 disabled:shadow-none disabled:pointer-events-none">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
      </button>
    </div>

  </div>
</section>

<!-- VISTA AMPLIADA (LIGHTBOX) -->
<div id="lightbox" class="fixed inset-0 z-50 hidden items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="lightbox-title">
  <div onclick="closeLightbox()" class="absolute inset-0 bg-black/50 backdrop-blur-[2px]"></div>

  <div class="relative z-10 bg-white w-full max-w-4xl max-h-[92vh] overflow-y-auto rounded-sm shadow-2xl">
    <button onclick="closeLightbox()" aria-label="Cerrar vista ampliada" class="absolute top-3 right-3 z-20 p-1.5 text-muted hover:text-charcoal bg-white/80 rounded-full cursor-pointer">
      <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
      </svg>
    </button>

    <div class="grid grid-cols-1 md:grid-cols-2">
      <!-- Imagen -->
      <div class="relative bg-neutral-50">
        <img id="lightbox-img" src="" alt="" class="w-full h-72 md:h-full md:min-h-[460px] object-cover">

        <button onclick="stepLightbox(-1)" aria-label="Pieza anterior" class="absolute left-2 top-1/2 -translate-y-1/2 p-2 text-charcoal bg-white/80 hover:bg-white rounded-full cursor-pointer">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
        </button>
        <button onclick="stepLightbox(1)" aria-label="Pieza siguiente" class="absolute right-2 top-1/2 -translate-y-1/2 p-2 text-charcoal bg-white/80 hover:bg-white rounded-full cursor-pointer">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
        </button>
      </div>

      <!-- Detalles -->
      <div class="p-6 sm:p-10 flex flex-col justify-center">
        <p id="lightbox-category" class="text-xs uppercase tracking-widest text-burgundy font-semibold mb-2"></p>
        <h3 id="lightbox-title" class="font-serif text-2xl sm:text-3xl font-semibold text-charcoal mb-3"></h3>
        <p id="lightbox-price" class="font-serif text-xl text-charcoal mb-6"></p>

        <div class="border-t border-neutral-100 pt-5 space-y-4 text-sm text-muted leading-relaxed">
          <p id="lightbox-material" class="hidden">
            <span class="block text-xs uppercase tracking-wider text-charcoal font-medium mb-1">Material</span>
            <span data-value></span>
          </p>
          <p id="lightbox-desc" class="hidden"></p>
        </div>

        <button onclick="consultarPieza()" class="mt-8 px-6 py-3 text-sm font-medium bg-burgundy text-white rounded-sm hover:bg-burgundy-hover transition-colors cursor-pointer">
          Consultar esta pieza
        </button>
      </div>
    </div>
  </div>
</div>