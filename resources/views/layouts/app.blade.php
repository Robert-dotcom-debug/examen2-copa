<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Catálogo de Productos')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen">

    <nav class="bg-slate-900 text-white shadow">
        <div class="max-w-6xl mx-auto px-4 py-4 flex justify-between items-center">
            <a href="{{ route('productos.index') }}" class="font-bold text-xl">
                Catálogo Comercial
            </a>

            <div class="flex gap-4">
                <a href="{{ route('productos.index') }}" class="hover:text-amber-300">
                    Productos
                </a>
                <a href="{{ route('productos.create') }}" class="hover:text-amber-300">
                    Nuevo Producto
                </a>
            </div>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto px-4 py-8">
        @if(session('success'))
            <div class="mb-6 bg-green-100 border border-green-300 text-green-800 px-4 py-3 rounded">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="text-center text-sm text-slate-500 py-6">
        INF560 — Desarrollo Web Backend
    </footer>

</body>
</html>