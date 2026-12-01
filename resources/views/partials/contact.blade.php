<section class="py-16 sm:py-24 border-t border-neutral-100 bg-neutral-50/50">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-center">

      <div class="relative w-full h-[450px] sm:h-[520px] rounded-sm overflow-hidden border border-neutral-200 shadow-sm bg-white">
        <iframe
          title="Ubicación Joyería"
          src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3851.7044201988238!2d-71.75665169112645!3d8.32904336449286!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8e643d1e01d86d05%3A0xc1741e72a5ee5c0f!2sJoyer%C3%ADa%20relojer%C3%ADa%20senis!5e1!3m2!1ses!2sus!4v1794256051277!5m2!1ses!2sus"
          width="100%"
          height="100%"
          style="border:0;"
          allowfullscreen=""
          loading="lazy"
          referrerpolicy="no-referrer-when-downgrade"
          class="w-full h-full object-cover">
        </iframe>
      </div>

      <div class="bg-white p-8 sm:p-10 rounded-sm border border-neutral-200 shadow-sm">
        <p class="text-xs uppercase tracking-widest text-muted mb-2">Contáctanos</p>
        <h2 class="font-serif text-3xl font-semibold text-charcoal mb-4">Cuéntanos qué pieza buscas</h2>
        <p class="text-sm text-muted leading-relaxed mb-8">
          Escríbenos para consultar por joyas, relojes o nuestros servicios y te responderemos lo antes posible. Si prefieres, visítanos en nuestra joyería en Tovar, Mérida: te asesoramos personalmente.
        </p>

        <form onsubmit="handleSectionContactSubmit(event)" class="space-y-5">
          <div>
            <label class="block text-xs font-medium uppercase tracking-wider text-charcoal mb-1.5">Nombre</label>
            <input type="text" required placeholder="Introduzca su nombre" class="w-full px-4 py-3 text-sm border border-neutral-300 rounded-sm focus:outline-none focus:border-burgundy bg-white">
          </div>
          <div>
            <label class="block text-xs font-medium uppercase tracking-wider text-charcoal mb-1.5">Correo electrónico *</label>
            <input type="email" required placeholder="Introduzca su correo electrónico" class="w-full px-4 py-3 text-sm border border-neutral-300 rounded-sm focus:outline-none focus:border-burgundy bg-white">
          </div>
          <div>
            <label class="block text-xs font-medium uppercase tracking-wider text-charcoal mb-1.5">Mensaje</label>
            <textarea rows="4" required placeholder="Introduzca su mensaje" class="w-full px-4 py-3 text-sm border border-neutral-300 rounded-sm focus:outline-none focus:border-burgundy bg-white"></textarea>
          </div>
          <button type="submit" class="px-8 py-3 text-sm font-medium bg-burgundy text-white rounded-sm hover:bg-burgundy-hover transition-colors cursor-pointer">
            Enviar
          </button>
        </form>
      </div>

    </div>
  </div>
</section>