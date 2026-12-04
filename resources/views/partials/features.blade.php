<section class="py-16 sm:py-24 border-t border-neutral-100">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-center">

      <div class="max-w-xl">
        <h2 class="font-serif text-3xl sm:text-4xl font-semibold text-charcoal mb-3">
          Joyería Senis
        </h2>
        <p class="text-xs sm:text-sm font-semibold uppercase tracking-widest text-burgundy mb-6">
          Una historia de esfuerzo, tradición y legado familiar.
        </p>
        <p class="text-muted text-base leading-relaxed mb-8">
          Desde el 8 de septiembre de 1965. La historia de un hombre que convirtió un sueño en legado. Nuestra historia comienza mucho antes de abrir las puertas de nuestra primera joyería.
          Don Senis Oscar Belandria Mora nació en la aldea Las Tapias, en la Villa de Bailadores, estado Mérida, Venezuela. Desde muy joven conoció el significado del esfuerzo y el trabajo. Cuando apenas tenía 12 años, salió de su hogar en busca de mejores oportunidades y de un futuro diferente.

        <!-- Botón para abrir la historia -->
<div class="flex flex-wrap gap-4">
    <button onclick="abrirModalHistoria()" class="px-6 py-3 text-sm font-medium bg-burgundy text-white rounded-sm hover:bg-burgundy-hover transition-colors">
        Leer historia
    </button>
</div>

        <!-- Ventana Modal (Oculta por defecto con 'hidden') -->
        <div id="modal-historia" class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 hidden backdrop-blur-sm">
            <div class="bg-white w-full max-w-2xl mx-4 p-8 rounded-md shadow-2xl relative max-h-[90vh] overflow-y-auto">
                
                <button onclick="cerrarModalHistoria()" class="absolute top-4 right-4 text-gray-400 hover:text-gray-700 text-2xl font-light">
                    &times;
                </button>

                <h3 class="text-2xl font-serif text-gray-900 mb-4 border-b pb-2">Nuestra Tradición y Legado</h3>
                
                <div class="space-y-4 text-gray-700 text-sm leading-relaxed">
                    <p>Sus primeros pasos en el mundo laboral fueron como obrero jornalero, trabajando para el señor Ítalo Márquez, en La Playa. Su espíritu trabajador y sus deseos de superación lo llevaron posteriormente a conocer a unos ciudadanos italianos, quienes le ofrecieron la oportunidad de trasladarse a Mérida para trabajar en la construcción del Teleférico de Mérida.
                       Tiempo después regresó a Tovar, donde encontró una nueva oportunidad junto a su primo hermano, Justo Rosales, propietario de una joyería.
                       Allí comenzó desde lo más sencillo: limpiando y colaborando en el establecimiento. Sin embargo, pronto descubrió una verdadera pasión por la relojería. Su interés, dedicación y curiosidad por aprender hicieron que su primo le enseñara este oficio, que con los años se convertiría en una parte fundamental de su vida.</p>
                    <p>El nacimiento de una empresa: Después de años de aprendizaje y trabajo, llegó el momento de hacer realidad su propio sueño.
                       El 8 de septiembre de 1965 abrió las puertas de la Joyería Suiza, ubicada en la carrera cuarta de Tovar, diagonal a la Plaza y a la Iglesia Nuestra Señora de Regla, patrona de la ciudad.
                       Con el tiempo, el establecimiento adoptó el nombre de Joyería Senis, convirtiéndose en una referencia comercial para muchas familias de la región.
                       En su vida personal también consolidó una familia al contraer matrimonio con la hija de un reconocido empresario de la zona.
                       De esta unión nacieron cuatro hijos, quienes crecieron rodeados de la cultura del trabajo, el comercio y la pasión por la joyería. Los cuatros se dedicaron al mundo de los negocios y a la actividad joyera, dando continuidad a una tradición familiar.</p>
                    <p>Un legado que continúa: Lo que comenzó con el sueño de un joven campesino de Las Tapias se convirtió en una empresa familiar con una historia profundamente ligada a Tovar y a sus habitantes.
                       Joyería Senis representa mucho más que una actividad comercial: representa el esfuerzo de un padre, la unión de una familia y una tradición construida con dedicación, honestidad y perseverancia.
                       Una historia que comenzó con un sueño y que continúa generación tras generación.</p>
                </div>

                <div class="mt-8 text-right">
                    <button onclick="cerrarModalHistoria()" class="px-5 py-2 bg-gray-200 text-gray-800 text-sm rounded-sm hover:bg-gray-300 transition-colors">
                        Cerrar
                    </button>
                </div>
            </div>
        </div>
        <!--
          <div class="flex flex-wrap gap-4">
          <button onclick="showToast('Mostrando nuestra historia artesanal.')" class="px-6 py-3 text-sm font-medium bg-burgundy text-white rounded-sm hover:bg-burgundy-hover transition-colors cursor-pointer">
            Leer historia
          </button>
          <button onclick="showToast('Explorando el taller de alta joyería.')" class="px-6 py-3 text-sm font-medium border border-charcoal text-charcoal bg-white rounded-sm hover:bg-charcoal hover:text-white transition-colors cursor-pointer">
            Explorar taller
          </button>
        </div> -->
      </div>

      <div>
        <div class="overflow-hidden rounded-sm bg-neutral-50">
          <img
            src="{{ asset('imagenes/joyeria.jpg') }}"
            onerror="this.src='{{ asset('imagenes/joyeria.jpg') }}';"
            alt="Modelo sonriente sosteniendo un joyero blanco con collares"
            class="w-full h-auto object-cover"
          >
        </div>
      </div>

    </div>
  </div>
</section>
