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
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('productos.show', $producto) }}"
                                       class="text-blue-700 hover:underline">
                                        Ver
                                    </a>

                                    <a href="{{ route('productos.edit', $producto) }}"
                                       class="text-amber-700 hover:underline">
                                        Editar
                                    </a>

                                    <form method="POST"
                                          action="{{ route('productos.destroy', $producto) }}"
                                          onsubmit="return confirm('¿Está seguro de eliminar este producto?');">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="text-red-700 hover:underline">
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