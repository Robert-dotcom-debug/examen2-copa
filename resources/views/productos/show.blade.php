@extends('layouts.app')

@section('title', 'Detalle del Producto')

@section('content')
    <a href="{{ route('productos.index') }}"
       class="text-slate-600 hover:text-slate-900 inline-block mb-4">
        ← Volver al listado
    </a>

    <div class="bg-white rounded shadow p-6">
        <div class="flex justify-between items-start mb-6">
            <div>
                <h1 class="text-3xl font-bold">{{ $producto->nombre }}</h1>
                <p class="text-slate-500">SKU: {{ $producto->sku }}</p>
            </div>

            @if($producto->disponible)
                <span class="bg-green-100 text-green-800 px-3 py-1 rounded text-sm">
                    Disponible
                </span>
            @else
                <span class="bg-red-100 text-red-800 px-3 py-1 rounded text-sm">
                    No disponible
                </span>
            @endif
        </div>

        <dl class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
            <div>
                <dt class="text-slate-500">Categoría</dt>
                <dd class="font-medium">{{ $producto->categoria->nombre ?? 'Sin categoría' }}</dd>
            </div>

            <div>
                <dt class="text-slate-500">Precio</dt>
                <dd class="font-medium">Bs {{ number_format($producto->precio, 2) }}</dd>
            </div>

            <div>
                <dt class="text-slate-500">Stock</dt>
                <dd class="font-medium">{{ $producto->stock }}</dd>
            </div>

            <div>
                <dt class="text-slate-500">Fecha de registro</dt>
                <dd class="font-medium">{{ $producto->created_at->format('d/m/Y H:i') }}</dd>
            </div>
        </dl>

        <div class="flex gap-3 mt-8 pt-6 border-t">
            <a href="{{ route('productos.edit', $producto) }}"
               class="px-4 py-2 bg-amber-600 text-white rounded hover:bg-amber-700">
                Editar
            </a>

            <form method="POST"
                  action="{{ route('productos.destroy', $producto) }}"
                  onsubmit="return confirm('¿Está seguro de eliminar este producto?');">
                @csrf
                @method('DELETE')

                <button type="submit"
                        class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
                    Eliminar
                </button>
            </form>
        </div>
    </div>
@endsection