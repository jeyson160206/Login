<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Reparación Contable</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-gray-100">
    <div class="max-w-3xl mx-auto p-6">
        <h1 class="text-2xl font-semibold mb-6">Editar Reparación Contable</h1>
        <form method="POST" action="{{ route('reparaciones-contables.update', $reparacion) }}" class="space-y-5 bg-white shadow rounded-lg p-6">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-sm text-gray-700">Ticket ID*</label>
                <input type="number" name="ticket_id" value="{{ old('ticket_id', $reparacion->ticket_id) }}" class="mt-1 w-full rounded-md border-gray-300" required>
                @error('ticket_id')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm text-gray-700">Técnico</label>
                <input type="text" name="tecnico" value="{{ old('tecnico', $reparacion->tecnico) }}" class="mt-1 w-full rounded-md border-gray-300">
            </div>
            <div>
                <label class="block text-sm text-gray-700">Repuesto usado</label>
                <input type="text" name="repuesto_usado" value="{{ old('repuesto_usado', $reparacion->repuesto_usado) }}" class="mt-1 w-full rounded-md border-gray-300">
            </div>
            <div>
                <label class="block text-sm text-gray-700">Costo repuesto*</label>
                <input type="number" step="0.01" name="costo_repuesto" value="{{ old('costo_repuesto', $reparacion->costo_repuesto) }}" class="mt-1 w-full rounded-md border-gray-300" required>
                @error('costo_repuesto')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm text-gray-700">Ingresos ticket</label>
                <input type="number" step="0.01" name="ingresos_ticket" value="{{ old('ingresos_ticket', $reparacion->ingresos_ticket) }}" class="mt-1 w-full rounded-md border-gray-300">
            </div>
            <div>
                <label class="block text-sm text-gray-700">Fecha reparación</label>
                <input type="date" name="fecha_reparacion" value="{{ old('fecha_reparacion', optional($reparacion->fecha_reparacion)->toDateString()) }}" class="mt-1 w-full rounded-md border-gray-300">
            </div>
            <div>
                <label class="block text-sm text-gray-700">Estado</label>
                <input type="text" name="estado" value="{{ old('estado', $reparacion->estado) }}" class="mt-1 w-full rounded-md border-gray-300">
            </div>
            <div class="pt-4 flex gap-3">
                <button class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700" type="submit">Actualizar</button>
                <a class="px-4 py-2 bg-gray-200 rounded-md" href="{{ route('reparaciones-contables.index') }}">Cancelar</a>
            </div>
        </form>
    </div>
</body>
</html>
