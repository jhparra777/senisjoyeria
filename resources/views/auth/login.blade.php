@extends('layouts.admin')

@section('title', 'Iniciar sesión')

@section('content')
  <div class="max-w-sm mx-auto mt-10 sm:mt-20">
    <div class="text-center mb-8">
      <h1 class="font-serif text-3xl font-semibold">Panel Senis</h1>
      <p class="text-sm text-muted mt-2">Acceso para administradores</p>
    </div>

    <form method="POST" action="{{ url('/login') }}" class="bg-white border border-neutral-200 rounded-sm p-6 sm:p-8 space-y-5">
      @csrf

      <div>
        <label for="email" class="block text-xs font-medium uppercase tracking-wider mb-1.5">Correo electrónico</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username"
               class="w-full px-4 py-3 text-sm border border-neutral-300 rounded-sm focus:outline-none focus:border-burgundy">
        @error('email') <p class="text-xs text-red-700 mt-1.5">{{ $message }}</p> @enderror
      </div>

      <div>
        <label for="password" class="block text-xs font-medium uppercase tracking-wider mb-1.5">Contraseña</label>
        <input id="password" name="password" type="password" required autocomplete="current-password"
               class="w-full px-4 py-3 text-sm border border-neutral-300 rounded-sm focus:outline-none focus:border-burgundy">
      </div>

      <label class="flex items-center gap-2 text-sm text-muted">
        <input type="checkbox" name="remember" class="accent-[#a83846]"> Mantener sesión iniciada
      </label>

      <button type="submit" class="w-full py-3 text-sm font-medium bg-burgundy text-white rounded-sm hover:bg-burgundy-hover transition-colors cursor-pointer">
        Entrar
      </button>
    </form>

    <p class="text-center mt-6"><a href="{{ route('inicio') }}" class="text-sm text-muted hover:text-burgundy">← Volver al sitio</a></p>
  </div>
@endsection
