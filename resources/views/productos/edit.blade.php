@extends('layouts.app')

@section('title', 'Editar Producto')

@section('content')
    <div class="mb-6">
        <h1 class="text-3xl font-bold">Editar Producto</h1>
        <p class="text-slate-600">Actualice la información del producto seleccionado.</p>
    </div>

    @include('productos._form', [
        'producto' => $producto,
        'categorias' => $categorias,
    ])
@endsection