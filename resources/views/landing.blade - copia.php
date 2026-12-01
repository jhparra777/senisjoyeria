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
  const products = [
    { id: 1, name: 'Muestra 1', price: 1850, featuredOrder: 1, image: "{{ asset('img/producto5.jpeg') }}", alt: 'Muestra 1' },
    { id: 2, name: 'Muestra 1', price: 2400, featuredOrder: 2, image: "{{ asset('img/producto2.jpeg') }}", alt: 'Muestra 2' },
    { id: 3, name: 'Muestra 1', price: 980,  featuredOrder: 3, image: "{{ asset('img/producto3.jpeg') }}", alt: 'Muestra 3' },
    { id: 4, name: 'Muestra 4', price: 1320, featuredOrder: 4, image: "{{ asset('img/producto4.jpeg') }}", alt: 'Muestra 4' }
  ];

  let currentSort = 'featured';

  function renderProducts() {
    const grid = document.getElementById('products-grid');
    const sorted = [...products].sort((a, b) => {
      if (currentSort === 'price-asc') return a.price - b.price;
      if (currentSort === 'price-desc') return b.price - a.price;
      return a.featuredOrder - b.featuredOrder;
    });

    grid.innerHTML = sorted.map(product => `
      <article class="group flex flex-col">
        <div class="relative bg-neutral-50 overflow-hidden rounded-sm mb-4">
          <img
            src="${product.image}"
            alt="${product.alt}"
            class="w-full h-auto object-cover transition-transform duration-500 group-hover:scale-105"
          >
        </div>
        <h3 class="font-serif text-lg font-medium text-charcoal mb-1">${product.name}</h3>
        <p class="text-sm text-muted">${formatPrice(product.price)}</p>
      </article>
    `).join('');
  }

  document.getElementById('sort-select').addEventListener('change', (e) => {
    currentSort = e.target.value;
    renderProducts();
  });

  renderProducts();
</script>
@endpush
