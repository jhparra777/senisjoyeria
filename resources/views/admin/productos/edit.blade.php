@extends('layouts.admin')

@section('title', 'Editar producto')

@section('content')
  <h1 class="font-serif text-2xl font-semibold mb-6">Editar producto</h1>
  @include('admin.productos._form')
@endsection
