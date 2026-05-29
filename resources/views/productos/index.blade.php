@extends('layouts.app')

@section('title', 'Productos')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold">Productos</h1>

        <a href="{{ route('productos.create') }}"
           class="bg-slate-900 text-white px-4 py-2 rounded hover:bg-slate-800">
            + Nuevo Producto
        </a>
    </div>

    @if($productos->isEmpty())
        <div class="bg-white p-6 rounded shadow text-slate-600">
            No existen productos registrados.
        </div>
    @else
        <div class="bg-white rounded shadow overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-900 text-white">
                    <tr>
                        <th class="px-4 py-3 text-left">Nombre</th>
                        <th class="px-4 py-3 text-left">SKU</th>
                        <th class="px-4 py-3 text-left">Categoría</th>
                        <th class="px-4 py-3 text-right">Precio</th>
                        <th class="px-4 py-3 text-center">Stock</th>
                        <th class="px-4 py-3 text-center">Disponible</th>
                        <th class="px-4 py-3 text-right">Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($productos as $producto)
                        <tr class="border-b hover:bg-slate-50">
                            <td class="px-4 py-3 font-medium">
                                {{ $producto->nombre }}
                            </td>

                            <td class="px-4 py-3">
                                {{ $producto->sku }}
                            </td>

                            <td class="px-4 py-3">
                                {{ $producto->categoria->nombre ?? 'Sin categoría' }}
                            </td>

                            <td class="px-4 py-3 text-right">
                                Bs {{ number_format($producto->precio, 2) }}
                            </td>

                            <td class="px-4 py-3 text-center">
                                {{ $producto->stock }}
                            </td>

                            <td class="px-4 py-3 text-center">
                                @if($producto->disponible)
                                    <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-xs">
                                        Sí
                                    </span>
                                @else
                                    <span class="bg-red-100 text-red-800 px-2 py-1 rounded text-xs">
                                        No
                                    </span>
                                @endif
                            </td>

                            <td class="px-4 py-3 text-right">
                                <div class="flex flex-wrap justify-end gap-2">
                                    <a href="{{ route('productos.show', $producto) }}"
                                       class="inline-flex items-center justify-center rounded border border-sky-200 bg-sky-50 px-3 py-1.5 text-xs font-semibold text-sky-700 shadow-sm transition hover:border-sky-300 hover:bg-sky-100 focus:outline-none focus:ring-2 focus:ring-sky-300 focus:ring-offset-1">
                                        Ver
                                    </a>

                                    <a href="{{ route('productos.edit', $producto) }}"
                                       class="inline-flex items-center justify-center rounded border border-amber-200 bg-amber-50 px-3 py-1.5 text-xs font-semibold text-amber-700 shadow-sm transition hover:border-amber-300 hover:bg-amber-100 focus:outline-none focus:ring-2 focus:ring-amber-300 focus:ring-offset-1">
                                        Editar
                                    </a>

                                    <form method="POST"
                                          action="{{ route('productos.destroy', $producto) }}"
                                          onsubmit="return confirm('¿Está seguro de eliminar este producto?');">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="inline-flex items-center justify-center rounded border border-red-200 bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-700 shadow-sm transition hover:border-red-300 hover:bg-red-100 focus:outline-none focus:ring-2 focus:ring-red-300 focus:ring-offset-1">
                                            Eliminar
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $productos->links() }}
        </div>
    @endif
@endsection
