@extends('layouts.app')

@section('title', 'Nuestras Empresas - Grupo Senis')

@section('content')

  @php
    // Imágenes: colócalas en public/imagenes/empresas/
    $empresas = [
      [
        'id'        => 'regalos',
        'etiqueta'  => 'Regalos y Artesanía',
        'nombre'    => 'Regalos Senis',
        'subtitulo' => 'Artesanía Nacional e Internacional',
        'imagen'    => 'imagenes/empresas/regalos-senis.jpg',
        'texto'     => [
          'Una selección pensada para quienes buscan el detalle perfecto. En Regalos Senis reunimos artesanía nacional e internacional, piezas con identidad y carácter para cada ocasión especial.',
          'Del talento de nuestros artesanos a objetos traídos de otras latitudes, cada obsequio mantiene la misma calidad y confianza que nos ha acompañado desde 1965.',
        ],
        'puntos'    => [
          'Artesanía nacional hecha a mano',
          'Piezas de artesanía internacional',
          'Obsequios para toda ocasión',
          'Asesoría personalizada en tienda',
        ],
        'boton'     => 'Consúltenos',
      ],
      [
        'id'        => 'comunicaciones',
        'etiqueta'  => 'Telecomunicaciones',
        'nombre'    => 'Senis C.A.',
        'subtitulo' => 'Centro de Comunicación y Agente Autorizado Movilnet',
        'imagen'    => 'imagenes/empresas/movilnet.jpeg',
        'texto'     => [
          'Senis C.A. es el centro de comunicación de la familia en Tovar y Agente Autorizado Movilnet, donde atendemos tus necesidades de telefonía con la cercanía de siempre.',
          'Un servicio cómodo, rápido y confiable para mantenerte conectado.',
        ],
        'puntos'    => [
          'Agente Autorizado Movilnet',
          'Centro de comunicación',
          'Atención personalizada',
          'Servicio confiable en Tovar',
        ],
        'boton'     => 'Consúltenos',
      ],
    ];
  @endphp

  <!-- CABECERA -->
  <section class="pt-16 pb-12 sm:pt-24 sm:pb-16 text-center bg-neutral-50/50 border-b border-neutral-100">
    <div class="max-w-4xl mx-auto px-4 sm:px-6">
      <p class="text-xs sm:text-sm font-semibold uppercase tracking-widest text-burgundy mb-4">
        El sello Senis en nuevos espacios
      </p>
      <h1 class="font-serif text-4xl sm:text-5xl font-semibold text-charcoal tracking-tight mb-6">
        Nuestras Empresas
      </h1>
      <p class="text-base sm:text-lg text-muted max-w-2xl mx-auto leading-relaxed">
        La familia Senis amplía su legado con nuevos espacios pensados para servirte: regalos y artesanía, y comunicaciones.
      </p>

      <!-- Acceso rápido -->
      <div class="mt-8 flex flex-wrap justify-center gap-3">
        @foreach ($empresas as $e)
          <a href="#{{ $e['id'] }}" class="px-5 py-2 text-xs font-medium uppercase tracking-wider border border-neutral-300 text-charcoal rounded-sm hover:border-burgundy hover:text-burgundy transition-colors">
            {{ $e['nombre'] }}
          </a>
        @endforeach
      </div>
    </div>
  </section>

  <!-- EMPRESAS -->
  @foreach ($empresas as $i => $e)
    <section id="{{ $e['id'] }}" class="py-16 sm:py-24 scroll-mt-24 {{ $i % 2 === 0 ? 'bg-white' : 'bg-neutral-50/50 border-y border-neutral-100' }}">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-center">

          <!-- Imagen (alterna lado en escritorio) -->
          <div class="{{ $i % 2 === 1 ? 'lg:order-2' : '' }}">
            <div class="overflow-hidden rounded-sm border border-neutral-200 shadow-sm bg-neutral-50 p-2">
              <img
                src="{{ asset($e['imagen']) }}"
                alt="{{ $e['nombre'] }}"
                class="w-full h-72 sm:h-96 object-cover rounded-sm bg-neutral-100"
                loading="lazy"
              >
            </div>
          </div>

          <!-- Texto -->
          <div class="max-w-xl {{ $i % 2 === 1 ? 'lg:order-1' : '' }}">
            <p class="text-xs uppercase tracking-widest text-burgundy font-semibold mb-2">
              {{ $e['etiqueta'] }}
            </p>
            <h2 class="font-serif text-3xl sm:text-4xl font-semibold text-charcoal mb-2">
              {{ $e['nombre'] }}
            </h2>
            <p class="font-serif text-base sm:text-lg italic text-muted mb-6">
              {{ $e['subtitulo'] }}
            </p>

            <div class="space-y-4 text-muted text-base leading-relaxed mb-8">
              @foreach ($e['texto'] as $parrafo)
                <p>{{ $parrafo }}</p>
              @endforeach
            </div>

            <ul class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-3 mb-8 text-sm text-charcoal">
              @foreach ($e['puntos'] as $punto)
                <li class="flex items-start gap-2">
                  <svg class="w-4 h-4 mt-0.5 shrink-0 text-burgundy" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                  </svg>
                  <span>{{ $punto }}</span>
                </li>
              @endforeach
            </ul>

            <button onclick="openContactModal('contacto')" class="px-6 py-3 text-sm font-medium bg-burgundy text-white rounded-sm hover:bg-burgundy-hover transition-colors cursor-pointer">
              {{ $e['boton'] }}
            </button>
          </div>

        </div>
      </div>
    </section>
  @endforeach

  <!-- CIERRE -->
  <section class="py-12 sm:py-16 border-t border-neutral-100 bg-white text-center">
    <div class="max-w-2xl mx-auto px-4 sm:px-6">
      <p class="font-serif text-xl text-charcoal mb-6">¿Quieres conocer también nuestras joyas y relojes?</p>
      <a href="{{ route('inicio') }}#productos" class="inline-block px-8 py-3.5 text-sm font-medium border border-burgundy text-burgundy rounded-sm hover:bg-burgundy hover:text-white transition-colors">
        Explorar nuestras colecciones
      </a>
    </div>
  </section>

@endsection