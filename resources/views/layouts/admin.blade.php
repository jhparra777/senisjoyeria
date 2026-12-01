<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="robots" content="noindex, nofollow">
  <title>@yield('title', 'Panel') - Senis</title>
  <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: { extend: {
        colors: { charcoal: '#1a1a1a', muted: '#666666', burgundy: { DEFAULT: '#a83846', hover: '#8c2b37' } },
        fontFamily: { serif: ['"Playfair Display"', 'Georgia', 'serif'], sans: ['Inter', 'sans-serif'] }
      } }
    }
  </script>
</head>
<body class="bg-neutral-50 text-charcoal font-sans antialiased">

  @auth
    <header class="bg-white border-b border-neutral-200">
      <div class="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-4">
        <div class="flex items-center gap-6">
          <a href="{{ route('admin.productos.index') }}" class="font-serif text-lg font-semibold">Panel Senis</a>
          <nav class="flex items-center gap-5 text-sm font-medium">
            <a href="{{ route('admin.productos.index') }}" class="hover:text-burgundy {{ request()->routeIs('admin.productos.*') ? 'text-burgundy' : '' }}">Productos</a>
            <a href="{{ route('admin.categorias.index') }}" class="hover:text-burgundy {{ request()->routeIs('admin.categorias.*') ? 'text-burgundy' : '' }}">Categorías</a>
            <a href="{{ route('inicio') }}" target="_blank" class="text-muted hover:text-burgundy">Ver sitio ↗</a>
          </nav>
        </div>
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button class="text-sm text-muted hover:text-burgundy cursor-pointer">Cerrar sesión</button>
        </form>
      </div>
    </header>
  @endauth

  <main class="max-w-6xl mx-auto px-4 sm:px-6 py-8">
    @if (session('ok'))
      <div class="mb-6 px-4 py-3 text-sm bg-green-50 border border-green-200 text-green-800 rounded-sm">{{ session('ok') }}</div>
    @endif
    @if ($errors->any() && ! request()->routeIs('login'))
      <div class="mb-6 px-4 py-3 text-sm bg-red-50 border border-red-200 text-red-800 rounded-sm">
        <ul class="list-disc pl-5 space-y-0.5">
          @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
        </ul>
      </div>
    @endif

    @yield('content')
  </main>

  @stack('scripts')
</body>
</html>
