@extends('layouts.app')

@section('title', 'Nuestra Familia - Joyería Senis')

@section('content')

  <!-- Imagenes -->
  @php
  $imagenes = [
      'imagenes/familia/1.jpg',
      'imagenes/familia/2.jpg',
      'imagenes/familia/3.jpg',
      'imagenes/familia/4.jpg',
      'imagenes/familia/5.jpg',
  ];
@endphp
  <!-- CABECERA DE LA SECCIÓN -->
  <section class="pt-16 pb-12 sm:pt-24 sm:pb-16 text-center bg-neutral-50/50 border-b border-neutral-100">
    <div class="max-w-4xl mx-auto px-4 sm:px-6">
      <p class="text-xs sm:text-sm font-semibold uppercase tracking-widest text-burgundy mb-4">
        Legado y Continuidad desde 1965
      </p>
      <h1 class="font-serif text-4xl sm:text-5xl font-semibold text-charcoal tracking-tight mb-6">
        Nuestra Familia
      </h1>
      <p class="text-base sm:text-lg text-muted max-w-2xl mx-auto leading-relaxed">
        El esfuerzo de un hombre visionario y la unión de cuatro hijos que mantienen viva la tradición joyera y relojera en Tovar.
      </p>
    </div>
  </section>

  <!-- IMAGEN CENTRAL DEL FUNDADOR Y HISTORIA -->
  <section class="py-16 sm:py-24 bg-white">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
      
      <!-- Retrato Central del Fundador -->
      <div class="max-w-2xl mx-auto text-center mb-16">
        <div class="overflow-hidden rounded-sm border border-neutral-200 shadow-sm bg-neutral-50 p-2">
          <img
            src="{{ asset('imagenes/familia/OscarBelandria.jpg') }}"
            onerror="this.src='{{ asset('imagenes/familia/OscarBelandria.jpg') }}'"
            alt="Don Oscar Belandria Mora - Fundador de Joyería Senis"
            class="w-full h-auto object-cover rounded-sm"
          >
        </div>
        <p class="font-serif text-lg font-medium text-charcoal mt-4">
          Don Senis Oscar Belandria Mora
        </p>
        <p class="text-xs uppercase tracking-widest text-muted mt-1">
          Fundador de Joyería Senis
        </p>
      </div>

      <!-- Relato del Fundador -->
      <div class="max-w-3xl mx-auto space-y-6 text-muted text-base leading-relaxed border-t border-neutral-100 pt-12">
        <h2 class="font-serif text-2xl sm:text-3xl font-semibold text-charcoal text-center mb-6">
          De Las Tapias a la Carrera Cuarta de Tovar
        </h2>
        <p>
          Nacido en la aldea Las Tapias, en la Villa de Bailadores, estado Mérida, <strong class="text-charcoal font-medium">Don Senis Oscar Belandria Mora</strong> aprendió desde los 12 años el valor del trabajo honrado y la constancia. Tras sus primeros pasos laborales y su participación en la construcción del Teleférico de Mérida, regresó a Tovar, donde descubrió su verdadera vocación en la relojería y la joyería junto a su primo hermano Justo Rosales.
        </p>
        <p>
          El <strong class="text-charcoal font-medium">8 de septiembre de 1965</strong> materializó su sueño al fundar la Joyería Suiza —hoy reconocida como <strong class="text-charcoal font-medium">Joyería Senis</strong>— frente a la Plaza y la Iglesia Nuestra Señora de Regla, convirtiéndose en un símbolo de confianza para generaciones de familias.
        </p>
      </div>

    </div>
  </section>

  <!-- IMAGEN CENTRAL DEL FUNDADOR Y HISTORIA -->
  <section class="py-16 sm:py-24 bg-white">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
      
      <!-- Retrato Central del Fundador -->
      <div class="max-w-2xl mx-auto text-center mb-16">
        <div class="overflow-hidden rounded-sm border border-neutral-200 shadow-sm bg-neutral-50 p-2">
          <img
            src="{{ asset('imagenes/familia/ElLegado.jpg') }}"
            onerror="this.src='{{ asset('imagenes/familia/ElLegado.jpg') }}'"
            alt="Don Senis Oscar Belandria Mora - Fundador de Joyería Senis"
            class="w-full h-auto object-cover rounded-sm"
          >
        </div>
        <p class="font-serif text-lg font-medium text-charcoal mt-4">
          Los hermanos Belandria Gutierrez : Senis, Ruth y Senis Oscar
        </p>
        <p class="text-xs uppercase tracking-widest text-muted mt-1">
          La segunda generación que mantiene vivo el legado familiar
        </p>
      </div>

  <!-- Sección de Testimonio / Legado -->
  <section class="max-w-4xl mx-auto px-6 py-12 text-center">
    <div class="relative bg-neutral-50 border-l-4 border-burgundy p-8 md:p-12 shadow-sm rounded-r-sm">
      <!-- Icono de comillas decorativo opcional -->
      <span class="absolute top-4 left-6 text-6xl text-burgundy/10 font-serif leading-none">“</span>
      
      <blockquote class="relative z-10 font-serif text-lg md:text-xl text-charcoal italic leading-relaxed mb-6">
        "Mantener viva la joyería no es solo preservar un oficio de relojes y piezas finas; es honrar el esfuerzo de quienes construyeron este mostrador con honestidad y amor de familia, entregando a Tovar la misma confianza de siempre."
      </blockquote>
      
      <div class="text-sm font-semibold tracking-wider uppercase text-muted">
        — Familia Belandria Gutierrez <span class="text-burgundy mx-2">•</span> Segunda Generación
      </div>
    </div>
  </section>

  <!-- SEGUNDA GENERACIÓN: LOS CUATRO HIJOS -->
  <section class="py-16 sm:py-24 border-t border-neutral-100 bg-neutral-50/50">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
      
      <div class="text-center max-w-2xl mx-auto mb-14">
        <p class="text-xs uppercase tracking-widest text-burgundy font-semibold mb-2">
          Segunda Generación
        </p>
        <h2 class="font-serif text-3xl font-semibold text-charcoal mb-4">
          Cuatro Hijos, Una Misma Tradición
        </h2>
        <p class="text-sm sm:text-base text-muted leading-relaxed">
          De la unión matrimonial de Don Senis Oscar nacieron cuatro hijos que crecieron rodeados de la cultura del trabajo, el comercio y el respeto por el oficio joyero, asegurando la continuidad del legado familiar.
        </p>
      </div>

      <!-- Tarjetas de los integrantes de la familia -->
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-6">
        @php
          $familiares = [
            ['nombre' => 'Teresa Gutierrez', 'rol' => 'Esposa'],
            ['nombre' => 'Idida Belandria', 'rol' => 'Hija'],
            ['nombre' => 'Ruth Belandria', 'rol' => 'Hija'],
            ['nombre' => 'Oscar Belandria', 'rol' => 'Hijo'],
            ['nombre' => 'Senis Belandria', 'rol' => 'Hijo'],
          ];
        @endphp

      @foreach($familiares as $index => $miembro)
          <div class="bg-white rounded-sm border border-neutral-200 shadow-sm text-center hover:border-burgundy transition-colors overflow-hidden">
            <div class="w-full h-56 bg-neutral-50">
              <img
                src="{{ asset($imagenes[$index] ?? $imagenes[0]) }}"
                alt="{{ $miembro['nombre'] }}"
                class="w-full h-full object-cover object-top"
                loading="lazy"
              >
            </div>

            <div class="p-6">
              <h3 class="font-serif text-lg font-semibold text-charcoal mb-1">
                {{ $miembro['nombre'] }}
              </h3>
              <p class="text-xs text-muted leading-relaxed">
                {{ $miembro['rol'] }}
              </p>
            </div>
          </div>  
      @endforeach
      </div>

      <!-- Llamado a la acción final -->
      <div class="text-center mt-14">
        <a href="{{ route('inicio') }}#productos" class="inline-block px-8 py-3.5 text-sm font-medium bg-burgundy text-white rounded-sm hover:bg-burgundy-hover transition-colors">
          Explorar nuestras colecciones
        </a>
      </div>

    </div>
  </section>
@endsection