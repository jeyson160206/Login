<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reparaciones Contables</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-gray-100">
    <div class="max-w-7xl mx-auto p-6">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-semibold">Reparaciones Contables</h1>
            <a href="{{ route('reparaciones-contables.create') }}" class="inline-flex px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Nueva reparación</a>
        </div>

        @if (session('status'))
            <div class="mb-4 rounded-md bg-green-50 p-4 text-green-800 border border-green-200">
                {{ session('status') }}
            </div>
        @endif

        <form method="GET" class="grid grid-cols-1 sm:grid-cols-4 gap-4 mb-6">
            <div>
                <label class="block text-sm text-gray-700">Técnico</label>
                <input type="text" name="tecnico" value="{{ request('tecnico') }}" class="mt-1 w-full rounded-md border-gray-300" placeholder="Nombre técnico">
            </div>
            <div>
                <label class="block text-sm text-gray-700">Desde</label>
                <input type="date" name="desde" value="{{ request('desde') }}" class="mt-1 w-full rounded-md border-gray-300">
            </div>
            <div>
                <label class="block text-sm text-gray-700">Hasta</label>
                <input type="date" name="hasta" value="{{ request('hasta') }}" class="mt-1 w-full rounded-md border-gray-300">
            </div>
            <div class="flex items-end gap-2">
                <button class="px-4 py-2 bg-gray-800 text-white rounded-md">Filtrar</button>
                <a href="{{ route('reparaciones-contables.index') }}" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-md">Limpiar</a>
            </div>
        </form>

        <div class="bg-white shadow rounded-lg overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Ticket</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Técnico</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Repuesto</th>
                        <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">Costo repuesto</th>
                        <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">Ingresos ticket</th>
                        <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">Margen</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Fecha</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Estado</th>
                        <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($reparaciones as $r)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-2">{{ $r->id }}</td>
                            <td class="px-4 py-2">{{ $r->ticket_id }}</td>
                            <td class="px-4 py-2">{{ $r->tecnico }}</td>
                            <td class="px-4 py-2">{{ $r->repuesto_usado }}</td>
                            <td class="px-4 py-2 text-right">{{ number_format($r->costo_repuesto, 2) }}</td>
                            <td class="px-4 py-2 text-right">{{ number_format($r->ingresos_ticket ?? 0, 2) }}</td>
                            <td class="px-4 py-2 text-right font-medium {{ $r->margen >= 0 ? 'text-green-600' : 'text-red-600' }}">{{ number_format($r->margen, 2) }}</td>
                            <td class="px-4 py-2">{{ optional($r->fecha_reparacion)->toDateString() }}</td>
                            <td class="px-4 py-2">{{ $r->estado }}</td>
                            <td class="px-4 py-2 text-right space-x-2">
                                <a class="text-blue-600 hover:underline" href="{{ route('reparaciones-contables.edit', $r) }}">Editar</a>
                                <form action="{{ route('reparaciones-contables.destroy', $r) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="text-red-600 hover:underline" onclick="return confirm('¿Eliminar?')">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="px-4 py-6 text-center text-gray-500" colspan="10">Sin registros</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $reparaciones->links() }}</div>
    </div>
</body>
</html>
