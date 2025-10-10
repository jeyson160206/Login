<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contabilidad y Reportes</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css'])
</head>
<body class="font-sans antialiased bg-gray-100">
    <nav class="bg-white border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <div class="flex items-center gap-6">
                <a href="{{ route('dashboard') }}" class="text-gray-700 hover:text-black font-medium">Dashboard</a>
                <span class="text-gray-400">/</span>
                <span class="text-gray-700 font-medium">Contabilidad y Reportes</span>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="text-sm text-gray-700 hover:text-black" type="submit">Salir</button>
            </form>
        </div>
    </nav>

    <main class="py-10">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white shadow rounded-2xl p-6">
                <h1 class="text-2xl font-semibold mb-2">Bienvenido al módulo de Contabilidad y Reportes</h1>
                <p class="text-gray-600">Accede a reportes, indicadores y herramientas de contabilidad.</p>
                <div class="mt-6 flex gap-3">
                    <a href="{{ route('cxc-aging.index') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Ir a CxC Aging</a>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
