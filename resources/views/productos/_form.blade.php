@php
    $isEdit = isset($producto) && $producto?->exists;
    $action = $isEdit ? route('productos.update', $producto) : route('productos.store');
    $buttonText = $isEdit ? 'Actualizar Producto' : 'Guardar Producto';
@endphp

@if ($errors->any())
    <div class="mb-6 bg-red-100 border border-red-300 text-red-800 px-4 py-3 rounded">
        <p class="font-semibold mb-2">Corrige los siguientes errores:</p>
        <ul class="list-disc list-inside text-sm">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ $action }}" class="bg-white rounded shadow p-6 space-y-5">
    @csrf

    @if($isEdit)
        @method('PUT')
    @endif

    <div>
        <label for="categoria_id" class="block text-sm font-medium mb-1">
            Categoría <span class="text-red-600">*</span>
        </label>

        <select name="categoria_id" id="categoria_id"
                class="w-full border border-slate-300 rounded px-3 py-2">
            <option value="">-- Seleccione una categoría --</option>

            @foreach($categorias as $categoria)
                <option value="{{ $categoria->id }}"
                    {{ old('categoria_id', $producto?->categoria_id) == $categoria->id ? 'selected' : '' }}>
                    {{ $categoria->nombre }}
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label for="nombre" class="block text-sm font-medium mb-1">
            Nombre <span class="text-red-600">*</span>
        </label>

        <input type="text" name="nombre" id="nombre"
               value="{{ old('nombre', $producto?->nombre) }}"
               class="w-full border border-slate-300 rounded px-3 py-2">
    </div>

    <div>
        <label for="sku" class="block text-sm font-medium mb-1">
            SKU <span class="text-red-600">*</span>
        </label>

        <input type="text" name="sku" id="sku"
               value="{{ old('sku', $producto?->sku) }}"
               class="w-full border border-slate-300 rounded px-3 py-2"
               placeholder="Ejemplo: SKU-1001-AA">
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <div>
            <label for="precio" class="block text-sm font-medium mb-1">
                Precio <span class="text-red-600">*</span>
            </label>

            <input type="number" step="0.01" min="0" name="precio" id="precio"
                   value="{{ old('precio', $producto?->precio) }}"
                   class="w-full border border-slate-300 rounded px-3 py-2">
        </div>

        <div>
            <label for="stock" class="block text-sm font-medium mb-1">
                Stock <span class="text-red-600">*</span>
            </label>

            <input type="number" min="0" name="stock" id="stock"
                   value="{{ old('stock', $producto?->stock) }}"
                   class="w-full border border-slate-300 rounded px-3 py-2">
        </div>
    </div>

    <div class="flex items-center gap-2">
        <input type="hidden" name="disponible" value="0">

        <input type="checkbox" name="disponible" id="disponible" value="1"
               {{ old('disponible', $producto?->disponible ?? true) ? 'checked' : '' }}
               class="rounded border-slate-300">

        <label for="disponible" class="text-sm">
            Producto disponible
        </label>
    </div>

    <div class="flex justify-end gap-3 pt-4 border-t">
        <a href="{{ route('productos.index') }}"
           class="px-4 py-2 bg-slate-200 text-slate-800 rounded hover:bg-slate-300">
            Cancelar
        </a>

        <button type="submit"
                class="px-4 py-2 bg-slate-900 text-white rounded hover:bg-slate-800">
            {{ $buttonText }}
        </button>
    </div>
</form>