@extends('layouts.app')

@section('title', 'Joyería Senis')

@section('content')
  @include('partials.hero')
  @include('partials.features')
  @include('partials.products')
  @include('partials.cta')
  @include('partials.contact')
@endsection

@push('scripts')
<script>
  // Los datos vienen de la base de datos (categoría -> lista de piezas) vía /colecciones.json
  const COLECCIONES_URL = "{{ route('colecciones.json') }}";

  // Lista plana: la usa también el carrito (addToCart busca aquí por id)
  const products = [];

  let currentSort = 'featured';
  let currentCategory = 'Todos';
  let visibleList = [];
  let lightboxIndex = -1;

  const grid = document.getElementById('products-grid');
  const filtersEl = document.getElementById('category-filters');

  const esc = (s) => String(s ?? '').replace(/[&<>"']/g, (c) => (
    { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]
  ));

  // ---------- Carga ----------
  async function loadCollections() {
    try {
      const res = await fetch(COLECCIONES_URL, { headers: { 'Accept': 'application/json' } });
      if (!res.ok) throw new Error('HTTP ' + res.status);
      const data = await res.json();

      let id = 1;
      Object.entries(data).forEach(([category, items]) => {
        (items || []).forEach((item) => {
          products.push({
            id: id++,
            category,
            name: item.titulo,
            price: Number(item.precio) || 0,
            image: item.ruta,
            alt: item.titulo,
            material: item.material || '',
            description: item.descripcion || '',
            featuredOrder: products.length + 1
          });
        });
      });

      renderFilters(Object.keys(data));
      renderProducts();
    } catch (err) {
      console.error('No se pudo cargar colecciones.json', err);
      grid.innerHTML = '<p class="w-full text-center text-sm text-muted py-12">No pudimos cargar las colecciones. Inténtalo de nuevo más tarde.</p>';
    }
  }

  // ---------- Filtros ----------
  function renderFilters(categories) {
    filtersEl.innerHTML = ['Todos', ...categories].map((cat) => {
      const active = cat === currentCategory;
      return `
        <button type="button" role="tab" aria-selected="${active}" data-category="${esc(cat)}"
          class="pb-1 text-xs font-medium uppercase tracking-wider border-b-2 transition-colors cursor-pointer
                 ${active ? 'border-burgundy text-burgundy' : 'border-transparent text-muted hover:text-charcoal'}">
          ${esc(cat)}
        </button>`;
    }).join('');
  }

  filtersEl.addEventListener('click', (e) => {
    const btn = e.target.closest('[data-category]');
    if (!btn) return;
    currentCategory = btn.dataset.category;
    renderFilters([...new Set(products.map(p => p.category))]);
    renderProducts();
  });

  // ---------- Cuadrícula ----------
  function renderProducts() {
    visibleList = products
      .filter((p) => currentCategory === 'Todos' || p.category === currentCategory)
      .sort((a, b) => {
        if (currentSort === 'price-asc') return a.price - b.price;
        if (currentSort === 'price-desc') return b.price - a.price;
        return a.featuredOrder - b.featuredOrder;
      });

    grid.scrollTo({ left: 0, behavior: 'instant' });

    if (visibleList.length === 0) {
      grid.innerHTML = '<p class="w-full text-center text-sm text-muted py-12">Pronto tendremos nuevas piezas en esta colección.</p>';
      return;
    }

    grid.innerHTML = visibleList.map((product, index) => `
      <button type="button" data-index="${index}" aria-label="Ver ${esc(product.name)}" class="group text-left cursor-pointer focus:outline-none snap-start shrink-0 w-[78%] sm:w-[calc(50%-1rem)] lg:w-[calc(25%-1.5rem)]">
        <div class="aspect-[4/5] overflow-hidden bg-neutral-50/70 border border-neutral-100 group-hover:border-neutral-300 group-focus-visible:border-burgundy transition-colors duration-500">
          <img
            src="${esc(product.image)}"
            alt="${esc(product.alt)}"
            loading="lazy"
            class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-[1.03]"
          >
        </div>
        <div class="mt-4 pt-3 border-t border-neutral-100">
          <p class="text-[11px] uppercase tracking-widest text-muted mb-1">${esc(product.category)}</p>
          <h3 class="font-serif text-lg font-medium text-charcoal group-hover:text-burgundy transition-colors mb-1">${esc(product.name)}</h3>
          <p class="text-sm text-muted">${formatPrice(product.price)}</p>
        </div>
      </button>
    `).join('');

    updateCarouselArrows();
  }

  // ---------- Carrusel ----------
  const GAP = 32; // gap-8
  const prevBtn = document.getElementById('carousel-prev');
  const nextBtn = document.getElementById('carousel-next');

  function scrollCarousel(dir) {
    const card = grid.querySelector('[data-index]');
    if (!card) return;
    const step = card.offsetWidth + GAP;
    const visible = Math.max(1, Math.floor((grid.clientWidth + GAP) / step));
    grid.scrollBy({ left: dir * visible * step, behavior: 'smooth' });
  }

  function updateCarouselArrows() {
    const max = grid.scrollWidth - grid.clientWidth;
    prevBtn.disabled = grid.scrollLeft <= 4;
    nextBtn.disabled = grid.scrollLeft >= max - 4;
  }

  grid.addEventListener('scroll', updateCarouselArrows, { passive: true });
  window.addEventListener('resize', updateCarouselArrows);

  grid.addEventListener('keydown', (e) => {
    if (e.key === 'ArrowLeft')  { e.preventDefault(); scrollCarousel(-1); }
    if (e.key === 'ArrowRight') { e.preventDefault(); scrollCarousel(1); }
  });

  grid.addEventListener('click', (e) => {
    const card = e.target.closest('[data-index]');
    if (card) openLightbox(Number(card.dataset.index));
  });

  document.getElementById('sort-select').addEventListener('change', (e) => {
    currentSort = e.target.value;
    renderProducts();
  });

  // ---------- Lightbox / vista rápida ----------
  function fillLightbox() {
    const p = visibleList[lightboxIndex];
    if (!p) return;

    const img = document.getElementById('lightbox-img');
    img.src = p.image;
    img.alt = p.alt;

    document.getElementById('lightbox-category').textContent = p.category;
    document.getElementById('lightbox-title').textContent = p.name;
    document.getElementById('lightbox-price').textContent = formatPrice(p.price);

    const mat = document.getElementById('lightbox-material');
    mat.classList.toggle('hidden', !p.material);
    mat.querySelector('[data-value]').textContent = p.material;

    const desc = document.getElementById('lightbox-desc');
    desc.classList.toggle('hidden', !p.description);
    desc.textContent = p.description;
  }

  function openLightbox(index) {
    lightboxIndex = index;
    fillLightbox();
    const box = document.getElementById('lightbox');
    box.classList.remove('hidden');
    box.classList.add('flex');
    document.body.style.overflow = 'hidden';
  }

  function closeLightbox() {
    const box = document.getElementById('lightbox');
    box.classList.add('hidden');
    box.classList.remove('flex');
    document.body.style.overflow = 'auto';
  }

  function stepLightbox(delta) {
    if (!visibleList.length) return;
    lightboxIndex = (lightboxIndex + delta + visibleList.length) % visibleList.length;
    fillLightbox();
  }

  // Cierra la vista y abre el formulario con el mensaje ya sugerido
  function consultarPieza() {
    const p = visibleList[lightboxIndex];
    closeLightbox();
    openContactModal('contacto');
    const textarea = document.querySelector('#contact-modal textarea');
    if (p && textarea) {
      textarea.value = `Hola, me interesa la pieza "${p.name}" (${p.category}). ¿Me pueden dar más información?`;
    }
  }

  document.addEventListener('keydown', (e) => {
    const open = !document.getElementById('lightbox').classList.contains('hidden');
    if (!open) return;
    if (e.key === 'Escape') closeLightbox();
    if (e.key === 'ArrowLeft') stepLightbox(-1);
    if (e.key === 'ArrowRight') stepLightbox(1);
  });

  loadCollections();
</script>
@endpush