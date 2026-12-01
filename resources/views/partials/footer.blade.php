<!-- FOOTER -->
  <footer class="border-t border-neutral-200 bg-white pt-16 pb-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-10 lg:gap-8 mb-14">

        <!-- Columna 1: Logo y descripción -->
        <div class="lg:col-span-4 space-y-5">
          <a href="#inicio" class="flex items-center gap-2 text-charcoal hover:opacity-80 transition-opacity">
            <svg class="w-4 h-4 text-burgundy" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
              <path d="M6 3h12l4 6-10 12L2 9l4-6z" />
              <path d="M2 9h20M12 21L8 9l4-6 4 6-4 12z" />
            </svg>
            <span class="font-serif text-lg font-semibold tracking-tight">Joyería y Relojería Senis</span>
          </a>
          <p class="text-sm text-muted leading-relaxed max-w-xs">
            Joyería y relojería con tradición desde 1965. Una historia familiar que comenzó en Las Tapias y hoy continúa en el Valle de Mocotíes.
          </p>
        </div>

        <!-- Columna 2: Enlaces -->
        <div class="lg:col-span-4">
          <ul class="grid grid-cols-2 gap-x-8 gap-y-3 text-sm font-medium text-charcoal">
            <li><a href="{{ route('inicio') }}" class="hover:text-burgundy transition-colors">Inicio</a></li>
            <li><a href="{{ route('familia') }}" class="hover:text-burgundy transition-colors">Nuestra Familia</a></li>
            <li><a href="{{ route('empresas') }}" class="hover:text-burgundy transition-colors">Nuestras Empresas</a></li>
            <li><a href="{{ route('inicio') }}#productos" class="hover:text-burgundy transition-colors">Colecciones de Joyas</a></li>
            <li><button onclick="openContactModal('contacto')" class="hover:text-burgundy transition-colors cursor-pointer">Consúltenos</button></li>
          </ul>
        </div>

        <!-- Columna 3: Sedes (con WhatsApp), ubicación, email y redes -->
        @php
          // Teléfonos en formato local venezolano; el enlace se arma como wa.me con código de país 58
          $sedes = [
            ['lugar' => 'Av. Claudio Vivas el Arado', 'tel' => '0416-6741638'],
            ['lugar' => 'Carrera 3 el Añil',          'tel' => '0416-6741637'],
            ['lugar' => 'Carrera 4 Centro',           'tel' => '0416-6731772'],
          ];
        @endphp
        <div class="lg:col-span-4 space-y-4 text-sm text-muted">
          <ul class="space-y-1 leading-relaxed">
            @foreach ($sedes as $sede)
              <li>
                {{ $sede['lugar'] }} - 
                <a href="https://wa.me/58{{ substr(preg_replace('/\D/', '', $sede['tel']), 1) }}"
                   target="_blank" rel="noopener"
                   title="Escribir por WhatsApp"
                   class="inline-flex items-center gap-1.5 font-medium text-charcoal hover:text-burgundy transition-colors whitespace-nowrap">
                  <img src="https://img.icons8.com/?size=100&id=3pdDdZUmRTCy&format=png&color=16a34a" 
                       alt="WhatsApp" 
                       class="w-4 h-4 object-contain shrink-0">
                  <span>{{ $sede['tel'] }}</span>
                </a>
              </li>
            @endforeach
          </ul>
          <p class="text-charcoal font-medium">Tovar, Mérida, Venezuela</p>
          <p>
            <a href="mailto:contacto@senisjoyeria.com" class="text-burgundy underline hover:text-burgundy-hover transition-colors">
              contacto@senisjoyeria.com
            </a>
          </p>

          <!-- Redes sociales -->
          <div class="flex items-center gap-4 pt-2 text-burgundy">
            <a href="#" aria-label="Facebook" class="hover:text-burgundy-hover transition-colors">
              <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                <path d="M14 13.5h2.5l1-4H14v-2c0-1.03 0-2 2-2h1.5V2.14c-.326-.043-1.557-.14-2.857-.14C11.928 2 10 3.657 10 6.7v2.8H7v4h3V22h4v-8.5z"/>
              </svg>
            </a>
            <a href="https://www.instagram.com/joyeriasenis/" aria-label="Instagram" class="hover:text-burgundy-hover transition-colors">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
              </svg>
            </a>
            <a href="#" aria-label="X" class="hover:text-burgundy-hover transition-colors">
              <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
              </svg>
            </a>
          </div>
        </div>

      </div>

      <!-- Copyright -->
      <div class="pt-6 text-sm text-muted">
        &copy; <span id="year"></span> Joyería y Relojeria Senis.  
        <a href="/creditosJesusParra.html" class="credito-dev" target="_blank" rel="noopener">
            Diseño y desarrollo web por Jesús Parra  <span class="icono-enlace" aria-hidden="true">↗</span>
        </a>
      </div>
    </div>
  </footer>