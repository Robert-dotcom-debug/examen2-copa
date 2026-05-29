@extends('layouts.app')

@section('title', 'Crear Producto')

@section('content')
    <div class="mb-6">
        <h1 class="text-3xl font-bold">Registrar Producto</h1>
        <p class="text-slate-600">Complete los datos del nuevo producto.</p>
    </div>

    @include('productos._form', [
        'producto' => null,
        'categorias' => $categorias,
    ])
@endsection