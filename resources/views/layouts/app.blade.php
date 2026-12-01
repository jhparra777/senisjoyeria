@php
  // Cambia a true para volver a mostrar el botón del carrito
  $carritoVisible = false;
@endphp
<!DOCTYPE html>
<html lang="es" class="scroll-smooth">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'Joyeria  Senis')</title>
  @yield('meta')

  <!-- Google Fonts: Playfair Display & Inter -->
  <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400&display=swap" rel="stylesheet">

  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            charcoal: '#1a1a1a',
            muted: '#666666',
            burgundy: {
              DEFAULT: '#a83846',
              hover: '#8c2b37',
            }
          },
          fontFamily: {
            serif: ['"Playfair Display"', 'Georgia', 'serif'],
            sans: ['Inter', '-apple-system', 'BlinkMacSystemFont', 'sans-serif'],
          }
        }
      }
    }
  </script>

  @stack('styles')
</head>
<body class="bg-white text-charcoal font-sans antialiased selection:bg-burgundy selection:text-white">

  <!-- HEADER -->
  <header class="sticky top-0 z-40 bg-white/95 backdrop-blur-sm border-b border-neutral-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between gap-4">

      <!-- Logo -->
      <a href="#inicio" class="flex items-center gap-2 text-charcoal hover:opacity-80 transition-opacity shrink-0">
        <svg class="w-4 h-4 text-burgundy" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
          <path d="M6 3h12l4 6-10 12L2 9l4-6z" />
          <path d="M2 9h20M12 21L8 9l4-6 4 6-4 12z" />
        </svg>
        <span class="font-serif text-lg font-semibold tracking-tight">Joyería Senis</span>
      </a>

      <!-- Desktop Navigation & CTAs -->
      <div class="hidden md:flex items-center gap-6 lg:gap-8">
        <a href="{{ route('inicio') }}" class="text-sm font-medium text-charcoal hover:text-burgundy transition-colors">Inicio</a>
        <a href="{{ route('inicio') }}#productos" class="text-sm font-medium text-charcoal hover:text-burgundy transition-colors">Colecciones de Joyas</a>
        <a href="{{ route('empresas') }}" class="text-sm font-medium text-charcoal hover:text-burgundy transition-colors">Nuestras Empresas</a>
        <a href="{{ route('familia') }}" class="text-sm font-medium text-charcoal hover:text-burgundy transition-colors">Nuestra Familia</a>
        <div class="flex items-center gap-3">
          <button onclick="openContactModal('contacto')" class="px-5 py-2.5 text-sm font-medium border border-burgundy text-burgundy bg-transparent rounded-sm hover:bg-burgundy hover:text-white transition-colors cursor-pointer">
            Consúltenos
          </button>
        </div>
      </div>

      <!-- Mobile Menu Button -->
      <button id="mobile-menu-btn" type="button" aria-label="Abrir menú" aria-controls="mobile-menu" aria-expanded="false" class="md:hidden p-2 text-charcoal hover:text-burgundy transition-colors cursor-pointer">
        <svg id="icon-menu" class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
        </svg>
        <svg id="icon-close" class="w-6 h-6 hidden" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
        </svg>
      </button>
    </div>

    <!-- Mobile Dropdown Menu -->
    <div id="mobile-menu" class="hidden md:hidden border-t border-neutral-100 bg-white px-4 py-5 space-y-3">
      <a href="{{ route('inicio') }}" onclick="closeMobileMenu()" class="block text-sm font-medium text-charcoal hover:text-burgundy py-2">Inicio</a>
      <a href="{{ route('inicio') }}#productos" onclick="closeMobileMenu()" class="block text-sm font-medium text-charcoal hover:text-burgundy py-2">Colecciones de Joyas</a>
      <a href="{{ route('empresas') }}" onclick="closeMobileMenu()" class="block text-sm font-medium text-charcoal hover:text-burgundy py-2">Nuestras Empresas</a>
      <a href="{{ route('familia') }}" onclick="closeMobileMenu()" class="block text-sm font-medium text-charcoal hover:text-burgundy py-2">Nuestra Familia</a>
      <button onclick="closeMobileMenu(); openContactModal('contacto')" class="w-full text-center px-5 py-2.5 text-sm font-medium border border-burgundy text-burgundy rounded-sm hover:bg-burgundy hover:text-white transition-colors cursor-pointer">
        Consúltenos
      </button>
    </div>
  </header>

  <!-- CONTENIDO DE LA PÁGINA -->
  <main>
    @yield('content')
  </main>

  @include('partials.footer')

  <!-- BOTÓN FLOTANTE DE BOLSA -->
  <button id="cart-toggle-btn" aria-label="Abrir bolsa de compras" class="{{ $carritoVisible ? 'flex' : 'hidden' }} fixed bottom-6 right-6 z-40 w-14 h-14 rounded-full bg-burgundy text-white shadow-lg hover:bg-burgundy-hover hover:-translate-y-0.5 transition-all items-center justify-center cursor-pointer">
    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round" d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z" />
      <line x1="3" y1="6" x2="21" y2="6" />
      <path d="M16 10a4 4 0 0 1-8 0" />
    </svg>
    <span id="cart-badge" class="absolute -top-1 -right-1 w-5 h-5 rounded-full bg-charcoal text-white text-[11px] font-semibold flex items-center justify-center">0</span>
  </button>

  <!-- DRAWER DEL CARRITO -->
  <div id="cart-overlay" class="fixed inset-0 z-50 hidden">
    <div onclick="toggleCart(false)" class="absolute inset-0 bg-black/40 backdrop-blur-[1px] transition-opacity"></div>
    <aside class="absolute right-0 top-0 h-full w-full max-w-md bg-white shadow-2xl flex flex-col">
      <div class="px-6 py-5 border-b border-neutral-200 flex items-center justify-between">
        <h3 class="font-serif text-xl font-semibold text-charcoal">Tu Bolsa de Compras</h3>
        <button onclick="toggleCart(false)" aria-label="Cerrar bolsa" class="p-1.5 text-muted hover:text-charcoal cursor-pointer">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>
      </div>

      <div id="cart-items-container" class="flex-1 overflow-y-auto px-6 py-5 space-y-4"></div>

      <div class="px-6 py-5 border-t border-neutral-200 bg-neutral-50/60">
        <div class="flex items-center justify-between text-base font-medium text-charcoal mb-4">
          <span>Subtotal</span>
          <span id="cart-subtotal" class="font-serif text-lg">$0.00</span>
        </div>
        <button onclick="checkout()" class="w-full py-3.5 text-sm font-medium bg-burgundy text-white rounded-sm hover:bg-burgundy-hover transition-colors cursor-pointer">
          Finalizar compra
        </button>
      </div>
    </aside>
  </div>

  <!-- MODAL CONTACTO / PRESUPUESTO -->
  <div id="contact-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4">
    <div onclick="closeContactModal()" class="absolute inset-0 bg-black/40 backdrop-blur-[1px]"></div>
    <div class="relative bg-white w-full max-w-md rounded-sm shadow-2xl p-6 sm:p-8 z-10">
      <button onclick="closeContactModal()" aria-label="Cerrar modal" class="absolute top-4 right-4 p-1.5 text-muted hover:text-charcoal cursor-pointer">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
        </svg>
      </button>
      <h3 id="modal-title" class="font-serif text-2xl font-semibold text-charcoal mb-2">Solicita un presupuesto</h3>
      <p id="modal-desc" class="text-sm text-muted mb-6">Cuéntanos qué pieza tienes en mente y nuestro equipo te asesorará personalmente.</p>
      <form onsubmit="handleContactSubmit(event)" class="space-y-4">
        <div>
          <label class="block text-xs font-medium uppercase tracking-wider text-charcoal mb-1">Nombre</label>
          <input type="text" required placeholder="Tu nombre completo" class="w-full px-3.5 py-2.5 text-sm border border-neutral-300 rounded-sm focus:outline-none focus:border-burgundy">
        </div>
        <div>
          <label class="block text-xs font-medium uppercase tracking-wider text-charcoal mb-1">Correo electrónico</label>
          <input type="email" required placeholder="tu@correo.com" class="w-full px-3.5 py-2.5 text-sm border border-neutral-300 rounded-sm focus:outline-none focus:border-burgundy">
        </div>
        <div>
          <label class="block text-xs font-medium uppercase tracking-wider text-charcoal mb-1">Mensaje</label>
          <textarea rows="3" required placeholder="Detalles de la joya o consulta..." class="w-full px-3.5 py-2.5 text-sm border border-neutral-300 rounded-sm focus:outline-none focus:border-burgundy"></textarea>
        </div>
        <button type="submit" class="w-full py-3 text-sm font-medium bg-burgundy text-white rounded-sm hover:bg-burgundy-hover transition-colors cursor-pointer">
          Enviar consulta
        </button>
      </form>
    </div>
  </div>

  <!-- TOAST -->
  <div id="toast" class="fixed bottom-6 left-1/2 -translate-x-1/2 z-50 hidden bg-charcoal text-white text-sm px-5 py-3 rounded-sm shadow-lg">
    <span id="toast-message"></span>
  </div>

  <!-- JS GLOBAL (carrito, modal, toast, formularios) -->
  <script>
    // Estado del carrito (la lista `products` se define en la vista que lo necesite)
    let cart = [];

    function formatPrice(amount) {
      return '$' + amount.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    // ---------- Carrito ----------
    function addToCart(productId) {
      const product = (window.products || products).find(p => p.id === productId);
      if (!product) return;

      const existing = cart.find(item => item.id === productId);
      if (existing) {
        existing.quantity += 1;
      } else {
        cart.push({ ...product, quantity: 1 });
      }

      updateCartUI();
      showToast(`"${product.name}" agregado a tu bolsa.`);
    }

    function updateQuantity(productId, delta) {
      const item = cart.find(i => i.id === productId);
      if (!item) return;

      item.quantity += delta;
      if (item.quantity <= 0) {
        cart = cart.filter(i => i.id !== productId);
      }
      updateCartUI();
    }

    function updateCartUI() {
      const badge = document.getElementById('cart-badge');
      const container = document.getElementById('cart-items-container');
      const subtotalEl = document.getElementById('cart-subtotal');

      const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
      const subtotal = cart.reduce((sum, item) => sum + item.price * item.quantity, 0);

      badge.textContent = totalItems;
      subtotalEl.textContent = formatPrice(subtotal);

      if (cart.length === 0) {
        container.innerHTML = `
          <div class="text-center py-12 text-muted">
            <p class="text-sm">Tu bolsa de compras está vacía.</p>
          </div>
        `;
        return;
      }

      container.innerHTML = cart.map(item => `
        <div class="flex items-center gap-4 border-b border-neutral-100 pb-4">
          <img src="${item.image}" alt="${item.name}" class="w-16 h-20 object-cover bg-neutral-50 rounded-sm shrink-0">
          <div class="flex-1 min-w-0">
            <h4 class="font-serif text-base font-medium text-charcoal truncate">${item.name}</h4>
            <p class="text-sm text-muted mb-2">${formatPrice(item.price)}</p>
            <div class="flex items-center gap-2">
              <button onclick="updateQuantity(${item.id}, -1)" class="w-6 h-6 border border-neutral-300 text-charcoal text-xs flex items-center justify-center rounded-sm hover:border-burgundy cursor-pointer">-</button>
              <span class="text-xs font-medium w-5 text-center">${item.quantity}</span>
              <button onclick="updateQuantity(${item.id}, 1)" class="w-6 h-6 border border-neutral-300 text-charcoal text-xs flex items-center justify-center rounded-sm hover:border-burgundy cursor-pointer">+</button>
            </div>
          </div>
          <div class="text-sm font-medium text-charcoal">
            ${formatPrice(item.price * item.quantity)}
          </div>
        </div>
      `).join('');
    }

    function toggleCart(open) {
      document.getElementById('cart-overlay').classList.toggle('hidden', !open);
    }

    function checkout() {
      if (cart.length === 0) {
        showToast('Agrega al menos una joya antes de finalizar.');
        return;
      }
      cart = [];
      updateCartUI();
      toggleCart(false);
      showToast('¡Gracias por tu compra! Procesando tu pedido.');
    }

    // ---------- Modal de contacto ----------
    function openContactModal(type) {
      const modal = document.getElementById('contact-modal');
      const title = document.getElementById('modal-title');
      const desc = document.getElementById('modal-desc');

      if (type === 'contacto') {
        title.textContent = 'Realiza tu Consulta  ';
        desc.textContent = 'Estamos a tu disposición para resolver cualquier duda sobre nuestras colecciones y piezas exclusivas.';
      } else {
        title.textContent = 'Solicita un presupuesto';
        desc.textContent = 'Cuéntanos qué pieza tienes en mente y nuestro equipo te asesorará personalmente.';
      }

      modal.classList.remove('hidden');
      modal.classList.add('flex');
    }

    function closeContactModal() {
      const modal = document.getElementById('contact-modal');
      modal.classList.add('hidden');
      modal.classList.remove('flex');
    }

    // ---------- Envío de formularios (endpoint Laravel) ----------
    const API_EMAIL_ENDPOINT = "{{ url('/contacto/enviar') }}";
    const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]').content;

    async function enviarCorreoBackend(form) {
      const nombreInput = form.querySelector('input[type="text"]');
      const emailInput = form.querySelector('input[type="email"]');
      const mensajeInput = form.querySelector('textarea');
      const btn = form.querySelector('button[type="submit"]');

      if (!nombreInput || !emailInput || !mensajeInput || !btn) {
        showToast('No se pudo identificar correctamente el formulario.');
        return false;
      }

      const nombre = nombreInput.value.trim();
      const email = emailInput.value.trim();
      const mensaje = mensajeInput.value.trim();

      if (!nombre || !email || !mensaje) {
        showToast('Completa todos los campos antes de enviar.');
        return false;
      }

      if (!emailInput.checkValidity()) {
        showToast('Introduce un correo electrónico válido.');
        emailInput.focus();
        return false;
      }

      const originalText = btn.textContent;
      btn.textContent = 'Enviando...';
      btn.disabled = true;

      try {
        const response = await fetch(API_EMAIL_ENDPOINT, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': CSRF_TOKEN
          },
          body: JSON.stringify({ nombre, email, mensaje })
        });

        let result;
        try {
          result = await response.json();
        } catch (_) {
          throw new Error('El servidor devolvió una respuesta no válida.');
        }

        if (!response.ok || !result.success) {
          throw new Error(result.message || 'No se pudo enviar el mensaje.');
        }

        form.reset();
        showToast('Mensaje enviado con éxito. Nos pondremos en contacto pronto.');
        return true;
      } catch (error) {
        console.error('Error al enviar el formulario:', error);
        showToast(error.message || 'Error de conexión. Inténtalo de nuevo.');
        return false;
      } finally {
        btn.textContent = originalText;
        btn.disabled = false;
      }
    }

    async function handleContactSubmit(e) {
      e.preventDefault();
      const enviado = await enviarCorreoBackend(e.target);
      if (enviado) closeContactModal();
    }

    async function handleSectionContactSubmit(e) {
      e.preventDefault();
      await enviarCorreoBackend(e.target);
    }

    // ---------- Toast ----------
    let toastTimer;
    function showToast(message) {
      const toast = document.getElementById('toast');
      document.getElementById('toast-message').textContent = message;
      toast.classList.remove('hidden');
      clearTimeout(toastTimer);
      toastTimer = setTimeout(() => toast.classList.add('hidden'), 3000);
    }

    // ---------- Modal de historia ----------
    function abrirModalHistoria() {
      const modal = document.getElementById('modal-historia');
      if (!modal) return;
      modal.classList.remove('hidden');
      document.body.style.overflow = 'hidden'; // Evita el scroll de la página de fondo
    }

    function cerrarModalHistoria() {
      const modal = document.getElementById('modal-historia');
      if (!modal) return;
      modal.classList.add('hidden');
      document.body.style.overflow = 'auto'; // Restaura el scroll
    }

    // Cerrar el modal haciendo clic fuera de la caja blanca
    window.addEventListener('click', (event) => {
      const modal = document.getElementById('modal-historia');
      if (modal && event.target === modal) cerrarModalHistoria();
    });

    // ---------- Menú móvil (hamburguesa) ----------
    const mobileMenuBtn = document.getElementById('mobile-menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');
    const iconMenu = document.getElementById('icon-menu');
    const iconClose = document.getElementById('icon-close');

    function setMobileMenu(open) {
      mobileMenu.classList.toggle('hidden', !open);
      iconMenu.classList.toggle('hidden', open);
      iconClose.classList.toggle('hidden', !open);
      mobileMenuBtn.setAttribute('aria-expanded', String(open));
      mobileMenuBtn.setAttribute('aria-label', open ? 'Cerrar menú' : 'Abrir menú');
    }

    function closeMobileMenu() {
      setMobileMenu(false);
    }

    mobileMenuBtn.addEventListener('click', () => {
      setMobileMenu(mobileMenu.classList.contains('hidden'));
    });

    // Cierra el menú si la pantalla pasa a tamaño escritorio (md = 768px)
    window.matchMedia('(min-width: 768px)').addEventListener('change', (e) => {
      if (e.matches) closeMobileMenu();
    });

    // ---------- Inicialización ----------
    document.getElementById('cart-toggle-btn').addEventListener('click', () => toggleCart(true));

    const yearEl = document.getElementById('year');
    if (yearEl) yearEl.textContent = new Date().getFullYear();

    updateCartUI();
  </script>

  <!-- JS específico de cada vista -->
  @stack('scripts')
</body>
</html>