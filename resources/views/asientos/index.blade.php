<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Asientos Automáticos</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-gray-100">
    <div class="max-w-7xl mx-auto p-6">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-semibold">Asientos Automáticos</h1>
            <a href="{{ route('asientos.create') }}" class="inline-flex px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Nuevo asiento</a>
        </div>

        @if (session('status'))
            <div class="mb-4 rounded-md bg-green-50 p-4 text-green-800 border border-green-200">
                {{ session('status') }}
            </div>
        @endif

        <form method="GET" class="grid grid-cols-1 sm:grid-cols-5 gap-4 mb-6">
            <div>
                <label class="block text-sm text-gray-700">Tipo evento</label>
                <select name="tipo_evento" class="mt-1 w-full rounded-md border-gray-300">
                    <option value="">-- Todos --</option>
                    @foreach($tipos as $t)
                        <option value="{{ $t }}" {{ request('tipo_evento') == $t ? 'selected' : '' }}>{{ ucfirst($t) }}</option>
                    @endforeach
                </select>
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
                <a href="{{ route('asientos.index') }}" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-md">Limpiar</a>
            </div>
        </form>

        <div class="bg-white shadow rounded-lg overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Tipo</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Fecha</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Cuenta</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Centro Costo</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Referencia</th>
                        <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">Monto</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Moneda</th>
                        <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">Tasa</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Estado</th>
                        <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($asientos as $a)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-2">{{ $a->id }}</td>
                            <td class="px-4 py-2">{{ ucfirst($a->tipo_evento) }}</td>
                            <td class="px-4 py-2">{{ $a->fecha->toDateString() }}</td>
                            <td class="px-4 py-2">{{ $a->cuenta }}</td>
                            <td class="px-4 py-2">{{ $a->centro_costo }}</td>
                            <td class="px-4 py-2">{{ $a->referencia }}</td>
                            <td class="px-4 py-2 text-right">{{ number_format($a->monto, 2) }}</td>
                            <td class="px-4 py-2">{{ $a->moneda }}</td>
                            <td class="px-4 py-2 text-right">{{ $a->tasa }}</td>
                            <td class="px-4 py-2">{{ $a->estado }}</td>
                            <td class="px-4 py-2 text-right space-x-2">
                                <a class="text-blue-600 hover:underline" href="{{ route('asientos.edit', $a) }}">Editar</a>
                                <form action="{{ route('asientos.destroy', $a) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="text-red-600 hover:underline" onclick="return confirm('¿Eliminar?')">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="px-4 py-6 text-center text-gray-500" colspan="11">Sin registros</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $asientos->links() }}</div>
    </div>
</body>
</html>
